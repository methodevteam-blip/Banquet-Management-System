<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ChartOfAccount;
use App\Models\JournalEntry;
use App\Models\OpeningBalance;
use DB;
use Carbon\Carbon;
use Illuminate\Validation\Rule;
use App\CPU\Helpers;
use Auth;

class ChartOfAccountController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth']);
    
        $this->middleware(function ($request, $next) {
    
            if (!Helpers::module_permission_check('accounting')) {
                return redirect()->route('admin.dashboard')
                    ->with('error', 'You do not have permission to perform this action. If you would like to proceed, please contact the administrator for access.');
            }
    
            return $next($request);
        });
    }
    
    public function index()
    {
        $accounts = ChartOfAccount::with('parent')->orderBy('code')->get();
        return view('chart_of_accounts.index', compact('accounts'));
    }

    public function create()
    {
        $parents = ChartOfAccount::where('is_group', true)->get();
        return view('chart_of_accounts.create', compact('parents'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string',
            'code' => [
        'required',
        Rule::unique('chart_of_accounts', 'code')->whereNull('deleted_at'),
    ],
            'type' => 'required|in:asset,liability,equity,income,expense',
            'balance_type' => 'required|in:debit,credit',
            'is_group' => 'required|boolean',
            'is_payment_method' => 'required|boolean',
            'status' => 'required|in:0,1',
        ]);

        ChartOfAccount::create($request->all());

        return redirect()->route('admin.chart_of_accounts.index')->with('success', 'Account created successfully.');
    }

    public function edit($id)
    {
        $account = ChartOfAccount::findOrFail($id);
        $parents = ChartOfAccount::where('is_group', true)->where('id', '!=', $id)->get();
        return view('chart_of_accounts.create', compact('account', 'parents'));
    }

    public function update(Request $request, $id)
    {
        $account = ChartOfAccount::findOrFail($id);

        $request->validate([
            'name' => 'required|string',
            'code' => [
        'required',
        Rule::unique('chart_of_accounts', 'code')
            ->ignore($account->id) // apna current record ignore karega
            ->whereNull('deleted_at'),
    ],
            'type' => 'required|in:asset,liability,equity,income,expense',
            'balance_type' => 'required|in:debit,credit',
            'is_group' => 'required|boolean',
            'is_payment_method' => 'required|boolean',
            'status' => 'required|in:0,1',
        ]);

        $account->update($request->all());

        return redirect()->route('admin.chart_of_accounts.index')->with('success', 'Account updated successfully.');
    }

    public function destroy($id)
    {
        $account = ChartOfAccount::findOrFail($id);
        $account->delete();

        return redirect()->route('admin.chart_of_accounts.index')->with('success', 'Account deleted successfully.');
    }
    
    public function destroy_JE($id)
    {
        $account = JournalEntry::findOrFail($id);
        $account->delete();

        return redirect()->route('admin.journal-entries')->with('success', 'Journal entries deleted successfully.');
    }
    
    public function store_JE(Request $request)
    {
        $request->validate([
            'entries.*.coa_id' => 'required|exists:chart_of_accounts,id',
            'entries.*.debit' => 'nullable|numeric|min:0',
            'entries.*.credit' => 'nullable|numeric|min:0',
            'entries.*.description' => 'nullable|string|max:255',
        ]);
    
        $total_debit = 0;
        $total_credit = 0;
    
        foreach ($request->entries as $entry) {
            $total_debit += $entry['debit'] ?? 0;
            $total_credit += $entry['credit'] ?? 0;
        }
    
        if (
            round($total_debit, 2) !== round($total_credit, 2) || 
            round($total_debit, 2) === 0.0
        ) {
            return redirect()->back()
                ->withInput()
                ->withErrors([
                    'entries' => "Total Debit and Credit must be equal and greater than zero. Debit: " . number_format($total_debit, 2) . ", Credit: " . number_format($total_credit, 2)
                ]);
        }
    
        foreach ($request->entries as $entry) {
            JournalEntry::create([
                'coa_id'      => $entry['coa_id'],
                'debit'       => $entry['debit'] ?? 0,
                'credit'      => $entry['credit'] ?? 0,
                'description' => $entry['description'] ?? null,
                'date'        => $request->entry_date,
            ]);
        }
    
        return redirect()->route('admin.journal-entries')->with('success', 'Journal entries created successfully.');
    }
    
    public function edit_JE($id)
    {
        $entry = JournalEntry::findOrFail($id);
        $accounts  = ChartOfAccount::all();
    
        return view('journal_entries.edit', compact('entry', 'accounts'));
    }
    
    public function update_JE(Request $request, $id)
    {
        $request->validate([
            'coa_id'      => 'required|exists:chart_of_accounts,id',
            'debit'       => 'nullable|numeric|min:0',
            'credit'      => 'nullable|numeric|min:0',
            'description' => 'nullable|string|max:255',
            'entry_date'        => 'required|date',
        ]);
    
        $entry = JournalEntry::findOrFail($id);
    
        $entry->update([
            'coa_id'      => $request->coa_id,
            'debit'       => $request->debit ?? 0,
            'credit'      => $request->credit ?? 0,
            'description' => $request->description ?? null,
            'date'        => $request->entry_date,
        ]);
    
        return redirect()->route('admin.journal-entries')
            ->with('success', 'Journal entry updated successfully.');
    }

    public function create_journal_entries()
    {
        $accounts = ChartOfAccount::all();
        return view('journal_entries.create', compact('accounts'));
        
    }
    
    public function journal_entries(Request $request)
    {
        $query = JournalEntry::with('account')->latest();
    
        // Filters
        if ($request->filled('reference_type')) {
            $query->whereHas('account', function ($q) use ($request) {
                $q->where('type', $request->reference_type);
            });
        }
    
        if ($request->filled('coa_id')) {
            $query->where('coa_id', $request->coa_id);
        }
    
        if ($request->filled('from_date') && $request->filled('to_date')) {
            $query->whereBetween('date', [$request->from_date, $request->to_date]);
        }
    
        // $entries = $query->get(); // No pagination for export + totals
        $entries = $query->orderBy('date', 'asc')->get();
    
        // Totals
        $totalDebit = $entries->sum('debit');
        $totalCredit = $entries->sum('credit');
    
        $accounts = ChartOfAccount::orderBy('name')->get();
        $referenceTypes = ['expense', 'purchase_payment', 'receipt_voucher'];
    
        return view('journal_entries.index', compact(
            'entries', 'accounts', 'referenceTypes', 'totalDebit', 'totalCredit'
        ));
    }
    
    public function ledger(Request $request)
    {
        $accounts = ChartOfAccount::orderBy('name')->get();
    
        $coa_id = $request->input('coa_id');
        $from_date = $request->input('from_date');
        $to_date = $request->input('to_date');
    
        $entries = collect();
        $openingBalance = 0;
    
        if ($coa_id) {
            $query = JournalEntry::with('account')->where('coa_id', $coa_id);
    
            if ($from_date && $to_date) {
                // $openingBalance = JournalEntry::where('coa_id', $coa_id)
                //     ->where('date', '<', $from_date)
                //     ->sum(\DB::raw('debit - credit'));
    
                $query->whereBetween('date', [$from_date, $to_date]);
            }
    
            $entries = $query->orderBy('date')->get();
            $openingBalance = OpeningBalance::where('account_id', $coa_id)->where('type','opening_balance')
                             ->whereBetween('as_of_date', [$from_date, $to_date])
                             ->sum(DB::raw('debit - credit'));
        }
    
        return view('ledger.index', compact('accounts', 'entries', 'coa_id', 'from_date', 'to_date', 'openingBalance'));
    }
    
    public function trialBalance(Request $request)
    {
        $from_date = $request->input('from_date');
        $to_date = $request->input('to_date');
    
        $accounts = ChartOfAccount::where('is_group', 0)->orderBy('name')->get();
    
        $data = [];
    
        foreach ($accounts as $account) {
            $query = JournalEntry::where('coa_id', $account->id);
    
            if ($from_date && $to_date) {
                $query->whereBetween('date', [$from_date, $to_date]);
            }
    
            $debit = $query->sum('debit');
            $credit = $query->sum('credit');
    
            if ($debit != 0 || $credit != 0) {
                $data[] = [
                    'name' => $account->name,
                    'debit' => $debit,
                    'credit' => $credit,
                ];
            }
        }
    
        $totalDebit = collect($data)->sum('debit');
        $totalCredit = collect($data)->sum('credit');
    
        return view('trial_balance.index', compact('data', 'totalDebit', 'totalCredit', 'from_date', 'to_date'));
    }
    
    public function profitLoss(Request $request)
    {
        $from = $request->input('from_date') ? Carbon::parse($request->input('from_date')) : now()->startOfMonth();
        $to = $request->input('to_date') ? Carbon::parse($request->input('to_date')) : now();
    
        $entries = JournalEntry::with('account')
            ->whereBetween('date', [$from, $to])
            ->get();
    
        // Grouped income and expense using reference_type
        // $incomeEntries = $entries->filter(fn($e) => $e->reference_type === 'receipt_voucher');
        // $expenseEntries = $entries->filter(fn($e) =>
        //     in_array($e->reference_type, ['purchase_payment', 'expense'])
        // );
    
        $incomeEntries = $entries->filter(fn($e) => optional($e->account)->type === 'income');
        $expenseEntries = $entries->filter(fn($e) => optional($e->account)->type === 'expense');
        
        $incomeGrouped = $incomeEntries->groupBy(fn($e) => $e->account->name ?? 'N/A')->map(function ($group) {
            return $group->sum('credit'); // Paisa aaya = credit
        });
    
        $expenseGrouped = $expenseEntries->groupBy(fn($e) => $e->account->name ?? 'N/A')->map(function ($group) {
            return $group->sum('debit'); // Paisa gaya = debit
        });
    
        $incomeTotal = $incomeGrouped->sum();
        $expenseTotal = $expenseGrouped->sum();
        $netProfit = $incomeTotal - $expenseTotal;
    
        return view('reports.profit_loss', compact(
            'incomeGrouped', 'expenseGrouped', 'incomeTotal', 'expenseTotal', 'netProfit', 'from', 'to'
        ));
        
    }

    public function balanceSheet(Request $request)
    {
        $asOfDate = $request->input('as_of_date')
            ? \Carbon\Carbon::parse($request->input('as_of_date'))->toDateString()
            : now()->toDateString();
    
        $assets = ChartOfAccount::with(['journalEntries','openingBalances'])
            ->where('type', 'asset')
            ->where('is_group', 0)
            ->get();
    
        $assetDetails = [];
        $totalAssets = 0;
    
        foreach ($assets as $asset) {
    
            $openingDebit = $asset->openingBalances()
                ->whereDate('as_of_date','<=',$asOfDate)->sum('debit');
    
            $openingCredit = $asset->openingBalances()
                ->whereDate('as_of_date','<=',$asOfDate)->sum('credit');
    
            $journalDebit = $asset->journalEntries()
                ->whereDate('date','<=',$asOfDate)->sum('debit');
    
            $journalCredit = $asset->journalEntries()
                ->whereDate('date','<=',$asOfDate)->sum('credit');
    
            $balance = ($openingDebit - $openingCredit)
                     + ($journalDebit - $journalCredit);
    
            if($balance != 0){
                $assetDetails[] = [
                    'name' => $asset->name,
                    'balance' => $balance
                ];
                $totalAssets += $balance;
            }
        }
    
        $liabilities = ChartOfAccount::with(['journalEntries','openingBalances'])
            ->where('type', 'liability')
            ->where('is_group', 0)
            ->get();
    
        $liabilityDetails = [];
        $totalLiabilities = 0;
    
        foreach ($liabilities as $liability) {
    
            $openingDebit = $liability->openingBalances()
                ->whereDate('as_of_date','<=',$asOfDate)->sum('debit');
    
            $openingCredit = $liability->openingBalances()
                ->whereDate('as_of_date','<=',$asOfDate)->sum('credit');
    
            $journalDebit = $liability->journalEntries()
                ->whereDate('date','<=',$asOfDate)->sum('debit');
    
            $journalCredit = $liability->journalEntries()
                ->whereDate('date','<=',$asOfDate)->sum('credit');
    
            $balance = ($openingCredit - $openingDebit)
                     + ($journalCredit - $journalDebit);
    
            if($balance != 0){
                $liabilityDetails[] = [
                    'name' => $liability->name,
                    'balance' => $balance
                ];
                $totalLiabilities += $balance;
            }
        }
    
        $equities = ChartOfAccount::with(['journalEntries','openingBalances'])
            ->whereIn('type', ['equity','owners_capital'])
            ->where('is_group', 0)
            ->get();
    
        $equityDetails = [];
        $totalEquity = 0;
    
        foreach ($equities as $equity) {
    
            $openingDebit = $equity->openingBalances()
                ->whereDate('as_of_date','<=',$asOfDate)->sum('debit');
    
            $openingCredit = $equity->openingBalances()
                ->whereDate('as_of_date','<=',$asOfDate)->sum('credit');
    
            $journalDebit = $equity->journalEntries()
                ->whereDate('date','<=',$asOfDate)->sum('debit');
    
            $journalCredit = $equity->journalEntries()
                ->whereDate('date','<=',$asOfDate)->sum('credit');
    
            $balance = ($openingCredit - $openingDebit)
                     + ($journalCredit - $journalDebit);
    
            $displayName = $equity->type === 'owners_capital'
                ? "Owner's Capital"
                : $equity->name;
    
            if($balance != 0){
                $equityDetails[] = [
                    'name' => $displayName,
                    'balance' => $balance
                ];
                $totalEquity += $balance;
            }
        }
    
        $income = \App\Models\JournalEntry::whereHas('account', function($q){
            $q->where('type','income');
        })->whereDate('date','<=',$asOfDate)->sum('credit')
          -
          \App\Models\JournalEntry::whereHas('account', function($q){
            $q->where('type','income');
        })->whereDate('date','<=',$asOfDate)->sum('debit');
    
        $expense = \App\Models\JournalEntry::whereHas('account', function($q){
            $q->where('type','expense');
        })->whereDate('date','<=',$asOfDate)->sum('debit')
          -
          \App\Models\JournalEntry::whereHas('account', function($q){
            $q->where('type','expense');
        })->whereDate('date','<=',$asOfDate)->sum('credit');
    
        $netProfit = $income - $expense;
    
        if($netProfit != 0){
            $equityDetails[] = [
                'name' => 'Current Year Profit',
                'balance' => $netProfit
            ];
            $totalEquity += $netProfit;
        }
    
    
        return view('reports.balance_sheet', compact(
            'asOfDate',
            'assetDetails','totalAssets',
            'liabilityDetails','totalLiabilities',
            'equityDetails','totalEquity'
        ));
    }
}
