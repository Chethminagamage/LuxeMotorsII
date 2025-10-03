<?php

namespace App\Providers;

use App\Actions\Fortify\CreateNewUser;
use App\Actions\Fortify\ResetUserPassword;
use App\Actions\Fortify\UpdateUserPassword;
use App\Actions\Fortify\UpdateUserProfileInformation;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Str;
use Laravel\Fortify\Actions\RedirectIfTwoFactorAuthenticatable;
use Laravel\Fortify\Fortify;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use App\Services\RecaptchaService;

class FortifyServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Fortify::createUsersUsing(CreateNewUser::class);
        Fortify::updateUserProfileInformationUsing(UpdateUserProfileInformation::class);
        Fortify::updateUserPasswordsUsing(UpdateUserPassword::class);
        Fortify::resetUserPasswordsUsing(ResetUserPassword::class);
        Fortify::redirectUserForTwoFactorAuthenticationUsing(RedirectIfTwoFactorAuthenticatable::class);

        RateLimiter::for('login', function (Request $request) {
            $throttleKey = Str::transliterate(Str::lower($request->input(Fortify::username())).'|'.$request->ip());

            return Limit::perMinute(5)->by($throttleKey);
        });

        RateLimiter::for('two-factor', function (Request $request) {
            return Limit::perMinute(5)->by($request->session()->get('login.id'));
        });

        // Admin login rate limiting - stricter limits for admin accounts
        RateLimiter::for('admin-login', function (Request $request) {
            $throttleKey = Str::transliterate(Str::lower($request->input('email')).'|'.$request->ip());
            return Limit::perMinute(3)->by($throttleKey)->response(function (Request $request, array $headers) {
                return response()->json([
                    'success' => false,
                    'message' => 'Too many admin login attempts. Please wait before trying again.',
                    'retry_after' => $headers['Retry-After'] ?? 60
                ], 429);
            });
        });

        // API rate limiting - different limits for different user types
        RateLimiter::for('api', function (Request $request) {
            $user = $request->user();
            
            if (!$user) {
                // Unauthenticated users: 30 requests per minute
                return Limit::perMinute(30)->by($request->ip());
            }
            
            if ($user->user_type === 'admin') {
                // Admin users: 120 requests per minute
                return Limit::perMinute(120)->by($user->id);
            }
            
            // Regular customers: 60 requests per minute
            return Limit::perMinute(60)->by($user->id);
        });

        // API authentication rate limiting
        RateLimiter::for('api-auth', function (Request $request) {
            $throttleKey = Str::transliterate(Str::lower($request->input('email')).'|'.$request->ip());
            return Limit::perMinute(10)->by($throttleKey);
        });

        // Define custom views
        Fortify::loginView('auth.login');
        Fortify::registerView('auth.register');
        Fortify::verifyEmailView('auth.verify-email');

        // Custom authentication to ensure only customers can login through customer system
        Fortify::authenticateUsing(function (Request $request) {
            // Validate reCAPTCHA for customer login
            $recaptchaService = new RecaptchaService();
            if ($recaptchaService->isEnabled()) {
                $recaptchaResponse = $request->input('g-recaptcha-response');
                
                if (empty($recaptchaResponse)) {
                    throw ValidationException::withMessages([
                        'email' => ['Please complete the reCAPTCHA verification.'],
                    ]);
                }
                
                $result = $recaptchaService->verify($recaptchaResponse, $request->ip());
                
                if (!$result['success']) {
                    throw ValidationException::withMessages([
                        'email' => [$result['message']],
                    ]);
                }
            }

            $user = Auth::guard('customer')->getProvider()->retrieveByCredentials($request->only('email', 'password'));
            
            if ($user && Hash::check($request->password, $user->password)) {
                // Only allow customers to login through the customer system
                if ($user->user_type !== 'customer') {
                    // Log unauthorized login attempt
                    \App\Models\AuthAuditLog::logEvent(
                        'login_failed',
                        $user->id,
                        $user->email,
                        ['reason' => 'non_customer_attempted_customer_login'],
                        'medium',
                        'customer'
                    );
                    
                    throw ValidationException::withMessages([
                        'email' => ['Only customers can access this login system.'],
                    ]);
                }

                // Check email verification if required
                if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && !$user->hasVerifiedEmail()) {
                    \App\Models\AuthAuditLog::logEvent(
                        'login_failed',
                        $user->id,
                        $user->email,
                        ['reason' => 'email_not_verified'],
                        'low',
                        'customer'
                    );
                    
                    throw ValidationException::withMessages([
                        'email' => ['Please verify your email address before logging in. Check your inbox for a verification link.'],
                    ]);
                }

                // Check if account is locked
                if ($user->isLocked()) {
                    $minutesRemaining = $user->lockTimeRemaining();
                    
                    \App\Models\AuthAuditLog::logEvent(
                        'login_failed',
                        $user->id,
                        $user->email,
                        ['reason' => 'account_locked', 'locked_until' => $user->locked_until->toISOString(), 'minutes_remaining' => $minutesRemaining],
                        'high',
                        'customer'
                    );
                    
                    throw ValidationException::withMessages([
                        'email' => ["Your account is locked for {$minutesRemaining} more minutes due to multiple failed login attempts."],
                    ]);
                }
                
                // Reset failed attempts on successful login
                $user->resetFailedAttempts();

                // Log successful login
                \App\Models\AuthAuditLog::logEvent(
                    'login_success',
                    $user->id,
                    $user->email,
                    ['guard' => 'customer'],
                    \App\Models\AuthAuditLog::calculateRiskLevel($user->id, 'login_success', $request->ip()),
                    'customer'
                );
                
                return $user;
            }

            // Handle failed login attempts
            if ($user) {
                $lockoutResult = $user->incrementFailedAttempts();
                
                if ($lockoutResult['locked']) {
                    \App\Models\AuthAuditLog::logEvent(
                        'account_locked',
                        $user->id,
                        $user->email,
                        ['failed_attempts' => $lockoutResult['attempts'], 'locked_for_minutes' => 15, 'locked_until' => $lockoutResult['locked_until']],
                        'high',
                        'customer'
                    );
                    
                    throw ValidationException::withMessages([
                        'email' => [$lockoutResult['message']],
                    ]);
                } else {
                    \App\Models\AuthAuditLog::logEvent(
                        'login_failed',
                        $user->id,
                        $user->email,
                        ['attempt_number' => $lockoutResult['attempts'], 'reason' => 'invalid_password', 'warning_message' => $lockoutResult['message']],
                        $lockoutResult['attempts'] >= 2 ? 'high' : 'medium',
                        'customer'
                    );
                    
                    if ($lockoutResult['message']) {
                        throw ValidationException::withMessages([
                            'email' => ['Invalid credentials. ' . $lockoutResult['message']],
                        ]);
                    }
                }
            } else {
                // Log failed attempt for non-existent user
                \App\Models\AuthAuditLog::logEvent(
                    'login_failed',
                    null,
                    $request->input('email'),
                    ['reason' => 'user_not_found'],
                    'medium',
                    'customer'
                );
            }
            
            return null;
        });
    }
}
