<?php

namespace App\Http\Controllers;

use App\Models\Estimate;
use App\Models\ReceiptVoucher;
use Illuminate\Http\Request;
use App\Models\ChartOfAccount;
use App\Models\Portion;
use App\Models\ServiceCardItem;
use Illuminate\Support\Str;
use App\Models\EstimateService;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use App\CPU\Helpers;
use Auth;

class EstimateController extends Controller
{
    
    public function __construct()
    {
        $this->middleware(['auth']);
    
        $this->middleware(function ($request, $next) {
    
            if (!Helpers::module_permission_check('event_estimates')) {
                return redirect()->route('admin.dashboard')
                    ->with('error', 'You do not have permission to perform this action. If you would like to proceed, please contact the administrator for access.');
            }
    
            return $next($request);
        });
    }
    
    // Display a listing of the Estimates.
    public function index()
    {
        $estimates = Estimate::all();
        return view('estimate.index', compact('estimates'));
    }

    // Show the form for creating a new estimate.
    public function create()
    {   
        $count = Estimate::count();
        $count = $count+1;
        
        $services = ServiceCardItem::where('is_active', 1)->get();
        $portions = Portion::where('is_active', 1)->orderBy('name')->get();
         
        return view('estimate.create',compact('count', 'services','portions'));
    }

    // Store a newly created estimate in storage.
    public function store(Request $request)
    {
        DB::beginTransaction();
    
        try {
            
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
            
            'services' => 'nullable|array',
    
            'client_name'  => 'required|string|max:255',
            'client_cell1' => 'required|string|max:20',
            
            'portion' => 'required|array|min:1',
            'portion.*'      => ['required', Rule::in($activePortions)],
            
    
            // 'date_program' => 'required|date',
            'date_program' => [
                'required',
                'date',
                'after_or_equal:today'
            ],
            'day_program'  => 'required|string|max:20',
            'total_persons'=> 'required|integer|min:1',
            'type_program' => 'required|string|max:255',
    
            // strict Morning/Evening
            'service_type' => 'required|in:Morning,Evening',
    
            'total_charges'    => 'required|numeric|min:0',
            'withholding_tax'  => 'nullable|numeric|min:0',
            'sales_tax'        => 'nullable|numeric|min:0|max:100', // % rate
            'others'           => 'nullable|numeric|min:0',
            
            // we will compute these server-side for safety
            'grand_total' => 'nullable|numeric|min:0',
            
        ]);
        
        $total_limit = Portion::whereIn('name', $request->portion)->sum('guest_limit');

        if ($request->total_persons > $total_limit) {
             return back()->withInput()->with('swal_error', 'Please enter a number of guests within the allowed limit for the selected portions.');
        }
    
        // defaults
        $validatedData['withholding_tax'] = $validatedData['withholding_tax'] ?? 0;
        $validatedData['sales_tax']       = $validatedData['sales_tax'] ?? 0;
        $validatedData['others']          = $validatedData['others'] ?? 0;
    
        // server-side totals (same logic as UI):
        // subtotal = rent + wht
        // salesTaxAmount = subtotal * (rate/100)
        // grand_total = subtotal + salesTaxAmount + others
        $rent     = (float) $validatedData['total_charges'];
        $wht      = (float) $validatedData['withholding_tax'];
        $oth      = (float) $validatedData['others'];
        $stRate   = (float) $validatedData['sales_tax'];
    
        $subtotal     = $rent + $wht;
        $stAmount     = ($subtotal * $stRate) / 100;
        $grandTotal   = $subtotal + $stAmount + $oth;
    
        $validatedData['grand_total'] = round($grandTotal, 2);
        
        // store portion as JSON (agar DB JSON type hai to json_encode ok)
        $validatedData['portion'] = json_encode(array_values(array_unique($validatedData['portion'])));
    
    
        // Save estimate
        $estimate = Estimate::create($validatedData);
        $estimate_id = $estimate->id;
        
        $servicesTotal = 0;
    
        if ($request->filled('services')) {
            $servicesTotal = $this->calculate_services_total(
                $request->services,
                $estimate_id,
                (int) $validatedData['total_persons']
            );
        }
        
    $rent   = (float) $validatedData['total_charges'];
    $wht    = (float) $validatedData['withholding_tax'];
    $oth    = (float) $servicesTotal;
    $stRate = (float) $validatedData['sales_tax'];
    
    $subtotal   = $rent + $wht;
    $stAmount   = ($subtotal * $stRate) / 100;
    $grandTotal = $subtotal + $stAmount + $oth;
    
    $estimate->update([
        'others'       => round($oth, 2),
        'grand_total'  => round($grandTotal, 2),
        
    ]);

    DB::commit();

