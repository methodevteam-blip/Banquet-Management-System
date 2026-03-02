<?php

namespace App\Http\Controllers;

use App\Models\Purchase;
use App\Models\Item;
use App\Models\Supplier;
use Illuminate\Http\Request;
use App\Models\PurchasePayment;
use App\Models\JournalEntry;
use App\Models\Product;
use App\Models\ChartOfAccount;
use App\CPU\Helpers;
use Auth;

class PurchaseController extends Controller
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

    // Display the list of all purchases
    public function index(Request $request)
    {
        $id = $request->query('id');
        $query = Purchase::with('supplier', 'items');
        if ($id) {
            $query->where('supplier_id', $id);
        }
        $purchases = $query->get();
        return view('purchases.index', compact('purchases'));
    }
    
    public function show($id)
    {
        return redirect()->back();
    }

    // Show the form to create a new purchase
    public function create()
    {
        $suppliers = Supplier::where('status', 1)->get();
        // $paymentAccounts = ChartOfAccount::where('type', 'asset')->where('is_group', 0)->get();
        $paymentAccounts = ChartOfAccount::where('is_payment_method', true)->get();
        $products = Product::where('is_active', 1)->get();

        return view('purchases.create', compact('suppliers','paymentAccounts','products'));
    }

    // Store a newly created purchase in the database
    public function store(Request $request)
    {
        $request->validate([
            'supplier_id'      => 'required|exists:suppliers,id',
            'ref_id'           => 'nullable|string|max:100',
            'method'           => 'required|exists:chart_of_accounts,name',
            'purchase_date'    => 'required|date',
            'total_amount'     => 'required|numeric|min:0',
            'received_amount' => [
                'required',
                'numeric',
                'min:0',
                function ($attribute, $value, $fail) use ($request) {
                    if ($value > $request->total_amount) {
                        $fail('Received amount cannot be greater than total amount.');
                    }
                },
            ],
            'status' => 'required|in:"0","1"',
            'note'             => ['nullable', 'string', 'not_regex:/<[^>]*>/', 'max:1000'],
            
            'product_id'       => 'required|array',
            'product_id.*'     => 'required|exists:products,id',
            
            'item_name'        => 'required|array',
            'item_name.*'      => 'required|string|max:255',
        
            'quantity'         => 'required|array',
            'quantity.*'       => 'required|numeric|min:1',
        
            'price'            => 'required|array',
            'price.*'          => 'required|numeric|min:0',
        ]);

        // Store Purchase
        $purchase = Purchase::create([
            'supplier_id' => $request->supplier_id,
            'purchase_date' => $request->purchase_date,
            'ref_id'          => $request->ref_id,
            'total_amount' => $request->total_amount,
            'received_amount' => $request->received_amount,
            'status' => $request->status,
            'note' => $request->note,
        ]);

        // Store Purchase Items + Update Stock (Weighted Avg)
        foreach ($request->product_id as $key => $productId) {
        
            $qty   = $request->quantity[$key];
            $price = $request->price[$key];
            $total = $qty * $price;
        
            // Get Product
            $product = Product::find($productId);
        
            if (!$product) {
                continue;
            }
        
            // 1️⃣ Save Purchase Item (WITH NAME SNAPSHOT)
            $purchase->items()->create([
                'product_id' => $productId,
                'name'       => $product->name,   // 👈 snapshot name
                'quantity'   => $qty,
                'price'      => $price,
                'total'      => $total,
            ]);
        
            // 2️⃣ Update Product Stock + Weighted Avg Cost
            $oldStock = $product->current_stock ?? 0;
            $oldCost  = $product->cost_price ?? 0;
        
            $newStock = $oldStock + $qty;
        
            if ($newStock > 0) {
                $avgCost = (
                    ($oldStock * $oldCost) +
                    ($qty * $price)
                ) / $newStock;
            } else {
                $avgCost = $price;
            }
        
            $product->update([
                'current_stock' => $newStock,
                'cost_price'    => $avgCost
            ]);
        }
        
        if (!is_null($request->received_amount) && $request->received_amount !== '' && $request->received_amount != 0) {
            $nextId = PurchasePayment::latest()->lockForUpdate()->value('id') + 1;
            $nextVoucherNo = 'PPV-' . str_pad($nextId, 5, '0', STR_PAD_LEFT);
        // $nextVoucherNo = 'PPV-' . str_pad(PurchasePayment::max('id') + 1, 5, '0', STR_PAD_LEFT);
        // $supplierName = Supplier::find($request->supplier_id)->name ?? 'Unknown';
        $supplierName = $purchase->supplier->name ?? 'Unknown';
        
        $paymentDetails = new PurchasePayment([
            'rv_number' => $nextVoucherNo,
            'amount' => $request->received_amount,
            'date' => $request->purchase_date,
            'method' => $request->method,
            'received_from' => $supplierName

        ]);
        
        $payment = $purchase->payments()->save($paymentDetails);
        $this->postPurchasePaymentJournal($payment);
        }
        
       if ($purchase->total_amount > 0) {
                $inventoryAccount = ChartOfAccount::where('name', 'General Inventory')->first();
                $accountsPayable  = ChartOfAccount::where('name', 'Accounts Payable')->first();
                // 1️⃣ Debit Inventory
                JournalEntry::create([
                    'date' => now(),
                    'coa_id' => $inventoryAccount->id,
                    'debit' => $purchase->total_amount,
                    'credit' => 0,
                    'reference_type' => 'purchase',
                    'reference_id' => $purchase->id,
                    'description' => 'Being inventory purchased'
                ]);
        
                // 2️⃣ Credit Accounts Payable
                JournalEntry::create([
                    'date' => now(),
                    'coa_id' => $accountsPayable->id,
                    'debit' => 0,
                    'credit' => $purchase->total_amount,
                    'reference_type' => 'purchase',
                    'reference_id' => $purchase->id,
                    'description' => 'Amount payable to supplier'
                ]);
        }

        // return redirect()->route('admin.purchases.index')->with('success', 'Purchase created successfully.');
        return redirect()->route('admin.purchases.invoice', $purchase->id)->with('success', 'Purchase created successfully.');
    }

    // Show the form to edit an existing purchase
    public function edit($id)
    {
        $purchase = Purchase::with('items')->findOrFail($id);
        $suppliers = Supplier::where('status', 1)->get();
        $paymentAccounts = ChartOfAccount::where('is_payment_method', true)->get();
        $products = Product::where('is_active', 1)->get();
        return view('purchases.edit', compact('purchase', 'suppliers', 'paymentAccounts', 'products'));
    }

    // Update the specified purchase in the database
