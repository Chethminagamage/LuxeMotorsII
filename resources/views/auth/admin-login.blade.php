<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - LuxeMotors</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'admin-blue': '#1e40af',
                        'admin-dark': '#1e293b',
                        'admin-gray': '#334155'
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-gray-100 min-h-screen flex items-center justify-center p-4">
    <div class="w-full max-w-md">
        <!-- Header -->
        <div class="text-center mb-8">
            <div class="bg-white rounded-full w-20 h-20 mx-auto mb-4 flex items-center justify-center shadow-lg">
                <svg class="w-10 h-10 text-admin-blue" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                </svg>
            </div>
            <h1 class="text-2xl font-bold text-admin-dark">Admin Portal</h1>
            <p class="text-gray-600 mt-2">LuxeMotors Management System</p>
        </div>

        <!-- Login Card -->
        <div class="bg-white rounded-lg shadow-xl p-8">
            <h2 class="text-xl font-semibold text-admin-dark text-center mb-6">Administrator Login</h2>
            
            <!-- Display validation errors -->
            @if ($errors->any())
                <div class="mb-6 bg-red-50 border border-red-200 rounded-lg p-4">
                    <div class="flex">
                        <svg class="w-5 h-5 text-red-400 mt-0.5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        <div>
                            <h3 class="text-sm font-medium text-red-800">Please correct the following errors:</h3>
                            <ul class="mt-2 text-sm text-red-700 space-y-1">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </div>
            @endif

            <!-- Display success message -->
            @session('status')
                <div class="mb-6 bg-green-50 border border-green-200 rounded-lg p-4">
                    <div class="flex">
                        <svg class="w-5 h-5 text-green-400 mt-0.5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        <p class="text-sm text-green-700">{{ $value }}</p>
                    </div>
                </div>
            @endsession

            <form method="POST" action="{{ route('admin.login') }}" class="space-y-6">
                @csrf
                
                <!-- Email Input -->
                <div>
                    <label for="email" class="block text-sm font-medium text-gray-700 mb-2">Email Address</label>
                    <input 
                        id="email" 
                        type="email" 
                        name="email" 
                        value="{{ old('email') }}"
                        required 
                        autofocus 
                        autocomplete="username"
                        class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-admin-blue focus:border-admin-blue transition-colors duration-200"
                        placeholder="admin@luxemotors.com"
                    >
                </div>

                <!-- Password Input -->
                <div>
                    <label for="password" class="block text-sm font-medium text-gray-700 mb-2">Password</label>
                    <input 
                        id="password" 
                        type="password" 
                        name="password" 
                        required 
                        autocomplete="current-password"
                        class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-admin-blue focus:border-admin-blue transition-colors duration-200"
                        placeholder="Enter your password"
                    >
                </div>

                <!-- Remember Me -->
                <div class="flex items-center">
                    <input 
                        type="checkbox" 
                        id="remember" 
                        name="remember" 
                        class="h-4 w-4 text-admin-blue focus:ring-admin-blue border-gray-300 rounded"
                    >
                    <label for="remember" class="ml-2 block text-sm text-gray-700">
                        Keep me signed in
                    </label>
                </div>

                <!-- reCAPTCHA -->
                @php
                    $recaptchaService = new \App\Services\RecaptchaService();
                @endphp
                @if($recaptchaService->isEnabled())
                    <div class="space-y-2">
                        <label class="block text-sm font-medium text-gray-700">Security Verification</label>
                        <div class="flex justify-center">
                            <div class="g-recaptcha" 
                                 data-sitekey="{{ $recaptchaService->getSiteKey() }}" 
                                 data-theme="light"
                                 data-callback="enableAdminSubmitButton"
                                 data-expired-callback="disableAdminSubmitButton">
                            </div>
                        </div>
                        @error('g-recaptcha-response')
                            <p class="text-red-600 text-sm">{{ $message }}</p>
                        @enderror
                    </div>
                @endif

                <!-- Login Button -->
                <button 
                    type="submit" 
                    id="admin-submit-button"
                    @if($recaptchaService->isEnabled()) disabled @endif
                    class="w-full bg-admin-blue text-white py-2 px-4 rounded-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-admin-blue focus:ring-offset-2 transition-colors duration-200 font-medium disabled:opacity-50 disabled:cursor-not-allowed"
                >
                    Sign In
                </button>
            </form>

            <!-- Forgot Password -->
            <div class="mt-6 text-center">
                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}" class="text-sm text-admin-blue hover:text-blue-700 transition-colors duration-200">
                        Forgot your password?
                    </a>
                @endif
            </div>
        </div>

        <!-- Footer Links -->
        <div class="text-center mt-6 space-y-3">
            <div class="flex justify-center space-x-4 text-sm text-gray-600">
                <a href="{{ route('home') }}" class="hover:text-admin-blue transition-colors duration-200">
                    ← Back to Website
                </a>
            </div>
            
            <p class="text-xs text-gray-500">
                Secure admin access • {{ date('Y') }} LuxeMotors
            </p>
        </div>
    </div>

    <!-- Security Notice -->
    <div class="fixed bottom-4 right-4 max-w-sm bg-white border-l-4 border-yellow-400 p-4 shadow-lg rounded hidden" id="securityNotice">
        <div class="flex">
            <svg class="w-5 h-5 text-yellow-400 mt-0.5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.732 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
            </svg>
            <div>
                <p class="text-sm font-medium text-gray-800">Security Notice</p>
                <p class="text-sm text-gray-600 mt-1">This is a secure admin area. All activities are logged.</p>
            </div>
        </div>
    </div>

    @if($recaptchaService->isEnabled())
        <!-- reCAPTCHA Scripts -->
        <script src="https://www.google.com/recaptcha/api.js" async defer></script>
        <script>
            function enableAdminSubmitButton() {
                document.getElementById('admin-submit-button').disabled = false;
            }

            function disableAdminSubmitButton() {
                document.getElementById('admin-submit-button').disabled = true;
            }

            // Handle reCAPTCHA loading errors
            window.addEventListener('load', function() {
                if (typeof grecaptcha === 'undefined') {
                    console.warn('reCAPTCHA failed to load for admin login');
                    // Enable form submission if reCAPTCHA fails to load
                    setTimeout(function() {
                        if (document.getElementById('admin-submit-button').disabled) {
                            document.getElementById('admin-submit-button').disabled = false;
                            // Show a warning message
                            const recaptchaContainer = document.querySelector('.g-recaptcha');
                            if (recaptchaContainer) {
                                recaptchaContainer.innerHTML = '<p class="text-yellow-600 text-sm">reCAPTCHA could not be loaded. Proceeding with reduced security.</p>';
                            }
                        }
                    }, 5000);
                }
            });
        </script>
    @endif

    <script>
        // Show security notice after 2 seconds
        setTimeout(() => {
            document.getElementById('securityNotice').classList.remove('hidden');
            
            // Hide it after 5 seconds
            setTimeout(() => {
                document.getElementById('securityNotice').classList.add('hidden');
            }, 5000);
        }, 2000);
    </script>
</body>
</html>