        return redirect()
            ->route('admin.estimates.index')
            ->with('success', 'Estimate created successfully.');
            
    } catch (\Throwable $e) {
        DB::rollBack();
        return back()->withInput()->with('swal_error', 'Something went wrong: '.$e->getMessage());
    }
}

    // Display the specified estimate.
    public function show($id)
    {
        $estimate = Estimate::with(['services.cardItem'])->findOrFail($id);
        $services = ServiceCardItem::where('is_active', 1)->get();
        return view('estimate.show', compact('estimate','services'));
    }
    
    // Show the form for editing the specified estimate.
    public function edit($id)
    {
        $estimate = Estimate::findOrFail($id);
        $count = Estimate::count();
        $count = $count+1;
        $services = ServiceCardItem::where('is_active', 1)->get();
        $portions = Portion::where('is_active', 1)->orderBy('name')->get();
        return view('estimate.create', compact('estimate', 'count','services', 'portions'));
    }

    public function update(Request $request, $id)
    {
        DB::beginTransaction();
        
            try {
        $estimate = Estimate::findOrFail($id);
    
        // Preprocess date_program (DD/MM/YYYY -> Y-m-d)
        if ($request->filled('date_program')) {
            $request->merge([
                'date_program' => date('Y-m-d', strtotime(str_replace('/', '-', $request->date_program)))
            ]);
        }
    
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
            
            'client_name'  => 'required|string|max:255',
            'client_cell1' => 'required|string|max:20',
            
            'portion' => 'required|array|min:1',
            'portion.*'      => ['required', Rule::in($activePortions)],
            
            'date_program' => [
                'required',
                'date',
                'after_or_equal:today'
            ],
            'day_program'  => 'required|string|max:20',
            'total_persons'=> 'required|integer|min:1',
            'type_program' => 'required|string|max:255',
            'service_type' => 'required|in:Morning,Evening',
            'total_charges'   => 'required|numeric|min:0',
            'withholding_tax' => 'nullable|numeric|min:0',
            'sales_tax'       => 'nullable|numeric|min:0|max:100',
            'others'          => 'nullable|numeric|min:0',
            
            'grand_total' => 'nullable|numeric|min:0',
            
        ]);
        
        $total_limit = Portion::whereIn('name', $request->portion)->sum('guest_limit');
    
            if ($request->total_persons > $total_limit) {
                 return back()->withInput()->with('swal_error', 'Please enter a number of guests within the allowed limit for the selected portions.');
            }
    
        // Defaults for nullable numeric fields
        $validatedData['withholding_tax'] = $validatedData['withholding_tax'] ?? 0;
        $validatedData['sales_tax']       = $validatedData['sales_tax'] ?? 0;
        $validatedData['others']          = $validatedData['others'] ?? 0;
    
        // Calculate services total if provided
        $servicesTotal = 0;
        if ($request->filled('services')) {
            // Remove old services
            $estimate->services()->delete();
    
            $servicesTotal = $this->calculate_services_total(
                $request->services,
                $estimate->id,
                (int) $validatedData['total_persons']
            );
        }
    
        // Compute totals
        $rent   = (float) $validatedData['total_charges'];
        $wht    = (float) $validatedData['withholding_tax'];
        $oth    = (float) $servicesTotal;
        $stRate = (float) $validatedData['sales_tax'];
    
        $subtotal   = $rent + $wht;
        $stAmount   = ($subtotal * $stRate) / 100;
        $grandTotal = $subtotal + $stAmount + $oth;
    
        $validatedData['others']       = round($oth, 2);
        $validatedData['grand_total']  = round($grandTotal, 2);
        // store portion as JSON (agar DB JSON type hai to json_encode ok)
            $validatedData['portion'] = json_encode(array_values(array_unique($validatedData['portion'])));
    
        // Update estimate
        $estimate->update($validatedData);
        
        DB::commit();
    
            return redirect()
            ->route('admin.estimates.index')
            ->with('success', 'Estimate updated successfully.');
                
        } catch (\Throwable $e) {
            DB::rollBack();
            return back()->withInput()->with('swal_error', 'Something went wrong: '.$e->getMessage());
        }
    }

    // Remove the specified estimate from storage.
    public function destroy($id)
    {
        $estimate = Estimate::findOrFail($id);
        $estimate->delete();

        return redirect()->route('admin.estimates.index')->with('success', 'Estimate deleted successfully.');
    }

    private function calculate_services_total(array $services, int $estimate_id, int $persons): float
    {
        $grand = 0;
    
        foreach ($services as $srv) {
    
            $price = (float) ($srv['unit_price'] ?? 0);
            $qty   = (int) ($srv['quantity'] ?? 1);
    
            // per_head → discount NOT allowed
            $discount = ($srv['pricing_type'] === 'flat')
                ? (float) ($srv['discount'] ?? 0)
                : 0;
    
            $subtotal = ($srv['pricing_type'] === 'per_head')
                ? $price * $persons
                : $price * $qty;
    
            $total = max(0, $subtotal - $discount);
    
            EstimateService::create([
                'estimate_id'   => $estimate_id,
                'service_id'    => $srv['service_id'] ?? null,
                'service_title' => $srv['title'],
                'pricing_type'  => $srv['pricing_type'],
                'unit_price'    => $price,
                'discount'      => $discount,
                'quantity'      => $qty,
                'persons'       => $persons,
                'total'         => round($total, 2),
            ]);
    
            $grand += $total;
        }
    
        return round($grand, 2);
    }
}
