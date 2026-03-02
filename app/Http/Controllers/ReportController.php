<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Booking;
use App\Models\ReceiptVoucher;
use App\Models\Expense;
use App\Models\Supplier;
use App\Models\PurchasePayment;
use App\Models\Purchase;
use App\Models\ChartOfAccount;
use DB;
use Carbon\Carbon;
use App\Models\OpeningBalance;
use App\Models\JournalEntry;
use App\CPU\Helpers;
use Auth;

class ReportController extends Controller
{
    
    public function __construct()
    {
        $this->middleware(['auth']);
    
        $this->middleware(function ($request, $next) {
    
            if (!Helpers::module_permission_check('reports')) {
                return redirect()->route('admin.dashboard')
                    ->with('error', 'You do not have permission to perform this action. If you would like to proceed, please contact the administrator for access.');
            }
    
            return $next($request);
        });
    }
    
    /**
     * Display the expense report.
     */

    public function waiter_report(Request $request)
    {
        $query = Booking::where('status', 'booked');
    
        // Date filter priority
        if ($request->filled('start_date') && $request->filled('end_date')) {
            $query->whereDate('date_program', '>=', $request->start_date)
                  ->whereDate('date_program', '<=', $request->end_date);
        } else {
            $query->whereMonth('date_program', $request->month ?? now()->month)
                  ->whereYear('date_program', $request->year ?? now()->year);
        }
    
        $bookings = $query->orderBy('date_program')->get();
    
        $staffData = [];
        $bookingRows = [];
    
        foreach ($bookings as $booking) {
    
            $date_key = Carbon::parse($booking->date_program)->toDateString();
    
            $total_guests = $booking->total_persons ?? 0;
    
            $portion_array = json_decode($booking->portion, true);
            $portion_count = is_array($portion_array) ? count($portion_array) : 1;
    
            // WAITERS
            $base_waiters = floor($total_guests / 100) * 3;
            $remaining = $total_guests % 100;
            $extra = ($remaining > 0) ? ceil($remaining / 50) : 0;
            $waiters = $base_waiters + $extra;
    
            // HEAD WAITER & DARBAN
            $head_waiters = $portion_count;
            $darban = $portion_count;
    
            // VALET
            if ($total_guests <= 200) {
                $valet = 3;
            } elseif ($total_guests <= 300) {
                $valet = 4;
            } else {
                $valet = 4 + floor(($total_guests - 300) / 300);
            }
    
            // DATE SUMMARY
            if (!isset($staffData[$date_key])) {
                $staffData[$date_key] = [
                    'waiters' => 0,
                    'head_waiters' => 0,
                    'darban' => 0,
                    'valet' => 0,
                ];
            }
    
            $staffData[$date_key]['waiters'] += $waiters;
            $staffData[$date_key]['head_waiters'] += $head_waiters;
            $staffData[$date_key]['darban'] += $darban;
            $staffData[$date_key]['valet'] += $valet;
    
            // BOOKING DETAIL ROW
            $bookingRows[] = [
                'date' => $date_key,
                'booking_no' => $booking->booking_no,
                // 'day_program' => Carbon::parse($booking->date_program)->format('l'),
                'total_persons' => $total_guests,
                'service_type' => $booking->service_type,
                'portion' => is_array($portion_array)
                    ? implode(', ', $portion_array)
                    : $booking->portion,
                'waiters' => $waiters,
                'head_waiters' => $head_waiters,
                'darban' => $darban,
                'valet' => $valet,
            ];
        }
    
        if ($request->ajax()) {
        // Total aggregations
        $total_head_waiters = array_sum(array_column($bookingRows, 'head_waiters'));
        $total_waiters = array_sum(array_column($bookingRows, 'waiters'));
        $total_darban = array_sum(array_column($bookingRows, 'darban'));
        $total_valet = array_sum(array_column($bookingRows, 'valet'));
        $total_persons = array_sum(array_column($bookingRows, 'total_persons'));
    
        return response()->json([
            'summary' => $staffData,
            'details' => $bookingRows,
            'totals' => [
                'head_waiters' => $total_head_waiters,
                'waiters' => $total_waiters,
                'darban' => $total_darban,
                'valet' => $total_valet,
                'total_persons' => $total_persons,
            ]
        ]);
    }
    
        return view('reports.waiters', compact(
            'staffData',
            'bookingRows'
        ))->with([
            'month' => $request->month ?? now()->month,
            'year' => $request->year ?? now()->year,
        ]);
    }


