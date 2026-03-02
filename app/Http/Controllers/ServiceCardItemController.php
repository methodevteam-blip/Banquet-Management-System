<?php

namespace App\Http\Controllers;

use App\Models\ServiceCardItem;
use Illuminate\Http\Request;
use App\CPU\Helpers;
use Auth;

class ServiceCardItemController extends Controller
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
        $items = ServiceCardItem::orderBy('id', 'desc')->get();
        return view('service_card.index', compact('items'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title'        => 'required|string|max:255',
            'description'  => 'nullable|string',
            'service_category' => 'required|in:other,drink_water',
            'pricing_type' => 'required|in:per_head,flat',
            'price'        => 'required|numeric|min:0',
            'unit_label'   => 'nullable|string|max:50',
        ]);

        $data['is_active'] = $request->has('is_active') ? 1 : 0;

        ServiceCardItem::create($data);

        return redirect()->back()->with('success', 'Service item added successfully.');
    }

    public function edit($id)
    {
        $item = ServiceCardItem::findOrFail($id);
        return response()->json(['success' => true, 'data' => $item]);
    }

    public function update(Request $request, $id)
    {
        $item = ServiceCardItem::findOrFail($id);

        $data = $request->validate([
            'title'        => 'required|string|max:255',
            'description'  => 'nullable|string',
            'pricing_type' => 'required|in:per_head,flat',
            'price'        => 'required|numeric|min:0',
            'unit_label'   => 'nullable|string|max:50',
            'service_category' => 'required|in:other,drink_water',
        ]);

        $data['is_active'] = $request->has('is_active') ? 1 : 0;

        $item->update($data);

        return redirect()->back()->with('success', 'Service item updated successfully.');
    }

    public function destroy($id)
    {
        $item = ServiceCardItem::findOrFail($id);
        $item->delete();

        return redirect()->back()->with('success', 'Service item deleted successfully.');
    }
}
