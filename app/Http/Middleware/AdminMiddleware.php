<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        // For API requests, check Sanctum authentication
        if ($request->is('api/*') || $request->expectsJson()) {
            // Check if user is authenticated via Sanctum
            if (Auth::guard('sanctum')->check()) {
                $user = Auth::guard('sanctum')->user();
                if ($user && $user->user_type === 'admin') {
                    return $next($request);
                }
            }
            
            return response()->json([
                'success' => false,
                'message' => 'Admin access required',
                'debug' => [
                    'auth_check' => Auth::check(),
                    'sanctum_check' => Auth::guard('sanctum')->check(),
                    'user' => Auth::user() ? ['id' => Auth::user()->id, 'type' => Auth::user()->user_type] : null
                ]
            ], 403);
        }
        
        // For web requests, check admin guard
        if (Auth::guard('admin')->check()) {
            $user = Auth::guard('admin')->user();
            if ($user && $user->user_type === 'admin') {
                return $next($request);
            } else {
                // User is authenticated but not an admin
                Auth::guard('admin')->logout();
                return redirect()->route('admin.login')->with('error', 'Admin access required.');
            }
        }

        // Not authenticated - redirect to admin login
        return redirect()->route('admin.login')->with('error', 'Please login to access admin area.');
    }
}