    public function getPortionWiseSoundBookings(Request $request)
    {
        $month = $request->month ?? now()->month;
        $year  = $request->year  ?? now()->year;
    
        // Fetch bookings with sound_system = 'yes' and booked
        $bookings = Booking::where('sound_system', 'yes')
            ->where('status','booked')
            ->whereMonth('date_program', $month)
            ->whereYear('date_program', $year)
            ->get();
    
        // Portion-wise count
        $portionWise = [];
        foreach ($bookings as $booking) {
            $portions = json_decode($booking->portion, true);
            if (is_array($portions)) {
                foreach ($portions as $portionName) {
                    if (!isset($portionWise[$portionName])) {
                        $portionWise[$portionName] = 0;
                    }
                    $portionWise[$portionName] += 1;
                }
            }
        }
    
        if ($request->ajax()) {
            return response()->json($portionWise);
        }
    
        return view('reports.sound', compact('portionWise','month','year'));
    }

    public function expenseReport()
    {
        $expenses = Expense::all();
        return view('reports.expense', compact('expenses'));
    }

    /**
     * Display the event report.
     */
    public function eventReport()
    {
        $vouchers = ReceiptVoucher::all();
        return view('reports.event', compact('vouchers'));
    }
    
 public function serviceReport(Request $request)
{
    $from      = $request->from_date;
    $to        = $request->to_date;
    $serviceId = $request->service_id;
    $groupBy   = $request->group_by ?? 'yes'; // 'yes' = grouped, 'no' = individual rows

    // All services for dropdown
    $allServices = \App\Models\ServiceCardItem::orderBy('title')->get();

    if ($groupBy === 'yes') {
        // Grouped by service
        $services = \App\Models\ServiceCardItem::filterService($serviceId)
            ->orderBy('title')
            ->get()
            ->map(function($service) use ($from, $to) {
                $bookingDataQuery = $service->bookingServices()
                    ->join('bookings', 'booking_services.booking_id', '=', 'bookings.id');

                if ($from) $bookingDataQuery->where('bookings.date', '>=', $from);
                if ($to)   $bookingDataQuery->where('bookings.date', '<=', $to);

                $bookingData = $bookingDataQuery
                    ->selectRaw('COUNT(DISTINCT booking_services.booking_id) as total_bookings')
                    ->selectRaw('SUM(booking_services.quantity) as total_quantity')
                    ->selectRaw('SUM(booking_services.total) as total_revenue')
                    ->first();

                $service->total_bookings = $bookingData->total_bookings ?? 0;
                $service->total_quantity = $bookingData->total_quantity ?? 0;
                $service->total_revenue  = $bookingData->total_revenue ?? 0;

                return $service;
            });
    } else {
        // Individual booking rows (no grouping)
        $services = \DB::table('booking_services')
            ->join('bookings', 'booking_services.booking_id', '=', 'bookings.id')
            ->join('service_card_items', 'booking_services.service_id', '=', 'service_card_items.id')
            ->when($serviceId, fn($q) => $q->where('service_card_items.id', $serviceId))
            ->when($from, fn($q) => $q->where('bookings.date', '>=', $from))
            ->when($to, fn($q) => $q->where('bookings.date', '<=', $to))
            ->select(
                'service_card_items.title',
                'service_card_items.pricing_type',
                'service_card_items.price',
                \DB::raw('booking_services.quantity as total_quantity'),
                \DB::raw('booking_services.total as total_revenue'),
                \DB::raw('1 as total_bookings')
            )
            ->orderBy('service_card_items.title')
            ->get();
    }

    return view('reports.service', compact('services', 'allServices', 'groupBy'));
}


    
    public function allSupplierLedger(Request $request)
    {
        $suppliers = Supplier::all();
        $selectedSupplier = null;
        $ledgerEntries = collect();
    
        if ($request->has('supplier_id')) {
            $selectedSupplier = Supplier::find($request->supplier_id);
    
            $purchases = Purchase::where('supplier_id', $selectedSupplier->id)
                ->select('id', 'purchase_date as date', 'total_amount as amount', DB::raw("'Purchase' as type"))
                ->get();
    
            $payments = PurchasePayment::whereHas('purchase', function ($q) use ($selectedSupplier) {
                $q->where('supplier_id', $selectedSupplier->id);
            })
                ->select('id', 'date', 'amount', DB::raw("'Payment' as type"))
                ->get();
    
            $ledgerEntries = $purchases->concat($payments)->sortBy('date')->values();
        }
    
        return view('suppliers.all_suppliers_ledger', compact('suppliers', 'selectedSupplier', 'ledgerEntries'));
    }
    
