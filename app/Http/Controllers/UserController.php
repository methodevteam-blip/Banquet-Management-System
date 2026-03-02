<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Auth;

class UserController extends Controller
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

    // List users
    public function index()
    {
        $query = User::with('role')->latest();
    
        // If logged in user is NOT super admin
        if (!auth()->user()->is_super_admin) {
            $query->where('is_super_admin', 0);
        }
    
        $users = $query->get();
    
        return view('users.index', compact('users'));
    }

    // Create form
    public function create()
    {
        $roles = Role::where('is_active', 1)->get();

        $modules = [
            'dashboard'            => 'Dashboard',
            'event_estimates'      => 'Event Estimates',
            'event_bookings'       => 'Event Bookings',
            'event_calendar'       => 'Event Calendar',
            'reports'              => 'Reports',
            'banquet_setup'        => 'Banquet Setup',
            'online_reservations'  => 'Online Reservations',
            'expenses'             => 'Expenses',
            'procurement'          => 'Procurement',
            'accounting'           => 'Accounting',
            'role_management'      => 'Role Management',
        ];

        return view('users.create', compact('roles', 'modules'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'        => 'required|string|max:255',
            'email'       => 'required|email|unique:users,email',
            'phone'       => 'nullable|string|max:20',
            'password'    => 'required|min:6',
            'role_id'     => 'required|exists:roles,id',
            'permissions' => 'nullable|array',
        ]);
    
        DB::beginTransaction();
    
        try {
            // Create user
            $user = User::create([
                'name'     => $request->name,
                'email'    => $request->email,
                'phone'    => $request->phone,
                'password' => Hash::make($request->password),
                'role_id'  => $request->role_id,
                'status'   => 'Active',
            ]);
    
            // Insert USER permissions
            if ($request->has('permissions')) {
                foreach ($request->permissions as $module) {
                    DB::table('user_permissions')->insert([
                        'user_id'    => $user->id,
                        'module'     => $module,
                        'can_view'   => 1,
                        'created_at'=> now(),
                        'updated_at'=> now(),
                    ]);
                }
            }
    
            DB::commit();
    
            return redirect()
                ->route('admin.users.index')
                ->with('success', 'User created successfully');
    
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()->with('error', $e->getMessage());
        }
    }

    public function edit($id)
    {
        $user = User::findOrFail($id);
    
        // If target user is super admin
        if ($user->is_super_admin && !auth()->user()->is_super_admin) {
            return redirect()->back()
                    ->with('error', 'Unauthorized Access');
        }
        
        $roles = Role::where('is_active', 1)->get();
    
        $modules = [
            'dashboard'           => 'Dashboard',
            'event_estimates'     => 'Event Estimates',
            'event_bookings'      => 'Event Bookings',
            'event_calendar'      => 'Event Calendar',
            'reports'             => 'Reports',
            'banquet_setup'       => 'Banquet Setup',
            'online_reservations' => 'Online Reservations',
            'expenses'            => 'Expenses',
            'procurement'         => 'Procurement',
            'accounting'          => 'Accounting',
            'role_management'     => 'Role Management',
        ];
    
        // USER specific permissions
        $userPermissions = DB::table('user_permissions')
            ->where('user_id', $user->id)
            ->pluck('module')
            ->toArray();
    
        return view('users.edit', compact(
            'user',
            'roles',
            'modules',
            'userPermissions'
        ));
    }

    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);
    
        $request->validate([
            'name'        => 'required|string|max:255',
            'email'       => 'required|email|unique:users,email,' . $id,
            'phone'       => 'nullable|string|max:20',
            'role_id'     => 'required|exists:roles,id',
            'status'      => 'required|in:Active,Inactive',
            'permissions' => 'nullable|array',
        ]);
    
        DB::beginTransaction();
    
        try {
    
            $data = [
                'name'  => $request->name,
                'email' => $request->email,
                'phone' => $request->phone,
            ];
    
            // Password optional
            if ($request->filled('password')) {
                $data['password'] = Hash::make($request->password);
            }
            
            if (auth()->id() == $user->id && !$user->is_super_admin && $request->role_id != $user->role_id) {
                return back()->with('error', 'You cannot change your own role.');
            }
    
            // Super Admin always Active
            if ($user->is_super_admin) {
                $data['status'] = 'Active';
            } else {
                $data['status']  = $request->status;
                $data['role_id'] = $request->role_id;
            }
    
            $user->update($data);
            
            // Only NON super admin permissions editable
            if (!$user->is_super_admin) {
    
                DB::table('user_permissions')
                    ->where('user_id', $user->id)
                    ->delete();
    
                if ($request->has('permissions')) {
                    foreach ($request->permissions as $module) {
                        DB::table('user_permissions')->insert([
                            'user_id'    => $user->id,
                            'module'     => $module,
                            'can_view'   => 1,
                            'created_at' => now(),
                            'updated_at' => now(),
                        ]);
                    }
                }
            }
    
            DB::commit();
    
            return redirect()
                ->route('admin.users.index')
                ->with('success', 'User updated successfully');
    
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', $e->getMessage());
        }
    }
}
