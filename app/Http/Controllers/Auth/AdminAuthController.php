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
        // If admin is already authenticated, redirect to dashboard
        if (Auth::guard('admin')->check()) {
            return redirect()->route('admin.dashboard');
        }
        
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

        // Check if account is locked
        if ($user->isLocked()) {
            $minutesRemaining = $user->lockTimeRemaining();
            throw ValidationException::withMessages([
                'email' => ["Admin account is locked for {$minutesRemaining} more minutes due to multiple failed login attempts."],
            ]);
        }

        // Check password
        if (!Hash::check($request->password, $user->password)) {
            // Handle failed login attempt
            $lockoutResult = $user->incrementFailedAttempts();
            
            if ($lockoutResult['locked']) {
                throw ValidationException::withMessages([
                    'email' => [$lockoutResult['message']],
                ]);
            } else {
                $message = 'Invalid admin credentials.';
                if ($lockoutResult['message']) {
                    $message .= ' ' . $lockoutResult['message'];
                }
                throw ValidationException::withMessages([
                    'email' => [$message],
                ]);
            }
        }

        // Check if user has admin role (check if Admin record exists)
        $admin = Admin::where('user_id', $user->id)->first();
        if (!$admin) {
            throw ValidationException::withMessages([
                'email' => ['Invalid admin credentials or insufficient privileges.'],
            ]);
        }

        // Reset failed login attempts on successful login
        $user->resetFailedAttempts();

        // Check if user has 2FA enabled
        if ($user->hasEnabledTwoFactorAuthentication()) {
            // Store user ID in session for 2FA challenge
            $request->session()->put('admin_two_factor_id', $user->id);
            $request->session()->put('admin_two_factor_remember', $request->boolean('remember'));
            
            return redirect()->route('admin.two-factor.challenge');
        }

        // Login the user using admin guard
        Auth::guard('admin')->login($user, $request->boolean('remember'));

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
        $user = Auth::guard('admin')->user();
        
        // Log admin logout activity (optional)
        // if ($user && $user->user_type === 'admin') {
        //     activity()
        //         ->causedBy($user)
        //         ->withProperties([
        //             'ip' => $request->ip(),
        //         ])
        //         ->log('Admin logout');
        // }

        Auth::guard('admin')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login')->with('status', 'You have been logged out successfully.');
    }

    /**
     * Generate API token for authenticated admin
     */
    public function generateToken(Request $request)
    {
        try {
            // Get the authenticated admin user
            $user = Auth::guard('admin')->user();
            
            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthenticated'
                ], 401);
            }

            // Check if user has admin role
            $admin = Admin::where('user_id', $user->id)->first();
            if (!$admin) {
                return response()->json([
                    'success' => false,
                    'message' => 'Insufficient privileges'
                ], 403);
            }

            // Delete existing tokens to prevent accumulation
            $user->tokens()->delete();
            
            // Create new API token
            $token = $user->createToken('admin-api-access', ['admin:*'])->plainTextToken;

            return response()->json([
                'success' => true,
                'token' => $token,
                'user' => [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email
                ]
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to generate token: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Show the admin two factor authentication challenge form.
     */
    public function showTwoFactorChallenge(Request $request)
    {
        if (!$request->session()->has('admin_two_factor_id')) {
            return redirect()->route('admin.login');
        }

        return view('auth.admin-two-factor-challenge');
    }

    /**
     * Attempt to authenticate using admin two factor authentication code.
     */
    public function twoFactorChallenge(Request $request)
    {
        $userId = $request->session()->get('admin_two_factor_id');
        
        if (!$userId) {
            return redirect()->route('admin.login');
        }

        $user = User::find($userId);
        
        if (!$user) {
            return redirect()->route('admin.login');
        }

        $request->validate([
            'code' => 'nullable|string',
            'recovery_code' => 'nullable|string',
        ]);

        if ($code = $request->code) {
            if ($user->confirmTwoFactorAuth($code)) {
                return $this->loginUserAfterTwoFactor($request, $user);
            }
        } elseif ($recoveryCode = $request->recovery_code) {
            if ($user->recoverTwoFactorAuth($recoveryCode)) {
                return $this->loginUserAfterTwoFactor($request, $user);
            }
        }

        throw ValidationException::withMessages([
            'code' => [__('The provided two factor authentication code was invalid.')],
        ]);
    }

    /**
     * Login the admin user after successful two factor authentication.
     */
    protected function loginUserAfterTwoFactor(Request $request, User $user)
    {
        $remember = $request->session()->get('admin_two_factor_remember', false);
        
        Auth::guard('admin')->login($user, $remember);
        
        $request->session()->forget(['admin_two_factor_id', 'admin_two_factor_remember']);
        $request->session()->regenerate();
        
        return redirect()->intended(route('admin.dashboard'));
    }
}