//     public function update(Request $request, $id)
//     {
//     //  Remove any empty rows from items before validation
//     $filteredItems = collect($request->item_name)->map(function ($name, $index) use ($request) {
//         return [
//             'item_name' => trim($name),
//             'quantity' => $request->quantity[$index] ?? null,
//             'price' => $request->price[$index] ?? null,
//         ];
//     })->filter(function ($item) {
//         return $item['item_name'] && $item['quantity'] !== null && $item['price'] !== null;
//     })->values(); // Reset keys

//     if ($filteredItems->isEmpty()) {
//         return redirect()->back()->withErrors(['items' => 'At least one complete item is required.'])->withInput();
//     }

//     // 2: Basic validation
//     $request->validate([
//         'supplier_id' => 'required|exists:suppliers,id',
//         'method' => 'required|exists:chart_of_accounts,name',
//         'purchase_date' => 'required|date',
//         'total_amount' => 'required|numeric',
//         'received_amount' => [
//                 'required',
//                 'numeric',
//                 'min:0',
//                 function ($attribute, $value, $fail) use ($request) {
//                     if ($value > $request->total_amount) {
//                         $fail('Received amount cannot be greater than total amount.');
//                     }
//                 },
//             ],
//         'status' => 'required|in:"0","1"',
//         'note' => ['nullable', 'string', 'not_regex:/<[^>]*>/', 'max:1000'],
//     ]);

