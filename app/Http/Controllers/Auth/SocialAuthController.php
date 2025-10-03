<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Laravel\Socialite\Facades\Socialite;
use Illuminate\Support\Str;

class SocialAuthController extends Controller
{
    /**
     * Redirect to the OAuth provider
     */
    public function redirectToProvider($provider)
    {
        // Validate supported providers
        if (!in_array($provider, ['google', 'github', 'facebook'])) {
            return redirect()->route('login')->with('error', 'OAuth provider not supported');
        }

        try {
            return Socialite::driver($provider)->redirect();
        } catch (\Exception $e) {
            return redirect()->route('login')->with('error', 'OAuth configuration error. Please contact support.');
        }
    }

    /**
     * Handle callback from OAuth provider
     */
    public function handleProviderCallback($provider, Request $request)
    {
        // Validate supported providers
        if (!in_array($provider, ['google', 'github', 'facebook'])) {
            return redirect()->route('login')->with('error', 'OAuth provider not supported');
        }

        try {
            // Get user data from OAuth provider
            $socialUser = Socialite::driver($provider)->user();
            
            // Find existing user by email or provider ID
            $user = User::where('email', $socialUser->getEmail())
                       ->orWhere('provider_id', $socialUser->getId())
                       ->first();

            if ($user) {
                // Update provider info if user exists
                $this->updateUserProviderInfo($user, $provider, $socialUser);
                
                // Check user type - only allow customers to login via OAuth
                if ($user->user_type !== 'customer') {
                    return redirect()->route('login')->with('error', 'Admin users cannot login via social authentication.');
                }
                
                Auth::guard('customer')->login($user, true);
                
                return redirect()->route('dashboard')->with('success', "Welcome back! Logged in via {$provider}.");
            } else {
                // Create new user from social login
                $user = $this->createUserFromSocial($provider, $socialUser);
                
                Auth::guard('customer')->login($user, true);
                
                return redirect()->route('dashboard')->with('success', "Account created successfully! Welcome to LuxeMotors.");
            }
            
        } catch (\Laravel\Socialite\Two\InvalidStateException $e) {
            return redirect()->route('login')->with('error', 'Authentication session expired. Please try again.');
        } catch (\Exception $e) {
            \Log::error('Social auth error', [
                'provider' => $provider,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            
            return redirect()->route('login')->with('error', 'Authentication failed. Please try again.');
        }
    }

    /**
     * Create new user from social authentication
     */
    private function createUserFromSocial($provider, $socialUser)
    {
        // Generate a unique username if not provided
        $username = $socialUser->getNickname() ?: Str::slug($socialUser->getName()) . '-' . rand(1000, 9999);
        
        // Ensure unique username
        while (User::where('username', $username)->exists()) {
            $username = Str::slug($socialUser->getName()) . '-' . rand(1000, 9999);
        }

        $user = User::create([
            'name' => $socialUser->getName() ?: 'Social User',
            'email' => $socialUser->getEmail(),
            'username' => $username,
            'email_verified_at' => now(), // Trust social provider verification
            'password' => Hash::make(Str::random(32)), // Random password for social users
            'user_type' => 'customer',
            'provider' => $provider,
            'provider_id' => $socialUser->getId(),
            'provider_token' => $socialUser->token,
            'provider_refresh_token' => $socialUser->refreshToken ?? null,
            'avatar' => $socialUser->getAvatar(),
        ]);

        // Log successful registration
        \Log::info('New user registered via social auth', [
            'user_id' => $user->id,
            'provider' => $provider,
            'email' => $user->email,
            'ip' => request()->ip()
        ]);

        return $user;
    }

    /**
     * Update existing user's provider information
     */
    private function updateUserProviderInfo($user, $provider, $socialUser)
    {
        // Update provider information
        $updateData = [
            'provider' => $provider,
            'provider_id' => $socialUser->getId(),
            'provider_token' => $socialUser->token,
            'provider_refresh_token' => $socialUser->refreshToken ?? null,
        ];

        // Update avatar if not set or if it's a social avatar
        if (!$user->avatar || Str::contains($user->avatar, ['graph.facebook', 'googleusercontent', 'githubusercontent'])) {
            $updateData['avatar'] = $socialUser->getAvatar();
        }

        $user->update($updateData);

        // Log successful login
        \Log::info('User logged in via social auth', [
            'user_id' => $user->id,
            'provider' => $provider,
            'email' => $user->email,
            'ip' => request()->ip()
        ]);
    }

    /**
     * Disconnect social provider
     */
    public function disconnectProvider($provider, Request $request)
    {
        $user = Auth::guard('customer')->user();
        
        if (!$user) {
            return redirect()->route('login');
        }

        // Ensure user has a password set before disconnecting social login
        if (!$user->password || $user->provider === $provider) {
            return back()->with('error', 'You must set a password before disconnecting social login.');
        }

        $user->update([
            'provider' => null,
            'provider_id' => null,
            'provider_token' => null,
            'provider_refresh_token' => null,
        ]);

        return back()->with('success', ucfirst($provider) . ' account disconnected successfully.');
    }
}