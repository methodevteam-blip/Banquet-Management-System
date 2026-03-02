<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Role;
use Auth;

class RoleController extends Controller
{
    public function __construct()
{
    $this->middleware(['auth']);

    $this->middleware(function ($request, $next) {

        if (auth()->user()->role->title != 'Admin') {
            return redirect()->back()
                ->with('error', 'You do not have permission to perform this action. If you would like to proceed, please contact the administrator for access.');
        }

        return $next($request);
    });
}
    public function index()
    {
        $roles = Role::orderBy('id', 'desc')->get();
        return view('roles.index', compact('roles'));
    }

    public function create()
    {
        return view('roles.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:50|unique:roles,title'
        ]);

        Role::create([
            'title' => $request->title,
            'is_active' => 1,
            'created_datetime' => now()
        ]);

        return redirect()
            ->route('admin.roles.index')
            ->with('success', 'Role created successfully');
    }

    public function edit($id)
    {
        $role = Role::findOrFail($id);
        return view('roles.edit', compact('role'));
    }

    public function update(Request $request, $id)
    {
        $role = Role::findOrFail($id);
    
        // 🚫 Prevent updating Admin role
        if ($role->title === 'Admin') {
            return redirect()
                ->back()
                ->with('error', 'Admin role cannot be modified.');
        }
    
        $request->validate([
            'title' => 'required|string|max:50|unique:roles,title,' . $role->id
        ]);
    
        $role->update([
            'title' => $request->title
        ]);
    
        return redirect()
            ->route('admin.roles.index')
            ->with('success', 'Role updated successfully');
    }

    public function destroy($id)
    {
        Role::findOrFail($id)->delete();

        return redirect()
            ->route('admin.roles.index')
            ->with('success', 'Role deleted successfully');
    }
}
