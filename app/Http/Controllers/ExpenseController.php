<?php

namespace App\Http\Controllers;

use App\Models\Expense;
use App\Models\ChartOfAccount;
use App\Models\ExpenseCategory;
use App\Models\JournalEntry;
use Illuminate\Http\Request;
use App\CPU\Helpers;
use Auth;

class ExpenseController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth']);
    
        $this->middleware(function ($request, $next) {
    
            if (!Helpers::module_permission_check('expenses')) {
                return redirect()->route('admin.dashboard')
                    ->with('error', 'You do not have permission to perform this action. If you would like to proceed, please contact the administrator for access.');
            }
    
            return $next($request);
        });
    }
    
    public function index()
    {
        $expenses = Expense::with('account','payment')->latest()->paginate(10);
        return view('expenses.index', compact('expenses'));
    }

    public function create()
    {
        $expenseAccounts = ChartOfAccount::where('type', 'expense')->where('is_group', 0)->get();
        $paymentAccounts = ChartOfAccount::where('is_payment_method', true)->get();
        return view('expenses.create', compact('expenseAccounts' , 'paymentAccounts'));
    }

    public function store(Request $request)
    {
        $request->validate([
            // 'category_id' => 'required|exists:expense_categories,id',
            'account_id' => 'required|exists:chart_of_accounts,id',
            'payment_id' => 'required|exists:chart_of_accounts,id',
            'amount' => 'required|numeric',
            'date' => 'required|date',
            'description' => 'nullable|string',
        ]);

        $expense = Expense::create($request->all());
        $this->postExpenseJournal($expense);
        return redirect()->route('admin.expenses.index')->with('success', 'Expense created successfully.');
    }

    public function edit(Expense $expense)
    {
        $expenseAccounts = ChartOfAccount::where('type', 'expense')->where('is_group', 0)->get();
        $paymentAccounts = ChartOfAccount::where('is_payment_method', true)->get();
        return view('expenses.create', compact('expense', 'expenseAccounts' , 'paymentAccounts'));
    }

    public function update(Request $request, Expense $expense)
    {
        $request->validate([
            // 'category_id' => 'required|exists:expense_categories,id',
            'account_id' => 'required|exists:chart_of_accounts,id',
            'payment_id' => 'required|exists:chart_of_accounts,id',
            'amount' => 'required|numeric',
            'date' => 'required|date',
            'description' => 'nullable|string',
        ]);

        $expense->update($request->all());
        $this->postExpenseJournal($expense);
        return redirect()->route('admin.expenses.index')->with('success', 'Expense updated successfully.');
    }

    public function destroy(Expense $expense)
    {
        JournalEntry::where('reference_type', 'expense')
        ->where('reference_id', $expense->id)
        ->delete();
        $expense->delete();
        return redirect()->route('admin.expenses.index')->with('success', 'Expense deleted successfully.');
    }
    
    private function postExpenseJournal($expense)
    {
        JournalEntry::where('reference_type', 'expense')
            ->where('reference_id', $expense->id)
            ->delete();
    
        JournalEntry::create([
            'date' => $expense->date,
            'coa_id' => $expense->account_id, // Expense account
            'debit' => $expense->amount,
            'credit' => 0,
            'reference_type' => 'expense',
            'reference_id' => $expense->id,
            'description' => 'Expense: ' . $expense->description,
        ]);
    
        $cashAccountId = $expense->account_id ?? 4;
    
        JournalEntry::create([
            'date' => $expense->date,
            'coa_id' => $expense->payment_id,
            'debit' => 0,
            'credit' => $expense->amount,
            'reference_type' => 'expense',
            'reference_id' => $expense->id,
            'description' => 'Paid for Expense: ' . $expense->description,
        ]);
    }

}
