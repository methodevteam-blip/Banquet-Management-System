<?php

namespace App\Http\Controllers;

use App\Models\Occasion;
use Illuminate\Http\Request;
use App\CPU\Helpers;
use Auth;

class OccasionController extends Controller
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
        $occasions = Occasion::orderBy('id')->get();
        return view('occasions.index', compact('occasions'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:100|unique:occasions,name',
        ]);

       $occasion = Occasion::create([
            'name'   => ucwords(strtolower($request->name)), // Mayun, Eid, Valima etc
            'status' => 1
        ]);

        return response()->json([
            'status'  => 'success',
            'message' => 'Occasion added successfully',
            'data'    => $occasion
        ]);
    }

   public function update(Request $request, $id)
    {
        $occasion = Occasion::findOrFail($id);
    
        // Validation
        $request->validate([
            'name' => 'required|string|max:100|unique:occasions,name,' . $occasion->id,
        ]);
    
        // Update with Title Case
        $occasion->update([
            'name' => ucwords(strtolower($request->name)),
        ]);
    
        return response()->json([
            'status'  => 'success',
            'message' => 'Occasion updated successfully',
            'data'    => $occasion
        ]);
    }


    public function toggleStatus($id)
    {
        $occasion = Occasion::findOrFail($id);
        $occasion->status = !$occasion->status;
        $occasion->save();
    
        return response()->json([
            'success' => true,
            'message' => $occasion->status ? 'Occasion activated' : 'Occasion deactivated',
            'status_value' => $occasion->status // true/false
        ]);
    }
}
