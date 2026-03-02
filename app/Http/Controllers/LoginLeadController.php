<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\LoginLead;
use Validator;

class LoginLeadController extends Controller
{
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|min:3|max:255',
            'phone' => 'required|string|min:7|max:20',
            'banquet_details' => 'required|string|min:5'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'errors' => $validator->errors()
            ], 422);
        }

        LoginLead::create([
            'name' => $request->name,
            'phone' => $request->phone,
            'banquet_details' => $request->banquet_details,
            'ip_address' => $request->ip()
        ]);

        session(['login_lead_done' => true]);

        return response()->json([
            'status' => 'success',
            'message' => 'Thank you! Please login to continue.'
        ]);
    }
}
