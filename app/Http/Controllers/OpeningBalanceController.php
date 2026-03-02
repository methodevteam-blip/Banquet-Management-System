<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ChartOfAccount;
use App\Models\OpeningBalance;
use App\CPU\Helpers;
use Auth;

class OpeningBalanceController extends Controller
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
        $balances = OpeningBalance::with('account')->get();
        return view('opening_balances.index', compact('balances'));
    }
    
    public function create()
    {
        $accounts = ChartOfAccount::where('is_group', 0)->get();
        $types = ['opening_balance', 'owners_capital']; // Add type options
        return view('opening_balances.create', compact('accounts', 'types'));
    }
    
    public function store(Request $request)
    {
        $request->validate([
            'account_id' => 'required|exists:chart_of_accounts,id',
            'as_of_date' => 'required|date',
            'debit'      => 'nullable|numeric|min:0',
            'credit'     => 'nullable|numeric|min:0',
            'type'       => 'required|in:opening_balance,owners_capital',
        ]);
    
        // Custom check: Debit ya Credit dono ek saath nahi
        $debit  = $request->input('debit') ?? 0;
        $credit = $request->input('credit') ?? 0;
    
        if (($debit > 0 && $credit > 0) || ($debit == 0 && $credit == 0)) {
            return redirect()->back()
                ->withInput()
                ->withErrors(['debit' => 'Please enter either Debit or Credit, not both or neither.']);
        }
    
        OpeningBalance::create($request->all());
    
        return redirect()->route('admin.opening_balances.index')
            ->with('success', 'Opening Balance added successfully.');
    }

    public function edit($id)
    {
        $openingBalance = OpeningBalance::findOrFail($id);
        $accounts = ChartOfAccount::where('is_group', 0)->get();
        $types = ['opening_balance', 'owners_capital'];
        return view('opening_balances.create', compact('openingBalance', 'accounts', 'types'));
    }
    
    public function update(Request $request, $id)
    {
        $request->validate([
            'account_id' => 'required|exists:chart_of_accounts,id',
            'as_of_date' => 'required|date',
            'debit'      => 'nullable|numeric|min:0',
            'credit'     => 'nullable|numeric|min:0',
            'type'       => 'required|in:opening_balance,owners_capital',
        ]);
    
        //  Custom check: Debit ya Credit dono ek saath nahi
        $debit  = $request->input('debit') ?? 0;
        $credit = $request->input('credit') ?? 0;
    
        if (($debit > 0 && $credit > 0) || ($debit == 0 && $credit == 0)) {
            return redirect()->back()
                ->withInput()
                ->withErrors(['debit' => 'Please enter either Debit or Credit, not both or neither.']);
        }
    
        $openingBalance = OpeningBalance::findOrFail($id);
        $openingBalance->update($request->all());
    
        return redirect()->route('admin.opening_balances.index')
            ->with('success', 'Opening Balance updated successfully.');
    }

    public function destroy($id)
    {
        $openingBalance = OpeningBalance::findOrFail($id);
        $openingBalance->delete();
    
        return redirect()->route('admin.opening_balances.index')->with('success', 'Opening Balance deleted successfully.');
    }
}
