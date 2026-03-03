<?php
// app/Http/Middleware/CoreAuth.php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Symfony\Component\HttpFoundation\Response;

class CoreAuth
{
    public function handle(Request $request, Closure $next): Response
    {
        $token = $request->bearerToken();
        
        if (!$token) {
            return response()->json([
                'success' => false,
                'message' => 'Authentication token required'
            ], 401);
        }

        try {
            // Validate token with Core System (Golang)
            $response = Http::withToken($token)
                ->get(env('CORE_SYSTEM_URL') . '/api/auth/validate');

            if ($response->failed()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Invalid or expired token'
                ], 401);
            }

            // Store user data from Core System in request
            $userData = $response->json('data');
            $request->merge(['auth_user' => $userData]);
            $request->setUserResolver(fn() => (object) $userData);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Core System authentication failed'
            ], 503);
        }

        return $next($request);
    }
}
