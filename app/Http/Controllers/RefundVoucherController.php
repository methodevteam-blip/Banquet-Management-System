<?php

namespace App\Http\Controllers;

use App\Models\RefundVoucher;
use App\Models\Booking;
use App\Models\ChartOfAccount;
use App\Models\JournalEntry;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\CPU\Helpers;
use Auth;

class RefundVoucherController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth']);
    
        $this->middleware(function ($request, $next) {
    
            if (!Helpers::module_permission_check('refund')) {
                return redirect()->route('admin.dashboard')
                    ->with('error', 'You do not have permission to perform this action. If you would like to proceed, please contact the administrator for access.');
            }
    
            return $next($request);
        });
    }
    
    public function index(Request $request)
    {
        $query = RefundVoucher::with('booking')->latest();
    
        // Agar koi bhi filter apply hua ho
        if (
            $request->filled('from_date') ||
            $request->filled('to_date') ||
            $request->filled('method')
        ) {
    
            if ($request->filled('from_date')) {
                $query->whereDate('date', '>=', $request->from_date);
            }
    
            if ($request->filled('to_date')) {
                $query->whereDate('date', '<=', $request->to_date);
            }
    
            if ($request->filled('method')) {
                $query->where('method', $request->method);
            }
    
            // filter ke sath sab records
            $refunds = $query->get();
    
        } else {
    
            // default sirf latest 30
            $refunds = $query->take(30)->get();
        }
    
        $paymentAccounts = ChartOfAccount::where('is_payment_method', true)->get();

        return view('refund_vouchers.index', compact('refunds', 'paymentAccounts'));
    }

    public function create()
    {
        $latest = RefundVoucher::withTrashed()->latest('id')->first();
        $nextNo = $latest ? str_pad($latest->id + 1, 4, '0', STR_PAD_LEFT) : '0001';

        $bookings = Booking::where('status', 'canceled')
            ->where('advance_paid', '>', 0)
            ->get();

        $paymentAccounts = ChartOfAccount::where('is_payment_method', true)->get();
        
        return view('refund_vouchers.create', compact(
            'nextNo', 'bookings', 'paymentAccounts'
        ));
    }

    public function store(Request $request)
    {
        
        $request->validate([
            'rf_number'  => 'required|unique:refund_vouchers,rf_number',
            'date'       => 'required|date',
            'amount'     => 'required|numeric|min:1',
            'paid_to'    => 'required',
            'booking_id' => 'required|exists:bookings,id',
            'account_id' => 'required|exists:chart_of_accounts,id',
        ]);

        $booking = Booking::findOrFail($request->booking_id);

        if ($booking->status !== 'canceled') {
            return back()->with('error', 'Refund allowed only for cancelled bookings');
        }

        if ($request->amount > $booking->advance_paid) {
            return back()->with('error', 'Refund exceeds advance received');
        }

        $refund = RefundVoucher::create($request->all());

        // Update booking
        $booking->update([
            'advance_paid' => $booking->advance_paid - $refund->amount,
            'balance' => 0
        ]);

        $this->postRefundJournal($refund);

        return redirect()
            ->route('admin.refund_vouchers.show', $refund->id)
            ->with('success', 'Refund Voucher created successfully');
    }

    public function show($id)
    {
        $refund = RefundVoucher::with('booking')->findOrFail($id);
        return view('refund_vouchers.show', compact('refund'));
    }
    
    public function edit(RefundVoucher $refundVoucher)
    {
        $bookings = Booking::where('status', 'canceled')->get();
    
        $paymentAccounts = ChartOfAccount::where('is_payment_method', true)->get();
        
        return view('refund_vouchers.create', [
            'refundVoucher'   => $refundVoucher,
            'bookings'        => $bookings,
            'paymentAccounts' => $paymentAccounts
        ]);
    }
    
    public function update(Request $request, RefundVoucher $refundVoucher)
    {
        $request->validate([
            'rf_number'  => 'required|unique:refund_vouchers,rf_number,' . $refundVoucher->id,
            'date'       => 'required|date',
            'amount'     => 'required|numeric|min:1',
            'paid_to'    => 'required|string',
            'account_id' => 'required|exists:chart_of_accounts,id',
        ]);
    
        $booking = Booking::findOrFail($refundVoucher->booking_id);
    
        // Reverse OLD refund
        $booking->advance_paid += $refundVoucher->amount;
    
        // validation after reversal
        if ($request->amount > $booking->advance_paid) {
            return back()->with('error', 'Refund amount exceeds available advance');
        }
    
        // Apply NEW refund
        $booking->advance_paid -= $request->amount;
        $booking->balance = 0;
        $booking->save();
    
        // update refund voucher
        $refundVoucher->update($request->all());
    
        // recreate journal
        $this->postRefundJournal($refundVoucher);
    
        return redirect()
            ->route('admin.refund_vouchers.index')
            ->with('success', 'Refund Voucher updated successfully');
    }
    
    public function destroy(RefundVoucher $refundVoucher)
    {
        $booking = Booking::findOrFail($refundVoucher->booking_id);
    
        // rollback refund amount
        $booking->advance_paid += $refundVoucher->amount;
        $booking->balance = 0;
        $booking->save();
    
        // 🧹 delete journal entries
        JournalEntry::where('reference_type', 'refund_voucher')
            ->where('reference_id', $refundVoucher->id)
            ->delete();
    
        // 🧹 delete refund voucher
        $refundVoucher->delete();
    
        return redirect()
            ->route('admin.refund_vouchers.index')
            ->with('success', 'Refund Voucher deleted successfully');
    }

    private function postRefundJournal($refund)
    {
        JournalEntry::where('reference_type', 'refund_voucher')
            ->where('reference_id', $refund->id)
            ->delete();

        $booking = $refund->booking;

        // CREDIT Cash / Bank
        JournalEntry::create([
            'date' => $refund->date,
            'coa_id' => $refund->account_id,
            'debit' => 0,
            'credit' => $refund->amount,
            'reference_type' => 'refund_voucher',
            'reference_id' => $refund->id,
            'description' => "Refund for cancelled booking #{$booking->booking_no}",
        ]);

        // DEBIT Liability
        $liability = ChartOfAccount::whereRaw('LOWER(name) = ?', [strtolower('Customer settle')])->first();

        if (!$liability) {
            $liability = ChartOfAccount::create([
                'name'          => 'CUSTOMER SETTLE',
                'code'          => 'LIAB-' . strtoupper(Str::random(4)),
                'type'          => 'liability',
                'balance_type'  => 'credit',
                'is_group'      => false,
                'status'        => 1,
            ]);
        }

        if ($liability) {
            JournalEntry::create([
                'date' => $refund->date,
                'coa_id' => $liability->id,
                'debit' => $refund->amount,
                'credit' => 0,
                'reference_type' => 'refund_voucher',
                'reference_id' => $refund->id,
                'description' => "Refund liability adjustment for booking #{$booking->booking_no}",
            ]);
        }
    }
}
