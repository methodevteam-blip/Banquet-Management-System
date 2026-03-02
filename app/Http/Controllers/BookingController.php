<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\ReceiptVoucher;
use Illuminate\Http\Request;
use App\Models\ChartOfAccount;
use App\Models\JournalEntry;
use App\Models\ServiceCardItem;
use Illuminate\Support\Str;
use App\Models\BookingService;
use App\Models\Portion;
use App\Models\InvoiceFooter;
use App\Models\Occasion;
use App\Models\User; 
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use App\CPU\Helpers;
use Auth;

class BookingController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth')->except(['search', 'getBookedPortions']);
    
        $this->middleware(function ($request, $next) {
            if (!Helpers::module_permission_check('event_bookings')) {
                return redirect()->route('admin.dashboard')
                    ->with('error', 'You do not have permission to perform this action. If you would like to proceed, please contact the administrator for access.');
            }
    
            return $next($request);
        })->except(['search', 'getBookedPortions']);
    }

    public function index()
    {
        $portions = Portion::where('is_active', 1)->orderBy('name')->get();
        return view('bookings.index', compact('portions'));
    }
    
    public function complete_event()
    {
        return view('bookings.complete_event');
    }
    
    public function shift_event()
    {
        return view('bookings.shift_event');
    }
    
    public function customerList()
    {
        $bookings = Booking::query()
            ->select(
                'id',
                'client_name',
                'client_cell1',
                'cnic',
                'address',
                'tel_res',
                'office',
                'booking_no',
                'date_program'
            )
            ->whereNotNull('client_name')
            ->get();
    
        $customers = $bookings
            ->groupBy(function ($b) {
                // valid CNIC ho to CNIC se group
                if (!empty($b->cnic) && $b->cnic !== '00000-0000000-0') {
                    return 'cnic_' . $b->cnic;
                }
                // warna phone se
                return 'phone_' . $b->client_cell1;
            })
            ->map(function ($group) {
    
                $first = $group->first(); // representative row
    
                return (object) [
                    'client_name'     => $first->client_name,
                    'client_cell1'    => $first->client_cell1,
                    'cnic'            => $first->cnic,
                    'address'         => $first->address,
                    'tel_res'         => $first->tel_res,
                    'office'          => $first->office,
    
                    // total bookings (group count)
                    'total_bookings'  => $group->count(),
    
                    // modal data
                    'booking_details' => $group->map(fn($b) => [
                        'id'         => $b->id,
                        'booking_no'=> $b->booking_no,
                        'date'      => \Carbon\Carbon::parse($b->date_program)->format('d-m-Y'),
                    ])->values()
                ];
            })
            ->sortBy('client_name')
            ->values();
    
        return view('bookings.customer_list', compact('customers'));
    }

    public function cancel_event()
    {
        return view('bookings.cancel_event'); 
    }

    public function data(Request $request)
    {
        $draw   = (int) $request->get('draw', 1);
        $start  = (int) $request->get('start', 0);
        $length = (int) $request->get('length', 50);
    
        $searchValue = $request->input('search.value');
    
        // Columns mapping (DataTables column index -> DB column)
        $columns = [
            0 => 'id',           // # (we'll show row index)
            1 => 'booking_no',
            2 => 'client_name',
            3 => 'type_program',
            4 => 'date_program',
            5 => 'portion',
            6 => 'service_type',
            7 => 'grand_total',
            8 => 'advance_paid',
            9 => 'status',
            10 => 'id',          // actions
        ];
    
        $orderColIndex = (int) $request->input('order.0.column', 1);
        $orderDir      = $request->input('order.0.dir', 'desc') === 'asc' ? 'asc' : 'desc';
        $orderCol      = $columns[$orderColIndex] ?? 'id';
        
        $fromDate = $request->input('from_date');
        $toDate   = $request->input('to_date');
        $slot   = $request->input('slot');
        $status   = $request->input('stats');
        $dateType = $request->input('date_type');
        $portion = $request->input('portion');
        
       $dateColumn = $dateType == 'event' ? 'date_program' : 'date';
        
        $baseQuery = Booking::query()
            ->select([
                'id','booking_no','client_name','type_program','date_program','date',
                'portion','service_type','grand_total','advance_paid','status','shift_reason','cancel_reason'
            ]);
            
        if ($portion = $request->input('portion')) {
            $portion = trim($portion);
        
            if ($portion === 'both') {
                $baseQuery->where('portion', 'LIKE', '%,%');
            } else {
                $baseQuery->where(function ($q) use ($portion) {
                    // pattern without slashes
                    $q->where('portion', 'LIKE', '%"' . $portion . '"%');
        
                    // pattern with slashes (for stored [\"...\"])
                    $q->orWhere('portion', 'LIKE', '%\\\"' . $portion . '\\\"%');
                });
            }
        }
            
        if ($slot == 'Morning' || $slot == 'Evening') {
            $baseQuery->where('service_type', $slot);
        }
        
        if ($status == 'booked' || $status == 'shift' || $status == 'canceled') {
            $baseQuery->where('status', $status);
        }

        // Agar date filter hai
        if ($fromDate || $toDate) {
            $baseQuery->where(function($q) use ($fromDate, $toDate, $dateColumn) {
                if ($fromDate && $toDate) {
                    $q->whereBetween($dateColumn, [$fromDate, $toDate]);
                } elseif ($fromDate) {
                    $q->whereDate($dateColumn, '>=', $fromDate);
                } elseif ($toDate) {
                    $q->whereDate($dateColumn, '<=', $toDate);
                }
            });
        } else {
            // Default condition jab date filter na ho
            $baseQuery->where(function($q) {
                $q->where(function($q2){
                    $q2->where('status', 'booked')
                       ->whereDate('date_program', '>=', Carbon::today());
                })
                ->orWhereIn('status', ['canceled', 'shift']);
            })
            ->latest('id') // latest 30 records
            ->limit(30);
        }
        
        $baseQuery->orderBy($dateColumn, 'asc')->get();

        $recordsTotal = (clone $baseQuery)->count();
    
        // Search filter (server side)
        if (!empty($searchValue)) {
            $baseQuery->where(function($q) use ($searchValue) {
                $q->where('booking_no', 'like', "%{$searchValue}%")
                  ->orWhere('client_name', 'like', "%{$searchValue}%")
                  ->orWhere('type_program', 'like', "%{$searchValue}%")
                  ->orWhere('service_type', 'like', "%{$searchValue}%")
                  ->orWhere('status', 'like', "%{$searchValue}%");
            });
        }
    
        $recordsFiltered = (clone $baseQuery)->count();
        
        // Totals for footer (filtered dataset)
        $totalsQuery = (clone $baseQuery);
        
        // Total = sum(grand_total)
        $totalAmount = (float) $totalsQuery->sum('grand_total');
        
        // Received = sum(advance_paid)
        $receivedAmount = (float) (clone $baseQuery)->sum('advance_paid');
        
        // Due = sum(grand_total - advance_paid)
        $dueAmount = (float) (clone $baseQuery)->sum('balance');

        // Order + Paging
        $rows = $baseQuery
            ->orderBy($orderCol, $orderDir)
            ->skip($start)
            ->take($length)
            ->get();
    
        // Format for DataTables
        $data = [];
        $rowNumber = $start + 1;
    
        foreach ($rows as $b) {
    
            // portion formatting
            $p = json_decode($b->portion, true);
            $portion = is_array($p) ? implode(', ', $p) : ($b->portion ?? '');
    
            // advance badge
            $advance = (float)($b->advance_paid ?? 0);
            $advanceHtml = $advance > 0
                ? '<span class="badge bg-success-subtle text-success fw-semibold px-3 py-2">'.number_format($advance,0).'</span>'
                : '<span class="badge bg-light text-muted px-3 py-2">0</span>';
    
            // due button / cleared
            $due = (float)(($b->grand_total ?? 0) - ($b->advance_paid ?? 0));
            if ($due > 0) {
                $receiptUrl = route('admin.receipt_vouchers.create', ['id' => $b->id]);
                $dueHtml = '<a class="btn btn-danger btn-sm fw-semibold receipt-button"
                              data-id="'.$b->id.'"
                              data-status="'.$b->status.'"
                              href="'.$receiptUrl.'">'.number_format($due,0).'</a>';
            } else {
                $dueHtml = '<span class="badge bg-success text-white px-3 py-2">Cleared</span>';
            }
    
            // status text
            $statusText = ($b->status == 'booked') ? 'Confirmed' : (($b->status == 'canceled') ? 'Canceled' : 'Shifted');
            $statusHtml = '<span data-booking-id="'.$b->id.'" class="booking-status-text">'.$statusText.'</span>';
    
            // actions dropdown
            $invoice = route('admin.bookings.show', $b->id);
            $edit    = route('admin.bookings.edit', $b->id);
            $shiftReason  = e($b->shift_reason ?? '');
            $cancelReason = e($b->cancel_reason ?? '');
    
            $actionsHtml = '
            <div class="dropdown">
                <button class="btn btn-secondary btn-sm dropdown-toggle" type="button" data-bs-toggle="dropdown">
                    Actions
                </button>
                <ul class="dropdown-menu dropdown-menu-sm p-1">
                    <li><a class="dropdown-item py-1" href="'.$invoice.'" target="_blank">Invoice</a></li>
                    <li><a class="dropdown-item py-1" href="'.$edit.'">Edit</a></li>
                    <li><a class="dropdown-item py-1" href="javascript:void(0)" onclick="loadReceiptData('.$b->id.')">Receipt</a></li>
                    <li><a class="dropdown-item py-1" href="javascript:void(0)" onclick="loadReceiptSummary('.$b->id.')">Receipt Print</a></li>
                    <li><button type="button" class="dropdown-item py-1 change-status-button" data-id="'.$b->id.'" data-status="booked" data-shift-reason="'.$shiftReason.'" data-cancel-reason="'.$cancelReason.'">Mark as Confirmed</button></li>
                    <li><button type="button" class="dropdown-item py-1 change-status-button" data-id="'.$b->id.'" data-status="shift" data-shift-reason="'.$shiftReason.'" data-cancel-reason="'.$cancelReason.'">Mark as Shifted</button></li>
                    <li><button type="button" class="dropdown-item py-1 change-status-button" data-id="'.$b->id.'" data-status="canceled" data-shift-reason="'.$shiftReason.'" data-cancel-reason="'.$cancelReason.'">Mark as Canceled</button></li>
                </ul>
            </div>';
            
            $grand_total = '<span class="badge bg-light text-dark px-3 py-2">'.number_format($b->grand_total ?? 0, 0).'</span>';
    
            $data[] = [
                // 'no'           => $rowNumber++,
                'booking_no'   => $b->booking_no,
                'booking_date'   => $b->date ? Carbon::parse($b->date)->format('d/m/Y') : '',
                'client_name'  => strtoupper($b->client_name ?? ''),
                'event'        => $b->type_program ?? '',
                'event_date'   => $b->date_program ? Carbon::parse($b->date_program)->format('d/m/Y') : '',
                'portion'      => $portion,
                'event_slot'   => $b->service_type ?? '',
                'total'        => $grand_total,
                'advance'      => $advanceHtml,
                'due'          => $dueHtml,
                'status'       => $statusHtml,
                'actions'      => $actionsHtml,
            ];
        }
    
        return response()->json([
            'draw'            => $draw,
            'recordsTotal'    => $recordsTotal,
            'recordsFiltered' => $recordsFiltered,
            'data'            => $data,
            'totals' => [
                'total' => $totalAmount,
                'recv'  => $receivedAmount,
                'due'   => $dueAmount,
            ]
        ]);

    }
    
    public function CompleteEventdata(Request $request)
    {
        $draw   = (int) $request->get('draw', 1);
        $start  = (int) $request->get('start', 0);
        $length = (int) $request->get('length', 50);
    
        $searchValue = $request->input('search.value');
    
        // Columns mapping (DataTables column index -> DB column)
        $columns = [
            0 => 'id',           // # (we'll show row index)
            1 => 'booking_no',
            2 => 'client_name',
            3 => 'type_program',
            4 => 'date_program',
            5 => 'portion',
            6 => 'service_type',
            7 => 'grand_total',
            8 => 'advance_paid',
            9 => 'status',
            10 => 'id',          // actions
        ];
    
        $orderColIndex = (int) $request->input('order.0.column', 1);
        $orderDir      = $request->input('order.0.dir', 'desc') === 'asc' ? 'asc' : 'desc';
        $orderCol      = $columns[$orderColIndex] ?? 'id';
        $status   = $request->input('stats');
    
        $baseQuery = Booking::query()->select([
            'id','booking_no','client_name','type_program','date_program',
            'portion','service_type','grand_total','advance_paid','status','balance','shift_reason','cancel_reason'
        ]);
        if($status === 'booked'){
        $baseQuery->whereDate('date_program', '<', Carbon::today());
        }
        
        $baseQuery->where('status',$status);
        
        $recordsTotal = (clone $baseQuery)->count();
    
        // Search filter (server side)
        if (!empty($searchValue)) {
            $baseQuery->where(function($q) use ($searchValue) {
                $q->where('booking_no', 'like', "%{$searchValue}%")
                  ->orWhere('client_name', 'like', "%{$searchValue}%")
                  ->orWhere('type_program', 'like', "%{$searchValue}%")
                  ->orWhere('service_type', 'like', "%{$searchValue}%")
                  ->orWhere('status', 'like', "%{$searchValue}%");
            });
        }
    
        $recordsFiltered = (clone $baseQuery)->count();
        
        // Totals for footer (filtered dataset)
        $totalsQuery = (clone $baseQuery);
        
        // Total = sum(grand_total)
        $totalAmount = (float) $totalsQuery->sum('grand_total');
        
        // Received = sum(advance_paid)
        $receivedAmount = (float) (clone $baseQuery)->sum('advance_paid');
        
        // Due = sum(grand_total - advance_paid)
        $dueAmount = (float) (clone $baseQuery)->sum('balance');
    
        // Order + Paging
        $rows = $baseQuery
            ->orderBy($orderCol, $orderDir)
            ->skip($start)
            ->take($length)
            ->get();
    
        // Format for DataTables
        $data = [];
        $rowNumber = $start + 1;
    
        foreach ($rows as $b) {
    
            // portion formatting
            $p = json_decode($b->portion, true);
            $portion = is_array($p) ? implode(', ', $p) : ($b->portion ?? '');
    
            // advance badge
            $advance = (float)($b->advance_paid ?? 0);
            $advanceHtml = $advance > 0
                ? '<span class="badge bg-success-subtle text-success fw-semibold px-3 py-2">'.number_format($advance,0).'</span>'
                : '<span class="badge bg-light text-muted px-3 py-2">0</span>';
    
            // due button / cleared
            $due = (float)(($b->grand_total ?? 0) - ($b->advance_paid ?? 0));
            if ($due > 0) {
                $receiptUrl = route('admin.receipt_vouchers.create', ['id' => $b->id]);
                $dueHtml = '<a class="btn btn-danger btn-sm fw-semibold receipt-button"
                              data-id="'.$b->id.'"
                              data-status="'.$b->status.'"
                              href="'.$receiptUrl.'">'.number_format($due,0).'</a>';
            } else {
                $dueHtml = '<span class="badge bg-success text-white px-3 py-2">Cleared</span>';
            }
    
            // status text
            if ($b->status === 'booked') {
                // Sirf booked ke liye payment check
                $statusText = ($b->balance > 0) ? 'Payment Pending' : 'Completed';
            } else {
                // Baqi statuses
                $statusText = ($b->status === 'canceled')
                    ? 'Canceled'
                    : (($b->status === 'shift') ? 'Shifted' : 'Confirmed');
            }

            $statusHtml = '<span data-booking-id="'.$b->id.'" class="booking-status-text">'.$statusText.'</span>';
    
            // actions dropdown
            $invoice = route('admin.bookings.show', $b->id);
            $edit    = route('admin.bookings.edit', $b->id);
            $shiftReason  = e($b->shift_reason ?? '');
            $cancelReason = e($b->cancel_reason ?? '');
    
            $actionsHtml = '
            <div class="dropdown">
                <button class="btn btn-secondary btn-sm dropdown-toggle" type="button" data-bs-toggle="dropdown">
                    Actions
                </button>';
            
            if ($status === 'booked') {
                // Sirf Invoice
                $actionsHtml .= '
                <ul class="dropdown-menu dropdown-menu-sm p-1">
                    <li><a class="dropdown-item py-1" href="'.$invoice.'" target="_blank">Invoice</a></li>
                </ul>';
            
            } else {
                // Full actions
                $actionsHtml .= '
                <ul class="dropdown-menu dropdown-menu-sm p-1">
                    <li><a class="dropdown-item py-1" href="'.$invoice.'" target="_blank">Invoice</a></li>
                    <li><a class="dropdown-item py-1" href="'.$edit.'">Edit</a></li>
                    <li><a class="dropdown-item py-1" href="javascript:void(0)" onclick="loadReceiptData('.$b->id.')">Receipt</a></li>
                    <li><a class="dropdown-item py-1" href="javascript:void(0)" onclick="loadReceiptSummary('.$b->id.')">Receipt Print</a></li>
                    <li><button type="button" class="dropdown-item py-1 change-status-button"
                        data-id="'.$b->id.'"
                        data-status="booked"
                        data-shift-reason="'.$shiftReason.'"
                        data-cancel-reason="'.$cancelReason.'">
                        Mark as Confirmed
                    </button></li>
                    <li><button type="button" class="dropdown-item py-1 change-status-button"
                        data-id="'.$b->id.'"
                        data-status="shift"
                        data-shift-reason="'.$shiftReason.'"
                        data-cancel-reason="'.$cancelReason.'">
                        Mark as Shifted
                    </button></li>
                    <li><button type="button" class="dropdown-item py-1 change-status-button"
                        data-id="'.$b->id.'"
                        data-status="canceled"
                        data-shift-reason="'.$shiftReason.'"
                        data-cancel-reason="'.$cancelReason.'">
                        Mark as Canceled
                    </button></li>
                </ul>';
            }
            
            $actionsHtml .= '</div>';

    
            $data[] = [
                'no'           => $rowNumber++,
                'booking_no'   => $b->booking_no,
                'client_name'  => strtoupper($b->client_name ?? ''),
                'event'        => $b->type_program ?? '',
                'event_date'   => $b->date_program ? Carbon::parse($b->date_program)->format('d/m/Y') : '',
                'portion'      => $portion,
                'event_slot'   => $b->service_type ?? '',
                'total'        => number_format($b->grand_total ?? 0, 0),
                'advance'      => $advanceHtml,
                'due'          => $dueHtml,
                'status'       => $statusHtml,
                'actions'      => $actionsHtml,
            ];
        }
    
        return response()->json([
            'draw'            => $draw,
            'recordsTotal'    => $recordsTotal,
            'recordsFiltered' => $recordsFiltered,
            'data'            => $data,
            'totals' => [
                'total' => $totalAmount,
                'recv'  => $receivedAmount,
                'due'   => $dueAmount,
            ]
        ]);
    }
    
    public function search(Request $request)
    {
        $q = trim($request->get('query', ''));
    
        if (strlen($q) < 2) {
            return response()->json([]);
        }
    
        $bookings = Booking::query()
            ->where(function ($query) use ($q) {
                $query->where('booking_no', 'like', "%{$q}%")
                      ->orWhere('client_name', 'like', "%{$q}%");
            })
            ->orderByDesc('id')
            ->limit(10)
            ->get(['id', 'booking_no', 'client_name', 'status']);
    
        return response()->json($bookings);
    }

    public function create()
    {   
        $count = Booking::count() + 1;
        $bookingNo = 'BN-' . str_pad($count, 3, '0', STR_PAD_LEFT);
        $portions = Portion::where('is_active', 1)->orderBy('name')->get();
        $services = ServiceCardItem::where('is_active', 1)->get();
        $paymentAccounts = ChartOfAccount::where('is_payment_method', true)->get();
        $occasions = Occasion::where('status', true)->get();

        return view('bookings.create',compact('count', 'services', 'portions', 'bookingNo', 'paymentAccounts', 'occasions'));
    }

    public function store(Request $request)
    {
        // DB::beginTransaction();
        
        // try {
            
        // date_program: DD/MM/YYYY -> Y-m-d
        if ($request->filled('date_program')) {
            $request->merge([
                'date_program' => date('Y-m-d', strtotime(str_replace('/', '-', $request->date_program)))
            ]);
        }
    
        // sales_tax: "10" or "10%" -> 10.00
        $salesTaxRaw = $request->input('sales_tax');
        if ($salesTaxRaw !== null) {
            $rate = preg_replace('/[^0-9.\-]/', '', (string) $salesTaxRaw); // remove % etc
            $request->merge([
                'sales_tax' => $rate === '' ? 0 : (float) $rate
            ]);
        }
        
        
         $activePortions = Portion::where('is_active', 1)
            ->pluck('name')
            ->toArray();
            
            if (empty($activePortions)) {
                return response()->json([
                    'success' => false,
                    'message' => 'No active portions available.'
                ], 422);
            }
         
        $validatedData = $request->validate([
            'date'         => 'required|date',
            'booking_no'   => 'required|unique:bookings,booking_no',
            'date_program' => [
                'required',
                'date',
                'after_or_equal:today'
            ],
            'day_program'  => 'required|string|max:20',
            'service_type' => 'required|in:Morning,Evening',
            'client_name'  => 'required|string|max:255',
            'cnic' => [
                    'nullable',
                    'regex:/^\d{5}-\d{7}-\d$/'
                ],
            'address'      => 'required|string|max:255',
            'tel_res' => 'required|string|min:11|max:15',
            'client_cell1' => [
                'required',
                'regex:/^03[0-9]{2}-[0-9]{7}$/'
            ],
            'office'       => 'nullable|string|max:100',
            'total_persons'=> 'required|integer|min:1',
            'type_program' => 'required|string|max:255',
            'description'  => 'nullable|string|max:1000',
            
            'portion' => 'required|array|min:1',
            'portion.*'      => ['required', Rule::in($activePortions)],
            'hall_type' => 'required|in:Mix Gathering,Partition',
            
            'sound_system'      => 'required|in:Yes,No',
            'total_charges'    => 'required|numeric|min:0',
            'total_discount' => ['nullable', 'regex:/^\d+(\.\d+)?%?$/'],
            'withholding_tax'  => 'nullable|numeric|min:0',
            'sales_tax'        => 'nullable|numeric|min:0|max:100', // % rate
            'others'           => 'nullable|numeric|min:0',
            'drink_and_water'  => 'nullable|numeric|min:0',
            'advance_paid' => [
                'nullable',
                'numeric',
                'min:0',
              
            ],
            
            'grand_total' => 'nullable|numeric|min:0',
            'balance'     => 'nullable|numeric',
            
            'services' => 'nullable|array',
            'status'      => 'nullable|string|max:50',
        ],
        [
        // Booking No
        'booking_no.required' => 'The Serial No. field is required.',
        'booking_no.unique'   => 'The Serial No. has already been taken.',

        // Client
        'client_name.required' => 'Function Organizer Name is required.',
        'client_name.string'   => 'Function Organizer Name must be a valid text.',
        'client_name.max'      => 'Function Organizer Name may not be greater than 255 characters.',

        // Cell & Tel
        'client_cell1.required' => 'Cell number is required.',
        'client_cell1.regex'    => 'Cell number format must be 03XX-XXXXXXX.',
        'tel_res.required'      => 'Tel. Res. is required.',
        'tel_res.string'        => 'Tel. Res. must be a valid text.',
        'tel_res.min' => 'Tel. Res. must be at least 11 characters.',
        'tel_res.max' => 'Tel. Res. may not be greater than 15 characters.',

        // Date & Slot
        'date_program.required' => 'Function Date is required.',
        'date_program.date'     => 'Function Date must be a valid date.',
        'day_program.required'  => 'Day is required.',
        'day_program.max'       => 'Day may not be greater than 20 characters.',
        'service_type.required' => 'Slot is required.',
        'service_type.in'       => 'Slot must be either Morning or Evening.',

        // Function Type
        'type_program.required' => 'Occasion is required.',
        'hall_type.required'    => 'Function Type is required.',
        'hall_type.in'          => 'Function Type must be either Mix Gathering or Partition.',

        // Address & Guests
        'address.required'       => 'Address is required.',
        'total_persons.required' => 'Number of Guests is required.',
        'total_persons.integer'  => 'Number of Guests must be a valid number.',
        'total_persons.min'      => 'Number of Guests must be at least 1.',

        // Portion
        'portion.required'   => 'Hall Portion is required.',
        'portion.array'      => 'Hall Portion must be a valid selection.',
        'portion.min'        => 'At least one Hall Portion must be selected.',
        'portion.*.in'       => 'One or more selected Hall Portions are invalid.',

        // Charges
        'sound_system.required'  => 'Sound System selection is required.',
        'sound_system.in'        => 'Sound System must be Yes or No.',
        'total_charges.required' => 'Banquet Rent is required.',
        'total_charges.numeric'  => 'Banquet Rent must be a valid amount.',
        'total_charges.min'      => 'Banquet Rent cannot be negative.',
        'advance_paid.required'  => 'Advance Paid is required.',
        'advance_paid.numeric'   => 'Advance Paid must be a valid amount.',
    ],
    [
        'booking_no'    => 'Serial No.',
        'client_name'   => 'Function Organizer Name',
        'client_cell1'  => 'Cell',
        'tel_res'       => 'Tel. Res.',
        'date_program'  => 'Function Date',
        'day_program'   => 'Day',
        'service_type'  => 'Slot',
        'type_program'  => 'Occasion',
        'hall_type'     => 'Function Type',
        'address'       => 'Address',
        'total_persons' => 'Number of Guests',
        'portion'       => 'Hall Portion',
        'portion.*'     => 'Hall Portion',
        'sound_system'  => 'Sound System',
        'total_charges' => 'Banquet Rent',
        'advance_paid'  => 'Advance Paid',
    ]);
    
    $existingBookedPortions = Booking::where('date_program', $request->date_program)
            ->where('service_type', $request->service_type)
            ->where('status', 'booked')
            ->pluck('portion')
            ->toArray();
        
        $alreadyBooked = [];
        
        if (!empty($existingBookedPortions)) {
            $alreadyBooked = array_unique(
                array_merge(...array_map('json_decode', $existingBookedPortions))
            );
        }
        
        // Requested portions
        $requestedPortions = $request->portion ?? [];
        
        // Intersection check
        $conflictPortions = array_intersect($requestedPortions, $alreadyBooked);
        
        if (!empty($conflictPortions)) {
            return back()
                ->withInput()
                ->with('swal_error',
                    'Selected portion(s) already booked for this date and service: '
                    . implode(', ', $conflictPortions)
                );
        }
        
        if ($validatedData['advance_paid'] > $validatedData['grand_total']) {
             return back()->withInput()->with('swal_error', 'Advance paid cannot be greater than grand total.');
        } 
        
        $total_limit = Portion::whereIn('name', $request->portion)->sum('guest_limit');

        if ($request->total_persons > $total_limit) {
             return back()->withInput()->with('swal_error', 'Please enter a number of guests within the allowed limit for the selected portions.');
        }
        
        if (empty($request->method)) {
            return back()
                ->withInput()
                ->with('swal_error', 'At least one payment method is required.');
        }
    
        // defaults
        $validatedData['withholding_tax']   = $validatedData['withholding_tax'] ?? 0;
        $validatedData['sales_tax']         = $validatedData['sales_tax'] ?? 0;
        $validatedData['others']            = $validatedData['others'] ?? 0;
        $validatedData['drink_and_water']   = $validatedData['drink_and_water'] ?? 0;
        $validatedData['advance_paid']      = $validatedData['advance_paid'] ?? 0;
        $validatedData['total_discount']    = $validatedData['total_discount'] ?? 0;
        
        $rent   = (float) $validatedData['total_charges'];
        $wht    = (float) $validatedData['withholding_tax'];
        $oth    = (float) $validatedData['others'];
        $daw    = (float) $validatedData['drink_and_water'];
        $stRate = (float) $validatedData['sales_tax'];
        $adv    = (float) $validatedData['advance_paid'];
        
        $subtotal = $rent + $wht;
        
        $stAmount = ($subtotal * $stRate) / 100;
        
        $discRaw    = trim($validatedData['total_discount'] ?? '');
        $discAmount = 0;
        
        if ($discRaw !== '') {
            if (str_ends_with($discRaw, '%')) {
                // percentage discount
                $rate = (float) str_replace('%', '', $discRaw);
                $discAmount = ($subtotal * $rate) / 100;
            } else {
                // flat discount
                $discAmount = (float) $discRaw;
            }
        }
        
        // discount cannot exceed subtotal
        $discAmount = min($discAmount, $subtotal);
        // -------------------------------------------------------
        
        // grand total
        $grandTotal = $subtotal + $stAmount - $discAmount + $oth + $daw;
        
        // balance
        $balance = $grandTotal - $adv;

        $validatedData['grand_total'] = round($grandTotal, 2);
        $validatedData['balance']     = round($balance, 2);

        // store portion as JSON (agar DB JSON type hai to json_encode ok)
        $validatedData['portion'] = json_encode(array_values(array_unique($validatedData['portion'])));
    
        // status default (aap jo use kar rahe ho)
        $validatedData['status'] = $validatedData['status'] ?? 'booked';
        
        $validatedData['paid_status'] =
        ($validatedData['balance'] > 0 )
            ? 'due'
            : 'paid';
    
        // Save booking
        $booking = Booking::create($validatedData);
        $booking_id = $booking->id;
        
        $servicesTotal = 0;
    
        if ($request->filled('services')) {
            $servicesTotal = $this->calculate_services_total(
                $request->services,
                $booking_id,
                (int) $validatedData['total_persons'],
                'other'
            );
        }
        
        $drink_And_water_Total = 0;
        if ($request->filled('drink_and_water_services')) {
            $drink_And_water_Total = $this->calculate_services_total(
                $request->drink_and_water_services,
                $booking_id,
                (int) $validatedData['total_persons'],
                'drink_water'
            );
        }
        
    $rent   = (float) $validatedData['total_charges'];
    $wht    = (float) $validatedData['withholding_tax'];
    $oth    = (float) $servicesTotal;
    $daw    = (float) $drink_And_water_Total;
    $stRate = (float) $validatedData['sales_tax'];
    $adv    = (float) $validatedData['advance_paid'];
    
    // subtotal
    $subtotal = $rent + $wht;
    
    // sales tax
    $stAmount = ($subtotal * $stRate) / 100;
    
    $discRaw    = trim($validatedData['total_discount'] ?? '');
    $discAmount = 0;
    
    if ($discRaw !== '') {
        if (str_ends_with($discRaw, '%')) {
            // percentage discount
            $rate = (float) str_replace('%', '', $discRaw);
            $discAmount = ($subtotal * $rate) / 100;
        } else {
            // flat discount
            $discAmount = (float) $discRaw;
        }
    }
    
    // discount subtotal se zyada na ho
    $discAmount = min($discAmount, $subtotal);
    // --------------------------------------------------------
    
    // grand total
    $grandTotal = $subtotal - $discAmount + $stAmount + $oth + $daw;
    
    // balance
    $balance = $grandTotal - $adv;

    $booking->update([
        'others'       => round($oth, 2),
        'drink_and_water'  => round($daw, 2),
        'grand_total'  => round($grandTotal, 2),
        'balance'      => round($balance, 2),
        'paid_status'  => ($balance > 0 ? 'due' : 'paid'),
    ]);
    
    if($adv > 0){
        $account_id = ChartOfAccount::where('name', $request->method)->first()->id;
        $latestReceipt = ReceiptVoucher::latest('id')->first();
        if ($latestReceipt) {
                $lastReceiptNo = (int) $latestReceipt->id;
                $nextReceiptNo = str_pad($lastReceiptNo + 1, 4, '0', STR_PAD_LEFT);  
            } else {
                $nextReceiptNo = '0001';
            }
        $rv=[
                'rv_number' => $nextReceiptNo,
                'date' => $validatedData['date'],
                'amount' => $adv,
                'received_from' => $validatedData['client_name'],
                'booking_id' => $booking_id,
                'account_id' => $account_id,
                'method' => $request->method,
                'is_first' => 'yes'
            ];
            $receiptVoucher = ReceiptVoucher::create($rv);
            $this->postReceiptVoucherJournal($receiptVoucher);
        }
            
        // Chart of account create (same) create code comment kia hai chart of account ka account head open hota hai
        // ChartOfAccount::create([
        //     'name'          => $validatedData['booking_no'],
        //     'code'          => 'LIAB-' . strtoupper(Str::random(4)),
        //     'type'          => 'liability',
        //     'balance_type'  => 'credit',
        //     'is_group'      => false,
        //     'status'        => 1,
        // ]);
        
        // DB::commit();
    
        return redirect()
            ->route('admin.bookings.index')
            ->with('success', 'Booking created successfully and related liability account handled.');
            
        // } catch (\Throwable $e) {
        //     DB::rollBack();
        //     return back()->withInput()->with('swal_error', 'Something went wrong: '.$e->getMessage());
        // }
    }

    public function show($id)
    {
          $admin = User::where('role_id', 1)->first();
        $booking = Booking::with(['services.cardItem'])->findOrFail($id);
         $invoiceFooter = InvoiceFooter::first();
        $services = ServiceCardItem::where('is_active', 1)->get();
        return view('bookings.show', compact('booking','services' , 'invoiceFooter' ,'admin'));
    }
    
    public function updateStatus(Request $request, $id)
    {
    $booking = Booking::findOrFail($id);
    $newStatus = $request->status;

    // Allowed statuses
    $allowedStatuses = ['booked', 'canceled', 'shift'];
    if (!in_array($newStatus, $allowedStatuses)) {
        return response()->json([
            'success' => false,
            'message' => 'Invalid status!'
        ]);
    }
    
    if ($newStatus === 'shift') {
        if (trim((string)$request->shift_reason) === '') {
            return response()->json([
                'success' => false,
                'message' => 'Shift reason is required!'
            ]);
        }
    }
    
    if ($newStatus === 'canceled') {
        if (trim((string)$request->cancel_reason) === '') {
            return response()->json([
                'success' => false,
                'message' => 'Cancel reason is required!'
            ]);
        }
    }

    // Check portions only if marking as booked
    if ($newStatus === 'booked') {
        $bookedPortions = Booking::where('date_program', $booking->date_program)
                                ->where('status', 'booked')
                                ->where('service_type', $booking->service_type)
                                ->pluck('portion')
                                ->toArray();
    
        $bookedPortions = array_unique(array_merge(...array_map('json_decode', $bookedPortions)));
        $bookingPortions = json_decode($booking->portion, true);
        $allPortions = Portion::where('is_active', 1)->orderBy('name')->pluck('name')->toArray(); 
        $availablePortions = array_diff($allPortions, $bookedPortions);
        
        if (!empty(array_intersect($bookedPortions, $bookingPortions))) {
            $availableMessage = !empty($availablePortions) 
                ? ' Only available portions on this date: ' . implode(', ', $availablePortions) . '.' 
                : '';
        
            return response()->json([
                'success' => false,
                'message' => 'Some portions are already booked.' . $availableMessage . ' Please edit the booking and change the date to update the status.'
            ]);
        }
    }
    
    $booking->status = $newStatus;
    
    if ($newStatus === 'shift') {
        $booking->shift_reason  = trim((string)$request->shift_reason);
    }
    
    if ($newStatus === 'canceled') {
        $booking->cancel_reason = trim((string)$request->cancel_reason);
    }
    
    $booking->save();

    return response()->json([
        'success' => true,
        'status' => $booking->status
    ]);
}

    public function edit($id)
    {
        $booking = Booking::findOrFail($id);
        $count = Booking::count() + 1;
        $bookingNo = 'BN-' . str_pad($id, 3, '0', STR_PAD_LEFT);
        $services = ServiceCardItem::where('is_active', 1)->get();
        $portions = Portion::where('is_active', 1)->orderBy('name')->get();
        $receiptVoucher = ReceiptVoucher::where('is_first', 'yes')
        ->where('booking_id', $id)
        ->first();
        $paymentAccounts = ChartOfAccount::where('is_payment_method', true)->get();
        $occasions = Occasion::where('status', true)->get();

        return view('bookings.create', compact('booking', 'count','services', 'portions', 'bookingNo', 'receiptVoucher', 'paymentAccounts', 'occasions'));
    }

    public function update(Request $request, $id)
    {
        // DB::beginTransaction();
                
        // try {
            
        $booking = Booking::findOrFail($id);
    
        // Preprocess sales_tax ("10" or "10%" -> 10.00)
        if ($request->filled('sales_tax')) {
            $rate = preg_replace('/[^0-9.\-]/', '', (string) $request->sales_tax);
            $request->merge(['sales_tax' => $rate === '' ? 0 : (float) $rate]);
        }

         $activePortions = Portion::where('is_active', 1)
            ->pluck('name')
            ->toArray();
            
            if (empty($activePortions)) {
                return response()->json([
                    'success' => false,
                    'message' => 'No active portions available.'
                ], 422);
            }
    
        // Validate input
        $validatedData = $request->validate([
            
            'date'         => 'required|date',
            'booking_no'   => 'required|string|max:255|unique:bookings,booking_no,' . $id,
            'date_program' => [
                'required',
                'date_format:d/m/Y',
                function ($attribute, $value, $fail) {
                    // Carbon try
                    try {
                        $date = Carbon::createFromFormat('d/m/Y', $value);
                        if ($date->format('Y') < 1000) {
                            $fail('Year must be 4 digits.');
                        }
                    } catch (\Exception $e) {
                        $fail('Invalid date format.');
                    }
                },
                Rule::when(
                    ($booking->status === 'booked'),
                    ['after_or_equal:today']
                ),
            ],
            'day_program'  => 'required|string|max:20',
            'service_type' => 'required|in:Morning,Evening',
            'client_name'  => 'required|string|max:255',
            'cnic' => [
                    'nullable',
                    'regex:/^\d{5}-\d{7}-\d$/'
                ],
            'address'      => 'required|string|max:255',
            'tel_res' => 'required|string|min:11|max:15',
            'client_cell1' => [
                'required',
                'regex:/^03[0-9]{2}-[0-9]{7}$/'
            ],
            'office'       => 'nullable|string|max:100',
            'total_persons'=> 'required|integer|min:1',
            'type_program' => 'required|string|max:255',
            'description'  => 'nullable|string|max:1000',
            
            'portion' => 'required|array|min:1',
            'portion.*'      => ['required', Rule::in($activePortions)],
            'hall_type' => 'required|in:Mix Gathering,Partition',
            
            'sound_system'      => 'required|in:Yes,No',
            'total_charges'    => 'required|numeric|min:0',
            'total_discount' => ['nullable', 'regex:/^\d+(\.\d+)?%?$/'],
            'withholding_tax'  => 'nullable|numeric|min:0',
            'sales_tax'        => 'nullable|numeric|min:0|max:100', // % rate
            'others'           => 'nullable|numeric|min:0',
            'drink_and_water'  => 'nullable|numeric|min:0',
            'advance_paid' => [
                'nullable',
                'numeric',
               'min:0',
            ],
            
            'grand_total' => 'nullable|numeric|min:0',
            'balance'     => 'nullable|numeric',
            
            'services' => 'nullable|array',
            'status'      => 'nullable|string|max:50',
        ],
        
        [
        // Booking No
        'booking_no.required' => 'The Serial No. field is required.',
        'booking_no.unique'   => 'The Serial No. has already been taken.',

        // Client
        'client_name.required' => 'Function Organizer Name is required.',
        'client_name.string'   => 'Function Organizer Name must be a valid text.',
        'client_name.max'      => 'Function Organizer Name may not be greater than 255 characters.',

        // Cell & Tel
        'client_cell1.required' => 'Cell number is required.',
        'client_cell1.regex'    => 'Cell number format must be 03XX-XXXXXXX.',
        'tel_res.required'      => 'Tel. Res. is required.',
        'tel_res.string'        => 'Tel. Res. must be a valid text.',
        'tel_res.min' => 'Tel. Res. must be at least 11 characters.',
        'tel_res.max' => 'Tel. Res. may not be greater than 15 characters.',

        // Date & Slot
        'date_program.required' => 'Function Date is required.',
        'date_program.date'     => 'Function Date must be a valid date.',
        'day_program.required'  => 'Day is required.',
        'day_program.max'       => 'Day may not be greater than 20 characters.',
        'service_type.required' => 'Slot is required.',
        'service_type.in'       => 'Slot must be either Morning or Evening.',

        // Function Type
        'type_program.required' => 'Occasion is required.',
        'hall_type.required'    => 'Function Type is required.',
        'hall_type.in'          => 'Function Type must be either Mix Gathering or Partition.',

        // Address & Guests
        'address.required'       => 'Address is required.',
        'total_persons.required' => 'Number of Guests is required.',
        'total_persons.integer'  => 'Number of Guests must be a valid number.',
        'total_persons.min'      => 'Number of Guests must be at least 1.',

        // Portion
        'portion.required'   => 'Hall Portion is required.',
        'portion.array'      => 'Hall Portion must be a valid selection.',
        'portion.min'        => 'At least one Hall Portion must be selected.',
        'portion.*.in'       => 'One or more selected Hall Portions are invalid.',

        // Charges
        'sound_system.required'  => 'Sound System selection is required.',
        'sound_system.in'        => 'Sound System must be Yes or No.',
        'total_charges.required' => 'Banquet Rent is required.',
        'total_charges.numeric'  => 'Banquet Rent must be a valid amount.',
        'total_charges.min'      => 'Banquet Rent cannot be negative.',
        'advance_paid.required'  => 'Advance Paid is required.',
        'advance_paid.numeric'   => 'Advance Paid must be a valid amount.',
    ],
    [
        'booking_no'    => 'Serial No.',
        'client_name'   => 'Function Organizer Name',
        'client_cell1'  => 'Cell',
        'tel_res'       => 'Tel. Res.',
        'date_program'  => 'Function Date',
        'day_program'   => 'Day',
        'service_type'  => 'Slot',
        'type_program'  => 'Occasion',
        'hall_type'     => 'Function Type',
        'address'       => 'Address',
        'total_persons' => 'Number of Guests',
        'portion'       => 'Hall Portion',
        'portion.*'     => 'Hall Portion',
        'sound_system'  => 'Sound System',
        'total_charges' => 'Banquet Rent',
        'advance_paid'  => 'Advance Paid',
    ]);
    
    
    $validatedData['date_program'] = date('Y-m-d', strtotime(str_replace('/', '-', $validatedData['date_program'])));
           
        // Check already booked portions (excluding current booking)
        $existingBookedPortions = Booking::where('date_program', $request->date_program)
            ->where('service_type', $request->service_type)
            ->where('status', 'booked')
            ->where('id', '!=', $id) // current booking exclude
            ->pluck('portion')
            ->toArray();
        
        $alreadyBooked = [];
        
        if (!empty($existingBookedPortions)) {
            $alreadyBooked = array_unique(
                array_merge(...array_map('json_decode', $existingBookedPortions))
            );
        }
        
        // Requested portions
        $requestedPortions = $request->portion ?? [];
        
        // Intersection check
        $conflictPortions = array_intersect($requestedPortions, $alreadyBooked);
        
        if (!empty($conflictPortions)) {
            return back()
                ->withInput()
                ->with('swal_error',
                    'Selected portion(s) already booked for this date and service: '
                    . implode(', ', $conflictPortions)
                );
        }
        
        if (empty($request->method)) {
            return back()
                ->withInput()
                ->with('swal_error', 'At least one payment method is required.');
        }
        
        $receiptVouchers = ReceiptVoucher::where('booking_id', $id)->get();
        $voucherCount = $receiptVouchers->count();
        
        
        $firstVoucher = ReceiptVoucher::where('booking_id', $id)
        ->sum('amount');
        $message = '';
        if ($voucherCount > 1 && $firstVoucher && (float) $firstVoucher != (float) $validatedData['advance_paid']) {
            // Multiple vouchers exist, do NOT update advance_paid from booking form
            $validatedData['advance_paid'] = (float) $firstVoucher;
            $message = 'Advance paid cannot be updated because multiple ReceiptVouchers exist. Advance amount is controlled via the first ReceiptVoucher.';
        }
        
        if ($validatedData['advance_paid'] > $validatedData['grand_total']) {
             return back()->withInput()->with('swal_error', 'Advance paid cannot be greater than grand total.');
        }
        
        $total_limit = Portion::whereIn('name', $request->portion)->sum('guest_limit');

        if ($request->total_persons > $total_limit) {
             return back()->withInput()->with('swal_error', 'Please enter a number of guests within the allowed limit for the selected portions.');
        }

    
        // Defaults for nullable numeric fields
        $validatedData['withholding_tax'] = $validatedData['withholding_tax'] ?? 0;
        $validatedData['sales_tax']       = $validatedData['sales_tax'] ?? 0;
        $validatedData['others']          = $validatedData['others'] ?? 0;
        $validatedData['drink_and_water'] = $validatedData['drink_and_water'] ?? 0;
        $validatedData['advance_paid']    = $validatedData['advance_paid'] ?? 0;
        $validatedData['total_discount']    = $validatedData['total_discount'] ?? 0;
    
        // Calculate services total if provided
        $servicesTotal = 0;
            // Remove old services
            $booking->services()->delete();
    
        if ($request->filled('services')) {
            
            $servicesTotal = $this->calculate_services_total(
                $request->services,
                $booking->id,
                (int) $validatedData['total_persons'],
                'other'
            );
        }
        
        $drink_And_water_Total = 0;
            // Remove old drink_and_water_services
            $booking->drink_and_water_services()->delete();
        if ($request->filled('drink_and_water_services')) {
    
            $drink_And_water_Total = $this->calculate_services_total(
                $request->drink_and_water_services,
                $booking->id,
                (int) $validatedData['total_persons'],
                'drink_water'
            );
        }
    
        // Compute totals
        $rent   = (float) $validatedData['total_charges'];
        $wht    = (float) $validatedData['withholding_tax'];
        $oth    = (float) $servicesTotal;
        $daw    = (float) $drink_And_water_Total;
        $stRate = (float) $validatedData['sales_tax'];
        $adv    = (float) $validatedData['advance_paid'];
        
        // subtotal
        $subtotal = $rent + $wht;
        
        // sales tax
        $stAmount = ($subtotal * $stRate) / 100;
        
        // ---------------- DISCOUNT LOGIC ----------------
        $discRaw = trim($validatedData['total_discount'] ?? '0');
        $discAmount = 0;
        
        if ($discRaw !== '') {
            if (str_ends_with($discRaw, '%')) {
                // Percentage discount
                $rate = (float) str_replace('%', '', $discRaw);
                $discAmount = ($subtotal * $rate) / 100;
            } else {
                // Flat discount
                $discAmount = (float) $discRaw;
            }
        }
        
        // safety (discount can't exceed subtotal)
        $discAmount = min($discAmount, $subtotal);
        // ------------------------------------------------
        
        // grand total
        $grandTotal = $subtotal + $stAmount - $discAmount + $oth + $daw;
        
        // balance
        $balance = $grandTotal - $adv;
        
        // Assign values
        $validatedData['others']            = round($oth, 2);
        $validatedData['drink_and_water']   = round($daw, 2);
        $validatedData['grand_total']       = round(max($grandTotal, 0), 2);
        $validatedData['balance']           = round(max($balance, 0), 2);
        $validatedData['paid_status']       = $balance > 0 ? 'due' : 'paid';
    
        // Encode portion array as JSON
        $validatedData['portion'] = json_encode(array_values(array_unique($validatedData['portion'])));
    
        // Sync ChartOfAccount if booking_no changed  chart of account create code comment kia hai account head open hota tha
        // if ($booking->booking_no !== $validatedData['booking_no']) {
        //     $oldBookingNo = $booking->booking_no;
        //     $newBookingNo = $validatedData['booking_no'];
    
        //     $account = ChartOfAccount::where('name', $oldBookingNo)->first();
        //     if ($account) {
        //         $account->update(['name' => $newBookingNo]);
        //     } else {
        //         ChartOfAccount::create([
        //             'name'         => $newBookingNo,
        //             'code'         => 'LIAB-' . strtoupper(Str::random(4)),
        //             'type'         => 'liability',
        //             'balance_type' => 'credit',
        //             'is_group'     => false,
        //             'status'       => 1,
        //         ]);
        //     }
        // }
        
        $validatedData['status'] = ($booking->status === 'shift') ? 'booked' : $booking->status;

        // Update booking
        $booking->update($validatedData);
        
    if($voucherCount == 1){
        // Update first ReceiptVoucher
        $receiptVoucher = ReceiptVoucher::where('is_first', 'yes')
            ->where('booking_id', $id)
            ->first();
        $account_id = ChartOfAccount::where('name', $request->method)->first()->id;
        if ($receiptVoucher) {
            $receiptVoucher->update([
                'date'          => $validatedData['date'],
                'amount'        => $adv,
                'account_id' => $account_id,
                'method' => $request->method,
                'received_from' => $validatedData['client_name'],
            ]);
            $this->postReceiptVoucherJournal($receiptVoucher);
        }
    }
    
    if(!$voucherCount && $adv > 0){
        $account_id = ChartOfAccount::where('name', $request->method)->first()->id;
        $latestReceipt = ReceiptVoucher::latest('id')->first();
        if ($latestReceipt) {
                $lastReceiptNo = (int) $latestReceipt->id;
                $nextReceiptNo = str_pad($lastReceiptNo + 1, 4, '0', STR_PAD_LEFT);  
            } else {
                $nextReceiptNo = '0001';
            }
        $rv=[
                'rv_number' => $nextReceiptNo,
                'date' => $validatedData['date'],
                'amount' => $adv,
                'received_from' => $validatedData['client_name'],
                'booking_id' => $id,
                'account_id' => $account_id,
                'method' => $request->method,
                'is_first' => 'yes'
            ];
            $receiptVoucher = ReceiptVoucher::create($rv);
            $this->postReceiptVoucherJournal($receiptVoucher);
    }
        // DB::commit();
        return redirect()
            ->route('admin.bookings.index')
            ->with('success', 'Booking updated successfully and related Chart of Account synced.')
            ->with('info', $message);
            
        // } catch (\Throwable $e) {
        //         DB::rollBack();
        //         return back()->withInput()->with('swal_error', 'Something went wrong: '.$e->getMessage());
        //     }
    }

    // public function destroy($id)
    // {
    //     $booking = Booking::findOrFail($id);
    //     $booking->delete();

    //     return redirect()->route('admin.bookings.index')->with('success', 'Booking deleted successfully.');
    // }
    
    public function getReceipt($id)
    {
        $vouchers = ReceiptVoucher::where('booking_id', $id)->get();
        $booking = Booking::findOrFail($id);
        if ($vouchers->isEmpty()) {
            return response()->json(['error' => 'No vouchers found for this booking'], 404);
        }
        return response()->json(['html' => view('partials.receipt', compact('vouchers','booking'))->render()]);
    }
    
    public function getReceiptSummary($id)
    {
        $booking = Booking::findOrFail($id);
    
        $vouchers = ReceiptVoucher::where('booking_id', $id)
            ->orderBy('id', 'desc')
            ->get();
    
        if ($vouchers->isEmpty()) {
            return response()->json(['error' => 'No vouchers found for this booking'], 404);
        }
    
        return response()->json([
            'html' => view('partials.receipt_summary_print', compact('booking','vouchers'))->render()
        ]);
    }
    
    public function getBookedPortions(Request $request)
    {
        $date = $request->date_program;
    
        $result = [];
    
        foreach (['Morning', 'Evening'] as $type) {
    
            $booked = Booking::where('date_program', $date)
                ->where('service_type', $type)
                ->where('status', 'booked')
                ->pluck('portion')
                ->toArray();
    
            if (!empty($booked)) {
                $booked = array_unique(
                    array_merge(...array_map('json_decode', $booked))
                );
            }
    
            $all = Portion::where('is_active', 1)->orderBy('name')->pluck('name')->toArray();
    
            $result[$type] = [
                'booked'    => $booked,
                'available' => array_values(array_diff($all, $booked))
            ];
        }
    
        return response()->json($result);
    }

    private function calculate_services_total(array $services, int $booking_id, int $persons, $group): float
    {
        $grand = 0;
    
        foreach ($services as $srv) {
    
            $price    = (float) ($srv['unit_price'] ?? 0);
            $discount = (float) ($srv['discount'] ?? 0);
            $qty      = (int) ($srv['quantity'] ?? 1);
    
            if ($srv['pricing_type'] === 'per_head') {
                $subtotal = $price * $persons;
            } else {
                $subtotal = $price * $qty;
            }
    
            $total = max(0, $subtotal - $discount);
    
            BookingService::create([
                'booking_id'    => $booking_id,
                'service_id'    => $srv['service_id'] ?? null,
                'service_title' => $srv['title'],
                'pricing_type'  => $srv['pricing_type'],
                'unit_price'    => $price,
                'discount'      => $discount,
                'quantity'      => $qty,
                'persons'       => $persons,
                'total'         => round($total, 2),
                'service_category'  => $group ?? 'other',
            ]);
    
            $grand += $total;
        }
    
        return round($grand, 2);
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
