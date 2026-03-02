<?php

namespace App\Http\Controllers;

use App\Models\Portion;
use Illuminate\Http\Request;
use App\Models\Booking;
use App\CPU\Helpers;
use Auth;

class PortionController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth']);
    
        $this->middleware(function ($request, $next) {
    
            if (!Helpers::module_permission_check('banquet_setup')) {
                return redirect()->route('admin.dashboard')
                    ->with('error', 'You do not have permission to perform this action. If you would like to proceed, please contact the administrator for access.');
            }
    
            return $next($request);
        });
    }
    
    public function index()
    {
        $portions = Portion::orderBy('id')->get();
        return view('portions.index', compact('portions'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:100|unique:portions,name',
            'guest_limit' => 'required|integer|min:1'
        ]);
    
        $portion = Portion::create([
            'name' => strtoupper($request->name),
            'guest_limit' => $request->guest_limit
        ]);
    
        return response()->json([
            'status'  => 'success',
            'message' => 'Portion added successfully',
            'data'    => $portion
        ]);
    }

    public function update(Request $request, $id)
    {
        $portion = Portion::findOrFail($id);
        $newName = strtoupper($request->name);
    
        // Check future bookings
        $futureCount = Booking::where('date_program', '>=', now()->toDateString())
        ->where('status', 'approved')
        ->get()
        ->filter(function($b) use ($portion) {
            $portions = json_decode($b->portion, true) ?? [];
            return in_array(strtoupper($portion->name), $portions);
        })->count();
    
        if($futureCount > 0){
            return response()->json([
                'status' => 'error',
                'message' => "Cannot edit this portion. It is already used in $futureCount future booking(s)."
            ], 422);
        }
    
        // Unique validation
        $request->validate([
            'name' => 'required|string|max:100|unique:portions,name,' . $portion->id,
            'guest_limit' => 'required|integer|min:1'
        ]);
    
        $portion->update([
            'name' => $newName,
            'guest_limit' => $request->guest_limit
        ]);
    
        return response()->json([
            'status' => 'success',
            'message' => 'Portion updated successfully',
            'data' => $portion
        ]);
    }

    public function toggleStatus($id)
    {
        $portion = Portion::findOrFail($id);
        $portion->is_active = !$portion->is_active;
        $portion->save();
    
        return response()->json([
            'status' => 'success',
            'message' => $portion->is_active ? 'Portion activated' : 'Portion deactivated',
            'is_active' => $portion->is_active
        ]);
    }

}
