<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Admin Two-Factor Authentication - LuxeMotors</title>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <style>
        * {
            font-family: 'Inter', sans-serif;
        }
    </style>
</head>
<body class="bg-gray-100 min-h-screen">
    <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0">
        <div>
            <a href="/">
                <img src="{{ asset('storage/logo.png') }}" alt="LuxeMotors Logo" class="h-12 w-auto object-contain" onerror="this.style.display='none'; this.nextElementSibling.style.display='block'">
                <div class="flex items-center space-x-2" style="display: none;">
                    <svg class="w-8 h-8 text-admin-blue" fill="currentColor" viewBox="0 0 24 24">
                        <circle cx="12" cy="12" r="10"/>
                    </svg>
                    <span class="text-xl font-semibold text-admin-blue">LuxeMotors Admin</span>
                </div>
            </a>
        </div>

        <!-- Two-Factor Card -->
        <div class="w-full sm:max-w-md mt-6 px-6 py-8 bg-white shadow-lg rounded-lg">
            <div class="text-center mb-6">
                <h2 class="text-2xl font-semibold text-gray-900 mb-2">Two-Factor Authentication</h2>
                <p class="text-gray-600 text-sm">Please enter the authentication code from your authenticator app to continue.</p>
            </div>

            <!-- Authentication Code Form -->
            <div x-data="{ recovery: false }" class="space-y-6">
                <form method="POST" action="{{ route('admin.two-factor.login') }}" x-show="!recovery">
                    @csrf

                    <div>
                        <label for="code" class="block text-sm font-medium text-gray-700 mb-2">Authentication Code</label>
                        <input id="code" 
                               name="code" 
                               type="text" 
                               inputmode="numeric"
                               class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none"
                               placeholder="Enter 6-digit code"
                               autocomplete="one-time-code"
                               autofocus 
                               x-ref="code">
                    </div>

                    @error('code')
                        <div class="text-red-500 text-sm mt-2">{{ $message }}</div>
                    @enderror

                    <div class="flex items-center justify-between mt-6">
                        <button type="button" 
                                @click="recovery = true; $nextTick(() => { $refs.recovery_code.focus() })" 
                                class="text-sm text-gray-600 hover:text-blue-600">
                            Use a recovery code
                        </button>

                        <button type="submit" 
                                class="bg-blue-600 text-white font-medium py-2 px-6 rounded-md hover:bg-blue-700 focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
                            Verify
                        </button>
                    </div>
                </form>

                <!-- Recovery Code Form -->
                <form method="POST" action="{{ route('admin.two-factor.login') }}" x-show="recovery">
                    @csrf

                    <div>
                        <label for="recovery_code" class="block text-sm font-medium text-gray-700 mb-2">Recovery Code</label>
                        <input id="recovery_code" 
                               name="recovery_code" 
                               type="text"
                               class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none"
                               placeholder="Enter recovery code"
                               autocomplete="one-time-code"
                               x-ref="recovery_code">
                    </div>

                    @error('recovery_code')
                        <div class="text-red-500 text-sm mt-2">{{ $message }}</div>
                    @enderror

                    <div class="flex items-center justify-between mt-6">
                        <button type="button" 
                                @click="recovery = false; $nextTick(() => { $refs.code.focus() })" 
                                class="text-sm text-gray-600 hover:text-blue-600">
                            Use authentication code
                        </button>

                        <button type="submit" 
                                class="bg-blue-600 text-white font-medium py-2 px-6 rounded-md hover:bg-blue-700 focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
                            Recover
                        </button>
                    </div>
                </form>
            </div>

            <div class="text-center mt-6">
                <a href="{{ route('admin.login') }}" class="text-sm text-gray-600 hover:text-blue-600">
                    ← Back to login
                </a>
            </div>
        </div>

        <div class="mt-8 text-center">
            <p class="text-gray-500 text-sm">
                © {{ date('Y') }} LuxeMotors. All rights reserved.
            </p>
        </div>
    </div>

    <script src="//unpkg.com/alpinejs" defer></script>
</body>
</html>