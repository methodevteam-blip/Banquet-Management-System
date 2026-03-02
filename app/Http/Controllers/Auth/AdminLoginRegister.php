<?php

namespace App\Http\Controllers\Auth;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Role;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\RateLimiter;

class AdminLoginRegister extends Controller
{
    /**
     * Register
     *
     * @return \Illuminate\Http\Response
     */
    public function register(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:250',
            'email' => 'required|string|email:rfc,dns|max:250|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
            'phone' => 'required'
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $input = $request->all();
        $input['password'] = Hash::make($input['password']);

        $role = Role::where('title', 'Admin')->first();

        if (!$role) {
            return back()->with('error', 'The specified role does not exist.');
        }
        $input['role_id'] = $role->id;
        $input['status'] = 'Active';

        $user = User::create($input);
        $remember = $request->has('remember');

        Auth::login($user, $remember);

        return redirect()->route('admin.dashboard')->with('success', 'Admin created successfully.');
    }
   
    /**
     * Login
     *
     * @return \Illuminate\Http\Response
     */
    public function login(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|string|email',
            'password' => 'required|string',
        ]);
    
        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }
    
        $email = $request->email;
    
        // Check if the user exists
        $user = User::where('email', $email)->first();
    
        if (!$user) {
            return back()->with('error', 'No account found with this email.');
        }
    
        // Check if the user is active
        if ($user->status !== 'Active') {
            return back()->with('error', 'Your account is inactive.');
        }
    
        // Attempt to log in the user
        if (Auth::attempt(['email' => $email, 'password' => $request->password])) {
            
            $logged_in_user = Auth::user();
            $user_name = $logged_in_user->name;
            
            return redirect()->route('admin.dashboard')->with('success', "Welcome back, {$user_name}! 🎉 We're glad to see you again.");
        } else {
            // Increment the failed attempt count
            RateLimiter::hit($this->throttleKey($request), 300); // 5 minutes
    
            return back()->with('error', 'The password you entered is incorrect. Please try again.');
        }
    }
    
    private function throttleKey(Request $request)
    {
        return 'login:' . $request->input('email');
    }

    /**
     * Logout
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function logout(Request $request)
    {
        Auth::logout();
        return redirect()->route('admin.login')->with('success', 'Admin logged out successfully.');
    } 

    public function showLoginForm()
    {
        return view('auth.admin_login');
    }

    public function showRegisterForm()
    {
        return view('auth.admin_register');
    }

}
