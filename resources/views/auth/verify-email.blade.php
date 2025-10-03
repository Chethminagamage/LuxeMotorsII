<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'LuxeMotors') }} - Email Verification</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-gradient-to-br from-gray-900 via-blue-900 to-black flex items-center justify-center p-4 sm:p-6">
    <div class="w-full max-w-md mx-auto">
        <!-- Logo and Title -->
        <div class="text-center mb-8">
            <h1 class="text-4xl font-bold text-white mb-2">
                <span class="text-luxury-gold">Luxe</span>Motors
            </h1>
            <p class="text-gray-300 text-sm">Email Verification Required</p>
        </div>

        <!-- Verification Card -->
        <div class="glass-effect rounded-2xl p-8 luxury-shadow">
            <div class="text-center mb-6">
                <!-- Email Icon -->
                <div class="mx-auto w-16 h-16 bg-luxury-gold bg-opacity-20 rounded-full flex items-center justify-center mb-4">
                    <svg class="w-8 h-8 text-luxury-gold" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 4.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                    </svg>
                </div>
                
                <h2 class="text-2xl font-semibold text-white mb-3">Verify Your Email</h2>
                <p class="text-gray-300 text-sm leading-relaxed">
                    We've sent a verification link to<br>
                    <span class="text-luxury-gold font-medium break-all">{{ Auth::user()->email }}</span><br>
                    Please check your email and click the verification link to complete your registration.
                </p>
            </div>

            <!-- Status Messages -->
            @if (session('status') == 'verification-link-sent')
                <div class="mb-6 bg-green-500/20 border border-green-500/50 rounded-lg p-4">
                    <p class="text-green-200 text-sm text-center">
                        <svg class="inline w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                        </svg>
                        A new verification link has been sent to your email address.
                    </p>
                </div>
            @endif

            @if (session('status') == 'registration-complete')
                <div class="mb-6 bg-blue-500/20 border border-blue-500/50 rounded-lg p-4">
                    <p class="text-blue-200 text-sm text-center">
                        <svg class="inline w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        Registration successful! We've sent you a verification email. Please check your inbox and click the verification link to activate your account.
                    </p>
                </div>
            @endif

            <!-- Actions -->
            <div class="space-y-4">
                <!-- Resend Verification Email -->
                <form method="POST" action="{{ route('verification.send') }}" class="w-full">
                    @csrf
                    <button 
                        type="submit" 
                        class="w-full bg-gradient-to-r from-luxury-gold to-yellow-500 text-black font-semibold py-3 px-6 rounded-lg hover:from-yellow-500 hover:to-luxury-gold transition-all duration-300 transform hover:scale-105 luxury-shadow"
                    >
                        Resend Verification Email
                    </button>
                </form>

                <!-- Check Email Instructions -->
                <div class="text-center text-gray-400 text-sm">
                    <p class="mb-2">Didn't receive the email?</p>
                    <ul class="text-xs space-y-1">
                        <li>• Check your spam/junk folder</li>
                        <li>• Wait a few minutes for delivery</li>
                        <li>• Ensure {{ config('mail.from.address') }} is not blocked</li>
                        @if (config('mail.default') === 'log')
                            <li class="text-yellow-400">• <strong>Development Mode:</strong> Emails are logged to storage/logs/laravel.log</li>
                        @endif
                    </ul>
                </div>

                <!-- Alternative Actions -->
                <div class="flex justify-between items-center pt-4 border-t border-gray-600">
                    <!-- Edit Email -->
                    <a 
                        href="{{ route('profile.show') }}" 
                        class="text-luxury-gold hover:text-yellow-400 transition-colors duration-200 text-sm"
                    >
                        Edit Email Address
                    </a>

                    <!-- Logout -->
                    <form method="POST" action="{{ route('logout') }}" class="inline">
                        @csrf
                        <button 
                            type="submit" 
                            class="text-gray-400 hover:text-white transition-colors duration-200 text-sm"
                        >
                            Logout
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Help Text -->
        <div class="text-center mt-6">
            <p class="text-gray-400 text-sm">
                Need help? Contact our support team at 
                <a href="mailto:support@luxemotors.com" class="text-luxury-gold hover:text-yellow-400 transition-colors duration-200">
                    support@luxemotors.com
                </a>
            </p>
        </div>
    </div>

<style>
.glass-effect {
    background: rgba(255, 255, 255, 0.05);
    backdrop-filter: blur(20px);
    border: 1px solid rgba(255, 255, 255, 0.1);
}

.luxury-shadow {
    box-shadow: 
        0 25px 50px -12px rgba(0, 0, 0, 0.25),
        0 0 30px rgba(251, 191, 36, 0.15);
}

.text-luxury-gold {
    color: #F59E0B;
}

.bg-luxury-gold {
    background-color: #F59E0B;
}

.from-luxury-gold {
    --tw-gradient-from: #F59E0B;
    --tw-gradient-stops: var(--tw-gradient-from), var(--tw-gradient-to, rgba(245, 158, 11, 0));
}

.to-luxury-gold {
    --tw-gradient-to: #F59E0B;
}
</style>
</body>
</html>
