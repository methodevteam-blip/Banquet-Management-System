<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use App\CPU\Helpers;
use Auth;

class ProductController extends Controller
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

    /*
    |--------------------------------------------------------------------------
    | Index
    |--------------------------------------------------------------------------
    */

    public function index()
    {
        $products = Product::orderBy('id')->get();
        return view('products.index', compact('products'));
    }

    /*
    |--------------------------------------------------------------------------
    | Store
    |--------------------------------------------------------------------------
    */

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:products,name',
            // 'current_stock' => 'required|numeric|min:0',
            // 'cost_price' => 'required|numeric|min:0'
        ]);

        $product = Product::create([
            'name' => $request->name,
            // 'current_stock' => $request->current_stock,
            // 'cost_price' => $request->cost_price,
            'is_active' => 1
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Product added successfully',
            'data' => $product
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | Update
    |--------------------------------------------------------------------------
    */

    public function update(Request $request, $id)
    {
        $product = Product::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255|unique:products,name,' . $product->id,
            // 'current_stock' => 'required|numeric|min:0',
            // 'cost_price' => 'required|numeric|min:0'
        ]);

        $product->update([
            'name' => $request->name,
            // 'current_stock' => $request->current_stock,
            // 'cost_price' => $request->cost_price
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Product updated successfully',
            'data' => $product
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | Toggle Status
    |--------------------------------------------------------------------------
    */

    public function toggleStatus($id)
    {
        $product = Product::findOrFail($id);
        $product->is_active = !$product->is_active;
        $product->save();

        return response()->json([
            'status' => 'success',
            'message' => $product->is_active ? 'Product activated' : 'Product deactivated',
            'is_active' => $product->is_active
        ]);
    }
}