<?php

namespace App\Http\Controllers;

use App\Models\Admin;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    // Login - No auth required
    public function login(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        $admin = Admin::where('email', $validated['email'])->first();

        if (!$admin || !Hash::check($validated['password'], $admin->password)) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid credentials'
            ], 401);
        }

        if ($admin->status !== 'active') {
            return response()->json([
                'success' => false,
                'message' => 'Account is inactive'
            ], 403);
        }

        // Generate new token
        $token = $admin->generateToken();

        return response()->json([
            'success' => true,
            'token' => $token,
            'user' => [
                'id' => $admin->_id,
                'name' => $admin->full_name,
                'email' => $admin->email,
                'role' => $admin->role,
            ]
        ]);
    }

    // Logout - Fixed for custom tokens
    public function logout(Request $request): JsonResponse
    {
        // Clear the token
        $request->user()->api_token = null;
        $request->user()->save();

        return response()->json([
            'success' => true,
            'message' => 'Logged out successfully'
        ]);
    }

    // Get all admins
    public function index(): JsonResponse
    {
        $admins = Admin::all();

        return response()->json([
            'success' => true,
            'data' => $admins
        ]);
    }

    // Create new admin
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'full_name' => 'required|string|max:255',
            'email' => 'required|email|unique:admins,email',
            'password' => 'required|string|min:6',
            'role' => 'required|in:admin,super_admin',
            'status' => 'required|in:active,inactive',
        ]);

        $validated['password'] = Hash::make($validated['password']);

        $admin = Admin::create($validated);

        return response()->json([
            'success' => true,
            'data' => $admin
        ], 201);
    }

    // Update admin
    public function update(Request $request, string $id): JsonResponse
    {
        $admin = Admin::findOrFail($id);

        $validated = $request->validate([
            'full_name' => 'sometimes|string|max:255',
            'email' => 'sometimes|email|unique:admins,email,' . $id . ',_id',
            'password' => 'sometimes|string|min:6',
            'role' => 'sometimes|in:admin,super_admin',
            'status' => 'sometimes|in:active,inactive',
        ]);

        if (isset($validated['password'])) {
            $validated['password'] = Hash::make($validated['password']);
        }

        $admin->update($validated);

        return response()->json([
            'success' => true,
            'data' => $admin
        ]);
    }

    // Delete admin
    public function destroy(string $id): JsonResponse
    {
        $admin = Admin::findOrFail($id);
        $admin->delete();

        return response()->json([
            'success' => true,
            'message' => 'Admin deleted successfully'
        ]);
    }
}