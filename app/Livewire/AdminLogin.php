<?php

namespace App\Livewire;

use Livewire\Component;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use App\Services\RecaptchaService;

class AdminLogin extends Component
{
    public $email;
    public $password;
    public $recaptchaResponse;

    protected $rules = [
        'email' => 'required|email',
        'password' => 'required',
        'recaptchaResponse' => 'required',
    ];

    public function login()
    {
        $this->validate();

        // Verify reCAPTCHA
        $recaptchaService = new RecaptchaService();
        if ($recaptchaService->isEnabled()) {
            $recaptchaResult = $recaptchaService->verify($this->recaptchaResponse, request()->ip());
            
            if (!$recaptchaResult['success']) {
                session()->flash('error', $recaptchaResult['message']);
                return;
            }
        }

        // Check rate limiting for admin login attempts
        $throttleKey = Str::transliterate(Str::lower($this->email).'|'.request()->ip());
        
        if (RateLimiter::tooManyAttempts('admin-login:'.$throttleKey, 3)) {
            $seconds = RateLimiter::availableIn('admin-login:'.$throttleKey);
            throw ValidationException::withMessages([
                'email' => "Too many admin login attempts. Please wait {$seconds} seconds before trying again."
            ]);
        }

        // Find user for lockout checking
        $user = \App\Models\User::where('email', $this->email)->first();
        
        if ($user && $user->isLocked()) {
            $minutesRemaining = $user->lockTimeRemaining();
            session()->flash('error', "Admin account is locked for {$minutesRemaining} more minutes due to multiple failed login attempts.");
            return;
        }

        // Attempt to authenticate with admin guard
        if (Auth::guard('admin')->attempt(['email' => $this->email, 'password' => $this->password])) {
            $authenticatedUser = Auth::guard('admin')->user();
            
            // Check if the authenticated user is actually an admin
            if ($authenticatedUser->user_type !== 'admin') {
                Auth::guard('admin')->logout();
                session()->flash('error', 'Unauthorized Login.');
                return;
            }
            
            // Reset failed attempts on successful login
            $authenticatedUser->resetFailedAttempts();
            
            session()->regenerate();
            
            // Clear rate limiting on successful login
            RateLimiter::clear('admin-login:'.$throttleKey);
            
            session()->flash('message', 'Admin login successful');
            return redirect()->route('admin.dashboard');
        } else {
            // Handle failed login
            if ($user) {
                $lockoutResult = $user->incrementFailedAttempts();
                
                if ($lockoutResult['locked']) {
                    session()->flash('error', $lockoutResult['message']);
                } else {
                    $message = 'Invalid admin credentials.';
                    if ($lockoutResult['message']) {
                        $message .= ' ' . $lockoutResult['message'];
                    }
                    session()->flash('error', $message);
                }
            } else {
                session()->flash('error', 'Invalid admin credentials.');
            }
            
            // Increment rate limiting
            RateLimiter::hit('admin-login:'.$throttleKey, 300); // 5 minutes lockout
        }
    }

    public function render()
    {
        return view('livewire.admin-login')->layout('layouts.guest');
    }
}
