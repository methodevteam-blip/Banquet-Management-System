<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PurchasePayment;
use App\Models\Purchase;
use App\Models\ChartOfAccount;
use App\Models\JournalEntry;
use App\CPU\Helpers;
use Auth;

class PurchasePaymentController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth']);
    
        $this->middleware(function ($request, $next) {
    
            if (!Helpers::module_permission_check('procurement')) {
                return redirect()->route('admin.dashboard')
                    ->with('error', 'You do not have permission to perform this action. If you would like to proceed, please contact the administrator for access.');
            }
    
            return $next($request);
        });
    }
    
    public function index()
    {
        $payments = PurchasePayment::with('purchase')->latest()->paginate(20);
        return view('purchase_payments.index', compact('payments'));
    }

    public function create(Request $request)
    {
        $id = $request->query('id');
        $query = Purchase::with('supplier')->where('status','0');
        if ($id) {
            $query->where('id', $id);
        }
        $purchases = $query->get();
        
        $nextVoucherNo = 'PPV-' . str_pad(PurchasePayment::max('id') + 1, 5, '0', STR_PAD_LEFT);
        
        $paymentAccounts = ChartOfAccount::where('is_payment_method', true)->get();
        
        return view('purchase_payments.create', compact('purchases', 'nextVoucherNo', 'id', 'paymentAccounts'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'rv_number' => 'required|string|max:255',
            'purchase_id' => 'required|exists:purchases,id',
            'amount' => 'required|numeric|min:0.01',
            'date' => 'required|date',
            'received_from' => 'nullable|string|max:255',
            'on_account_of' => 'nullable|string|max:255',
            'method' => 'required|string',
            'cheque_number' => 'nullable|string|max:255',
            'po_number' => 'nullable|string|max:255',
            'bank' => 'nullable|string|max:255',
            'bank_date' => 'nullable|date',
            'account_id' => 'required|exists:chart_of_accounts,id',
        ]);

        $payment = PurchasePayment::create($request->all());
        $this->postPurchasePaymentJournal($payment);
        
        $payment->purchase->updatePaymentStatus();

        return redirect()->route('admin.purchase_payments.index')->with('success', 'Payment added successfully.');
    }

    public function edit($id)
    {
        $purchasePayment = PurchasePayment::findOrFail($id);
        $purchases = Purchase::all();
        $paymentAccounts = ChartOfAccount::where('is_payment_method', true)->get();
        return view('purchase_payments.create', compact('purchasePayment', 'purchases', 'paymentAccounts'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'rv_number' => 'required|string|max:255',
            'purchase_id' => 'required|exists:purchases,id',
            'amount' => 'required|numeric|min:0.01',
            'date' => 'required|date',
            'received_from' => 'nullable|string|max:255',
            'on_account_of' => 'nullable|string|max:255',
            'method' => 'required|string',
            'cheque_number' => 'nullable|string|max:255',
            'po_number' => 'nullable|string|max:255',
            'bank' => 'nullable|string|max:255',
            'bank_date' => 'nullable|date',
            'account_id' => 'required|exists:chart_of_accounts,id',
        ]);

        $payment = PurchasePayment::findOrFail($id);
        $payment->update($request->all());
        $this->postPurchasePaymentJournal($payment);
        $payment->purchase->updatePaymentStatus();
        

        return redirect()->route('admin.purchase_payments.index')->with('success', 'Payment updated successfully.');
    }

    public function destroy($id)
    {
        $payment = PurchasePayment::findOrFail($id);
        $payment->delete();
        
        JournalEntry::where('reference_type', 'purchase_payment')
        ->where('reference_id', $id)
        ->delete();

        $payment->purchase->updatePaymentStatus();

        return redirect()->back()->with('success', 'Payment deleted.');
    }
    
    public function show($id)
    {
        
        $receiptVoucher = PurchasePayment::with('purchase')->findOrFail($id);
    
        
        return view('purchase_payments.show', compact('receiptVoucher'));
    }
    
    public function getPaymentReceipt($id)
    {
        $vouchers = PurchasePayment::where('purchase_id', $id)->get();
        $purchase = Purchase::findOrFail($id);
        if ($vouchers->isEmpty()) {
            return response()->json(['error' => 'No vouchers found for this booking'], 404);
        }
        return response()->json(['html' => view('partials.receipt', compact('vouchers','purchase'))->render()]);
    }
    
    private function postPurchasePaymentJournal($payment)
    {
        JournalEntry::where('reference_type', 'purchase_payment')
            ->where('reference_id', $payment->id)
            ->delete();
    
        $accountsPayable = ChartOfAccount::where('name', 'Accounts Payable')->first();
    
    if ($accountsPayable) {
            $accountsPayable_id = $accountsPayable->id;
        } else {
            $accountsPayable_id = 1;
        }
    
        JournalEntry::create([
            'date' => $payment->date,
            'coa_id' => $accountsPayable_id,
            'debit' => $payment->amount,
            'credit' => 0,
            'reference_type' => 'purchase_payment',
            'reference_id' => $payment->id,
            'description' => 'Payment to supplier: ' . ($payment->purchase->supplier->name ?? 'N/A'),
        ]);
    
        JournalEntry::create([
            'date' => $payment->date,
            'coa_id' => $payment->account_id,
            'debit' => 0,
            'credit' => $payment->amount,
            'reference_type' => 'purchase_payment',
            'reference_id' => $payment->id,
            'description' => 'Paid via ' . $payment->method,
        ]);
    }
}
