<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use App\Models\User;
use App\Models\Admin;

class AdminAuthController extends Controller
{
    /**
     * Show admin login form
     */
    public function showLoginForm()
    {
        return view('auth.admin-login');
    }

    /**
     * Handle admin login request
     */
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|string|min:6'
        ]);

        // Find user by email
        $user = User::where('email', $request->email)->first();

        // Check if user exists
        if (!$user) {
            throw ValidationException::withMessages([
                'email' => ['Invalid admin credentials.'],
            ]);
        }

        // Check password
        if (!Hash::check($request->password, $user->password)) {
            throw ValidationException::withMessages([
                'email' => ['Invalid admin credentials.'],
            ]);
        }

        // Check if user has admin role (check if Admin record exists)
        $admin = Admin::where('user_id', $user->id)->first();
        if (!$admin) {
            throw ValidationException::withMessages([
                'email' => ['Invalid admin credentials or insufficient privileges.'],
            ]);
        }

        // Login the user
        Auth::login($user, $request->boolean('remember'));

        $request->session()->regenerate();

        // Log admin login activity (optional - remove if activity package not installed)
        // activity()
        //     ->causedBy($user)
        //     ->withProperties([
        //         'ip' => $request->ip(),
        //         'user_agent' => $request->userAgent()
        //     ])
        //     ->log('Admin login');

        return redirect()->intended(route('admin.dashboard'));
    }

    /**
     * Handle admin logout
     */
    public function logout(Request $request)
    {
        $user = Auth::user();
        
        // Log admin logout activity (optional)
        // if ($user && $user->user_type === 'admin') {
        //     activity()
        //         ->causedBy($user)
        //         ->withProperties([
        //             'ip' => $request->ip(),
        //         ])
        //         ->log('Admin logout');
        // }

        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login')->with('status', 'You have been logged out successfully.');
    }
}