//     // 3: Update purchase
//     $purchase = Purchase::findOrFail($id);
//     $paymentSummary = $purchase->updatePaymentSum();
//     $totalPaid = $paymentSummary['total'];
//     $paymentCount = $paymentSummary['count'];
    
//     if($paymentCount != 1){
//     if ($totalPaid > $request->total_amount) {
//         return redirect()->back()->withErrors([
//             'items' => 'Paid amount cannot exceed the total amount. Please delete an existing payment voucher to proceed.'
//         ])->withInput();
//     }else{
//       if ($purchase->received_amount > $request->received_amount) {
//             return redirect()->back()->withErrors([
//                 'items' => 'The previous received amount is ' . number_format($purchase->received_amount, 2) . '. You cannot reduce it. Only an increase is allowed.'
//             ])->withInput();
//         }else{
            
//         // $nextVoucherNo = 'PPV-' . str_pad(PurchasePayment::max('id') + 1, 5, '0', STR_PAD_LEFT);
//         // $supplierName = Supplier::find($request->supplier_id)->name ?? 'Unknown';
//         $nextId = PurchasePayment::latest()->lockForUpdate()->value('id') + 1;
//         $nextVoucherNo = 'PPV-' . str_pad($nextId, 5, '0', STR_PAD_LEFT);
//         $supplierName = $purchase->supplier->name ?? 'Unknown';
        
//         $paymentDetails = new PurchasePayment([
//             'rv_number' => $nextVoucherNo,
//             'amount' => $request->received_amount - $purchase->received_amount,
//             'date' => $request->purchase_date,
//             'method' => $request->method,
//             'received_from' => $supplierName

//         ]);
        
//         $payment = $purchase->payments()->save($paymentDetails);
//         $this->postPurchasePaymentJournal($payment);
//         }
//     }
        
//     }else{
//         $payment = PurchasePayment::where('purchase_id', $id)->first();
//          $payment->update(['amount' => $request->received_amount, 'method' => $request->method]);
//          $this->postPurchasePaymentJournal($payment);
         
//     }
//     $purchase->update([
//         'supplier_id' => $request->supplier_id,
//         'purchase_date' => $request->purchase_date,
//         'total_amount' => $request->total_amount,
//         'received_amount' => $request->received_amount,
//         'status' => $request->status,
//         'note' => $request->note,
//     ]);

//     // Delete old items and add new ones
//     $purchase->items()->delete();

//     $items = [];
//     foreach ($filteredItems as $item) {
//         $items[] = new Item([
//             'name' => $item['item_name'],
//             'quantity' => $item['quantity'],
//             'price' => $item['price'],
//             'total' => $item['quantity'] * $item['price'],
//         ]);
//     }

//     $purchase->items()->saveMany($items);
    
//     if ($purchase->total_amount > 0) {
//         JournalEntry::where('reference_type', 'purchase')
//             ->where('reference_id', $purchase->id)
//             ->delete();
//                 $inventoryAccount = ChartOfAccount::where('name', 'General Inventory')->first();
//                 $accountsPayable  = ChartOfAccount::where('name', 'Accounts Payable')->first();
//                 // Debit Inventory
//                 JournalEntry::create([
//                     'date' => now(),
//                     'coa_id' => $inventoryAccount->id,
//                     'debit' => $purchase->total_amount,
//                     'credit' => 0,
//                     'reference_type' => 'purchase',
//                     'reference_id' => $purchase->id,
//                     'description' => 'Being inventory purchased (Updated)'
//                 ]);
        
//                 // Credit Accounts Payable
//                 JournalEntry::create([
//                     'date' => now(),
//                     'coa_id' => $accountsPayable->id,
//                     'debit' => 0,
//                     'credit' => $purchase->total_amount,
//                     'reference_type' => 'purchase',
//                     'reference_id' => $purchase->id,
//                     'description' => 'Amount payable to supplier (Updated)'
//                 ]);
//         }

