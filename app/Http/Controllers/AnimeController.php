<?php

namespace App\Http\Controllers;

use App\Models\Admin;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AdminController extends Controller
{
    public function login(Request $request): JsonResponse
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $admin = Admin::where('email', $request->email)->first();

        if (! $admin || ! Hash::check($request->password, $admin->password)) {
            throw ValidationException::withMessages([
                'email' => ['The provided credentials are incorrect.'],
            ]);
        }

        // Generate token using your existing model method
        $token = $admin->generateToken();

        return response()->json([
            'success' => true,
            'token' => $token,
            'admin' => [
                'id' => $admin->_id,
                'full_name' => $admin->full_name,
                'email' => $admin->email,
                'role' => $admin->role,
            ]
        ]);
    }

    public function logout(Request $request): JsonResponse
    {
        $request->user()->api_token = null;
        $request->user()->save();

        return response()->json([
            'success' => true,
            'message' => 'Logged out successfully'
        ]);
    }
}