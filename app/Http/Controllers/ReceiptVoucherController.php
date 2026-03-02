<?php

namespace App\Http\Controllers;

use App\Models\ReceiptVoucher;
use App\Models\ChartOfAccount;
use App\Models\Booking;
use App\Models\JournalEntry;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\CPU\Helpers;
use Auth;

class ReceiptVoucherController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth']);
    
        $this->middleware(function ($request, $next) {
    
            if (!Helpers::module_permission_check('receipt_voucher')) {
                return redirect()->route('admin.dashboard')
                    ->with('error', 'You do not have permission to perform this action. If you would like to proceed, please contact the administrator for access.');
            }
    
            return $next($request);
        });
    }
    
    public function index(Request $request)
    {
        $query = ReceiptVoucher::query()->latest();
    
        // If any filter applied, fetch all matching
        if ($request->filled('from_date') || $request->filled('to_date') || $request->filled('method')) {
    
            if ($request->filled('from_date')) {
                $query->whereDate('date', '>=', $request->from_date);
            }
    
            if ($request->filled('to_date')) {
                $query->whereDate('date', '<=', $request->to_date);
            }
    
            if ($request->filled('method')) {
                $query->where('method', $request->method);
            }
    
            $vouchers = $query->get(); // all filtered
        } else {
            $vouchers = $query->take(30)->get(); // only latest 30 by default
        }
    
        $paymentAccounts = ChartOfAccount::where('is_payment_method', true)->get();
        return view('receipt_vouchers.index', compact('vouchers', 'paymentAccounts'));
    }


    public function create(Request $request)
    {
        $id = $request->query('id');
        $latestReceipt = ReceiptVoucher::latest('id')->first();
        $query = Booking::where('paid_status', 'due')
                ->where('status', 'booked');


        if ($id) {
            $query->where('id', $id);
        }
        $bookings = $query->get();
        
        if ($id && $bookings->isEmpty()) {
            session()->flash('error', 'Booking not found or already processed.');
            return redirect()->back();
        }
        
        $paymentAccounts = ChartOfAccount::where('is_payment_method', true)->get();

    if ($latestReceipt) {
        $lastReceiptNo = (int) $latestReceipt->id;
        $nextReceiptNo = str_pad($lastReceiptNo + 1, 4, '0', STR_PAD_LEFT);  
    } else {
        $nextReceiptNo = '0001';
    }
        return view('receipt_vouchers.create', compact('nextReceiptNo', 'bookings', 'id', 'paymentAccounts'));
    }

    public function store(Request $request)
    {
        
        $request->validate([
            'rv_number' => 'required|unique:receipt_vouchers,rv_number',
            'date' => 'required|date',
            'amount' => 'required|numeric',
            'received_from' => 'required|string|max:255',
            'method' => 'required',
            'booking_id' => 'required|exists:bookings,id',
            'account_id' => 'required|exists:chart_of_accounts,id',
        ]);
        
        $receiptVoucher = ReceiptVoucher::create($request->all());
        $newVoucherId = $receiptVoucher->id;
        
        $booking = Booking::findOrFail($request->booking_id);
        
        $totalReceived = $booking->advance_paid + $request->amount;
        $paidStatus = ($request->grand_total == $totalReceived) ? 'paid' : 'due';
        
        $data = [ 
            "advance_paid" => $totalReceived,
            "balance" => $booking->grand_total - $totalReceived,
            "paid_status" => $paidStatus,
        ];
            
        $booking->update($data);
        $this->postReceiptVoucherJournal($receiptVoucher);
        
        return redirect()->route('admin.receipt_vouchers.show', ['receipt_voucher' => $newVoucherId])
        ->with('success', 'Receipt Voucher created successfully.');
    }

    public function show($id)
    {
        
        $receiptVoucher = ReceiptVoucher::with('booking')->findOrFail($id);
    
        
        return view('receipt_vouchers.show', compact('receiptVoucher'));
    }

    public function edit(ReceiptVoucher $receiptVoucher)
    {
        $bookings = Booking::all();
        $paymentAccounts = ChartOfAccount::where('is_payment_method', true)->get();
        return view('receipt_vouchers.create', compact('receiptVoucher', 'bookings', 'paymentAccounts'));
    }

    public function update(Request $request, ReceiptVoucher $receiptVoucher)
    {
        $request->validate([
            'rv_number' => 'required|unique:receipt_vouchers,rv_number,' . $receiptVoucher->id,
            'date' => 'required|date',
            'amount' => 'required|numeric',
            'received_from' => 'required|string|max:255',
            'method' => 'required',
            'account_id' => 'required|exists:chart_of_accounts,id',
        ]);
        $booking = Booking::findOrFail($receiptVoucher->booking_id);
        
        $totalReceived = $booking->advance_paid - $receiptVoucher->amount + $request->amount;
        $paidStatus = ($request->grand_total == $totalReceived) ? 'paid' : 'due';
        
        $receiptVoucher->update($request->all());
        
        $data = [
            "advance_paid" => $totalReceived,
            "balance" => $booking->grand_total - $totalReceived,
            "paid_status" => $paidStatus,
        ];
            
        $booking->update($data);
        $this->postReceiptVoucherJournal($receiptVoucher);
        
        return redirect()->route('admin.receipt_vouchers.index')->with('success', 'Receipt Voucher updated successfully.');
    }

    public function destroy(ReceiptVoucher $receiptVoucher)
    {
        $booking = Booking::findOrFail($receiptVoucher->booking_id);
        
        $totalReceived = $booking->advance_paid - $receiptVoucher->amount;
        $paidStatus = ($booking->grand_total == $totalReceived) ? 'paid' : 'due';
        
        $data = [
            "advance_paid" => $totalReceived,
            "balance" => $booking->grand_total - $totalReceived,
            "paid_status" => $paidStatus,
        ];
        $booking->update($data);
        
        JournalEntry::where('reference_type', 'receipt_voucher')
        ->where('reference_id', $receiptVoucher->id)
        ->delete();
    
        $receiptVoucher->delete();
        return redirect()->route('admin.receipt_vouchers.index')->with('success', 'Receipt Voucher deleted successfully.');
    }
    
    private function postReceiptVoucherJournal($receiptVoucher)
    {
        // Pehle purane journal entries delete kar do (agar edit hua ho)
        JournalEntry::where('reference_type', 'receipt_voucher')
            ->where('reference_id', $receiptVoucher->id)
            ->delete();
    
        // Booking data fetch karo
        $booking = Booking::find($receiptVoucher->booking_id);
    
        if (!$booking) {
            return; // Agar booking nahi mili to function exit
        }
    
        // Description dynamically generate karo
        $description = "Payment received for booking no. {$booking->booking_no} from {$receiptVoucher->received_from} ({$booking->type_program} on {$booking->date_program})";
    
        // Debit entry (Cash/Bank)
        JournalEntry::create([
            'date' => $receiptVoucher->date,
            'coa_id' => $receiptVoucher->account_id,
            'debit' => $receiptVoucher->amount,
            'credit' => 0,
            'reference_type' => 'receipt_voucher',
            'reference_id' => $receiptVoucher->id,
            'description' => $description,
        ]);
    
        // Related booking liability account check karo
        $income_account = ChartOfAccount::whereRaw('LOWER(name) = ?', [strtolower('Customer settle')])->first();

        if (!$income_account) {
            $income_account = ChartOfAccount::create([
                'name'          => 'CUSTOMER SETTLE',
                'code'          => 'LIAB-' . strtoupper(Str::random(4)),
                'type'          => 'liability',
                'balance_type'  => 'credit',
                'is_group'      => false,
                'status'        => 1,
            ]);
        }
    
        // Credit entry (liability)
        JournalEntry::create([
            'date' => $receiptVoucher->date,
            'coa_id' => $income_account->id,
            'debit' => 0,
            'credit' => $receiptVoucher->amount,
            'reference_type' => 'receipt_voucher',
            'reference_id' => $receiptVoucher->id,
            'description' => "Liability for advance booking #{$booking->booking_no} ({$booking->type_program} on {$booking->date_program})",
        ]);
    }
}