    public function balanceSheet(Request $request)
    {
        $asOfDate = $request->input('as_of_date') 
            ? \Carbon\Carbon::parse($request->input('as_of_date'))->toDateString() 
            : now()->toDateString();
    
        // Fetch Assets
        $assets = ChartOfAccount::with([
            'journalEntries' => function($query) use ($asOfDate) {
                $query->whereDate('date', '<=', $asOfDate);
            },
            'openingBalances' => function($query) use ($asOfDate) {
                $query->whereDate('as_of_date', '<=', $asOfDate);
            }
        ])->where('type', 'asset')->where('is_group', 0)->get();
    
        $assetDetails = [];
        $totalAssets = 0;
        foreach ($assets as $asset) {
            $openingDebit = $asset->openingBalances->sum('debit');
            $openingCredit = $asset->openingBalances->sum('credit');
            $journalDebit = $asset->journalEntries->sum('debit');
            $journalCredit = $asset->journalEntries->sum('credit');
    
            $balance = ($openingDebit - $openingCredit) + ($journalDebit - $journalCredit);
    
            $assetDetails[] = [
                'name' => $asset->name,
                'balance' => $balance
            ];
            $totalAssets += $balance;
        }
    
        // Fetch Liabilities
        $liabilities = ChartOfAccount::with([
            'journalEntries' => function($query) use ($asOfDate) {
                $query->whereDate('date', '<=', $asOfDate);
            },
            'openingBalances' => function($query) use ($asOfDate) {
                $query->whereDate('as_of_date', '<=', $asOfDate);
            }
        ])->where('type', 'liability')->where('is_group', 0)->get();
    
        $liabilityDetails = [];
        $totalLiabilities = 0;
        foreach ($liabilities as $liability) {
            $openingDebit = $liability->openingBalances->sum('debit');
            $openingCredit = $liability->openingBalances->sum('credit');
            $journalDebit = $liability->journalEntries->sum('debit');
            $journalCredit = $liability->journalEntries->sum('credit');
    
            $balance = ($openingCredit - $openingDebit) + ($journalCredit - $journalDebit);
    
            $liabilityDetails[] = [
                'name' => $liability->name,
                'balance' => $balance
            ];
            $totalLiabilities += $balance;
        }
    
        // Calculate Net Profit (for Equity)
        $income = \App\Models\JournalEntry::whereHas('account', function($q) {
                $q->where('type', 'income');
            })
            ->whereDate('date', '<=', $asOfDate)
            ->sum('credit') 
            - \App\Models\JournalEntry::whereHas('account', function($q) {
                $q->where('type', 'income');
            })
            ->whereDate('date', '<=', $asOfDate)
            ->sum('debit');
    
        $expense = \App\Models\JournalEntry::whereHas('account', function($q) {
                $q->where('type', 'expense');
            })
            ->whereDate('date', '<=', $asOfDate)
            ->sum('debit') 
            - \App\Models\JournalEntry::whereHas('account', function($q) {
                $q->where('type', 'expense');
            })
            ->whereDate('date', '<=', $asOfDate)
            ->sum('credit');
    
        $netProfit = $income - $expense;
    
        // Fetch Owner's Capital
        $ownersCapitalAccount = \App\Models\ChartOfAccount::where('name', "Owner's Capital")->first();
        $ownersCapitalBalance = 0;
    
        if ($ownersCapitalAccount) {
            $ownersCapitalOpeningDebit = $ownersCapitalAccount->openingBalances()
                ->whereDate('as_of_date', '<=', $asOfDate)
                ->sum('debit');
            
            $ownersCapitalOpeningCredit = $ownersCapitalAccount->openingBalances()
                ->whereDate('as_of_date', '<=', $asOfDate)
                ->sum('credit');
    
            $ownersCapitalBalance = ($ownersCapitalOpeningCredit - $ownersCapitalOpeningDebit);
        }
    
        // Equity Details
        $equityDetails = [
            ['name' => "Owner's Capital", 'balance' => $ownersCapitalBalance],
            ['name' => "Retained Earnings", 'balance' => $netProfit],
        ];
    
        $totalEquity = $ownersCapitalBalance + $netProfit;
    
        return view('reports.balance_sheet', compact(
            'asOfDate', 
            'assetDetails', 'totalAssets', 
            'liabilityDetails', 'totalLiabilities', 
            'equityDetails', 'totalEquity'
        ));
    }
}