//     return redirect()->route('admin.purchases.index')->with('success', 'Purchase updated successfully.');
// }

    public function update(Request $request, $id)
    {
        $request->validate([
    
            'supplier_id'   => 'required|exists:suppliers,id',
            'method'        => 'required|exists:chart_of_accounts,name',
            'purchase_date' => 'required|date',
            'total_amount'  => 'required|numeric|min:0',
    
            'received_amount' => [
                'required',
                'numeric',
                'min:0',
                function ($attribute, $value, $fail) use ($request) {
                    if ($value > $request->total_amount) {
                        $fail('Received amount cannot be greater than total amount.');
                    }
                },
            ],
    
            'status' => 'required|in:0,1',
    
            'note' => ['nullable', 'string', 'not_regex:/<[^>]*>/', 'max:1000'],
    
            'product_id'   => 'required|array',
            'product_id.*' => 'required|exists:products,id',
    
            'quantity'     => 'required|array',
            'quantity.*'   => 'required|numeric|min:1',
    
            'price'        => 'required|array',
            'price.*'      => 'required|numeric|min:0',
        ]);
    
    
        $purchase = Purchase::with('items', 'payments')->findOrFail($id);
    
        /*
        |--------------------------------------------------------------------------
        | 1️⃣ REVERSE OLD STOCK
        |--------------------------------------------------------------------------
        */
        foreach ($purchase->items as $oldItem) {
    
            $product = Product::find($oldItem->product_id);
    
            if ($product) {
    
                $product->current_stock -= $oldItem->quantity;
    
                if ($product->current_stock < 0) {
                    $product->current_stock = 0;
                }
    
                $product->save();
            }
        }
    
    
        /*
        |--------------------------------------------------------------------------
        | 2️⃣ DELETE OLD ITEMS
        |--------------------------------------------------------------------------
        */
        $purchase->items()->delete();
    
    
        /*
        |--------------------------------------------------------------------------
        | 3️⃣ INSERT NEW ITEMS + UPDATE STOCK (Weighted Avg)
        |--------------------------------------------------------------------------
        */
        foreach ($request->product_id as $key => $productId) {
    
            $qty   = $request->quantity[$key];
            $price = $request->price[$key];
            $total = $qty * $price;
    
            $product = Product::find($productId);
    
            if (!$product) continue;
    
            // Save Purchase Item (with snapshot name)
            $purchase->items()->create([
                'product_id' => $productId,
                'name'       => $product->name,
                'quantity'   => $qty,
                'price'      => $price,
                'total'      => $total,
            ]);
    
            // Weighted Avg Cost
            $oldStock = $product->current_stock ?? 0;
            $oldCost  = $product->cost_price ?? 0;
    
            $newStock = $oldStock + $qty;
    
            if ($newStock > 0) {
                $avgCost = (
                    ($oldStock * $oldCost) +
                    ($qty * $price)
                ) / $newStock;
            } else {
                $avgCost = $price;
            }
    
            $product->update([
                'current_stock' => $newStock,
                'cost_price'    => $avgCost
            ]);
        }
    
    
        /*
        |--------------------------------------------------------------------------
        | 4️⃣ HANDLE PAYMENT LOGIC
        |--------------------------------------------------------------------------
        */
    
        $paymentSummary = $purchase->updatePaymentSum();
        $totalPaid      = $paymentSummary['total'];
        $paymentCount   = $paymentSummary['count'];
    
        if ($paymentCount != 1) {
    
            if ($totalPaid > $request->total_amount) {
                return redirect()->back()->withErrors([
                    'items' => 'Paid amount cannot exceed the total amount.'
                ])->withInput();
            }
    
            if ($purchase->received_amount > $request->received_amount) {
                return redirect()->back()->withErrors([
                    'items' => 'You cannot reduce received amount.'
                ])->withInput();
            }
    
            $difference = $request->received_amount - $purchase->received_amount;
    
            if ($difference > 0) {
    
                $nextId = PurchasePayment::latest()->lockForUpdate()->value('id') + 1;
                $nextVoucherNo = 'PPV-' . str_pad($nextId, 5, '0', STR_PAD_LEFT);
    
                $paymentDetails = new PurchasePayment([
                    'rv_number'     => $nextVoucherNo,
                    'amount'        => $difference,
                    'date'          => $request->purchase_date,
                    'method'        => $request->method,
                    'received_from' => $purchase->supplier->name ?? 'Unknown'
                ]);
    
                $payment = $purchase->payments()->save($paymentDetails);
                $this->postPurchasePaymentJournal($payment);
            }
    
        } else {
    
            $payment = PurchasePayment::where('purchase_id', $id)->first();
    
            if ($payment) {
                $payment->update([
                    'amount' => $request->received_amount,
                    'method' => $request->method
                ]);
    
                $this->postPurchasePaymentJournal($payment);
            }
        }
    
    
        /*
        |--------------------------------------------------------------------------
        | 5️⃣ UPDATE PURCHASE MASTER
        |--------------------------------------------------------------------------
        */
        $purchase->update([
            'supplier_id'    => $request->supplier_id,
            'purchase_date'  => $request->purchase_date,
            'total_amount'   => $request->total_amount,
            'received_amount'=> $request->received_amount,
            'status'         => $request->status,
            'note'           => $request->note,
        ]);
    
    
        /*
        |--------------------------------------------------------------------------
        | 6️⃣ REPOST JOURNAL ENTRIES
        |--------------------------------------------------------------------------
        */
        JournalEntry::where('reference_type', 'purchase')
            ->where('reference_id', $purchase->id)
            ->delete();
    
        $inventoryAccount = ChartOfAccount::where('name', 'General Inventory')->first();
        $accountsPayable  = ChartOfAccount::where('name', 'Accounts Payable')->first();
    
        if ($purchase->total_amount > 0) {
    
            JournalEntry::create([
                'date' => now(),
                'coa_id' => $inventoryAccount->id,
                'debit' => $purchase->total_amount,
                'credit' => 0,
                'reference_type' => 'purchase',
                'reference_id' => $purchase->id,
                'description' => 'Being inventory purchased (Updated)'
            ]);
    
            JournalEntry::create([
                'date' => now(),
                'coa_id' => $accountsPayable->id,
                'debit' => 0,
                'credit' => $purchase->total_amount,
                'reference_type' => 'purchase',
                'reference_id' => $purchase->id,
                'description' => 'Amount payable to supplier (Updated)'
            ]);
        }
    
        return redirect()->route('admin.purchases.index')
            ->with('success', 'Purchase updated successfully.');
    }

    // Delete the specified purchase from the database
    public function destroy($id)
    {
        $purchase = Purchase::with('payments', 'items')->findOrFail($id);
        
        JournalEntry::where('reference_type', 'purchase')
            ->where('reference_id', $purchase->id)
            ->delete();

        foreach ($purchase->payments as $payment) {
            JournalEntry::where('reference_type', 'purchase_payment')
                ->where('reference_id', $payment->id)
                ->delete();
        }
    
        $purchase->payments()->delete();
    
        $purchase->items()->delete();
    
        $purchase->delete();
    
        return redirect()->route('admin.purchases.index')->with('success', 'Purchase deleted successfully.');
    }
    
    public function invoice($id)
    {
        $purchase = Purchase::with('supplier', 'items')->findOrFail($id);
        return view('purchases.invoice', compact('purchase'));
    }
    
    private function postPurchasePaymentJournal($payment)
    {
        JournalEntry::where('reference_type', 'purchase_payment')
            ->where('reference_id', $payment->id)
            ->delete();
            
        $account = ChartOfAccount::where('name', $payment->method)->first();
    
        if ($account) {
            $account_id = $account->id;
        } else {
            $account_id = 1;
        }
        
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
            'description' => 'Payment to supplier (Purchase): ' . ($payment->purchase->supplier->name ?? 'N/A'),
        ]);
    
        JournalEntry::create([
            'date' => $payment->date,
            'coa_id' => $account_id, // cash, bank etc
            'debit' => 0,
            'credit' => $payment->amount,
            'reference_type' => 'purchase_payment',
            'reference_id' => $payment->id,
            'description' => 'Paid via ' . ucfirst($payment->method),
        ]);
    }
}
