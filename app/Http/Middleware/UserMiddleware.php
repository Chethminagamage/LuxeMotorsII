<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class UserMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        // Ensure the user is authenticated with customer guard and has the 'customer' user_type
        if (Auth::guard('customer')->check() && Auth::guard('customer')->user()->user_type === 'customer') {
            return $next($request);
        }

        // Redirect to the customer login page if not a customer
        return redirect()->route('login')->with('error', 'Unauthorized access.');
    }
}
