<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Two-Factor Authentication - LuxeMotors</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'luxury-gold': '#D4AF37',
                        'luxury-dark': '#1a1a1a',
                        'luxury-gray': '#2a2a2a'
                    }
                }
            }
        }
    </script>
    <style>
        .gradient-bg {
            background: linear-gradient(135deg, #1a1a1a 0%, #2a2a2a 50%, #1a1a1a 100%);
        }
        .glass-effect {
            backdrop-filter: blur(16px);
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
        .luxury-shadow {
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
        }
    </style>
</head>
<body class="gradient-bg min-h-screen flex items-center justify-center p-4">
    <!-- Background Pattern -->
    <div class="absolute inset-0 opacity-5">
        <div class="absolute inset-0" style="background-image: url('data:image/svg+xml,<svg width="60" height="60" viewBox="0 0 60 60" xmlns="http://www.w3.org/2000/svg"><g fill="none" fill-rule="evenodd"><g fill="%23ffffff" fill-opacity="0.1"><circle cx="30" cy="30" r="1"/></g></svg>'); background-size: 60px 60px;"></div>
    </div>

    <div class="w-full max-w-md">
        <!-- Logo Section -->
        <div class="text-center mb-8">
            <div class="inline-flex items-center justify-center w-16 h-16 bg-luxury-gold rounded-full mb-4 luxury-shadow">
                <svg class="w-8 h-8 text-luxury-dark" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M12 1L3 5v6c0 5.55 3.84 10.74 9 12 5.16-1.26 9-6.45 9-12V5l-9-4z"/>
                </svg>
            </div>
            <h1 class="text-3xl font-bold text-white mb-2">
                Security Verification
            </h1>
            <p class="text-gray-300 text-sm">Protecting your luxury experience</p>
        </div>

        <!-- Two-Factor Card -->
        <div class="glass-effect rounded-2xl p-8 luxury-shadow">
            <div x-data="{ recovery: false }">
                <!-- Instructions -->
                <div class="mb-6 text-center" x-show="! recovery">
                    <h2 class="text-xl font-semibold text-white mb-3">Enter Authentication Code</h2>
                    <p class="text-gray-300 text-sm leading-relaxed">
                        Please confirm access to your account by entering the authentication code provided by your authenticator application.
                    </p>
                </div>

                <div class="mb-6 text-center" x-cloak x-show="recovery">
                    <h2 class="text-xl font-semibold text-white mb-3">Enter Recovery Code</h2>
                    <p class="text-gray-300 text-sm leading-relaxed">
                        Please confirm access to your account by entering one of your emergency recovery codes.
                    </p>
                </div>

                <!-- Validation Errors -->
                @if ($errors->any())
                    <div class="mb-6 bg-red-500/20 border border-red-500/30 rounded-lg p-4">
                        <div class="flex items-center">
                            <svg class="w-5 h-5 text-red-400 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                            </svg>
                            <div>
                                @foreach ($errors->all() as $error)
                                    <p class="text-red-300 text-sm font-medium">{{ $error }}</p>
                                @endforeach
                            </div>
                        </div>
                    </div>
                @endif

                            <!-- Form -->
                <form method="POST" action="{{ route('two-factor.login') }}">
                    @csrf

                    <!-- Authentication Code Input -->
                    <div class="mb-6" x-show="! recovery">
                        <label for="code" class="block text-sm font-medium text-gray-300 mb-2">
                            Authentication Code
                        </label>
                        <input 
                            id="code" 
                            name="code" 
                            type="text" 
                            inputmode="numeric"
                            autofocus 
                            x-ref="code" 
                            autocomplete="one-time-code"
                            class="w-full px-4 py-3 bg-white/10 border border-white/20 rounded-lg text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-luxury-gold focus:border-transparent transition duration-300"
                            placeholder="Enter 6-digit code"
                        />
                    </div>

                    <!-- Recovery Code Input -->
                    <div class="mb-6" x-cloak x-show="recovery">
                        <label for="recovery_code" class="block text-sm font-medium text-gray-300 mb-2">
                            Recovery Code
                        </label>
                        <input 
                            id="recovery_code" 
                            name="recovery_code" 
                            type="text"
                            x-ref="recovery_code" 
                            autocomplete="one-time-code"
                            class="w-full px-4 py-3 bg-white/10 border border-white/20 rounded-lg text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-luxury-gold focus:border-transparent transition duration-300"
                            placeholder="Enter recovery code"
                        />
                    </div>

                    <!-- Toggle and Submit Section -->
                    <div class="space-y-4">
                        <!-- Toggle Button -->
                        <div class="text-center">
                            <button 
                                type="button" 
                                class="text-sm text-luxury-gold hover:text-yellow-300 underline transition duration-300"
                                x-show="! recovery"
                                x-on:click="recovery = true; $nextTick(() => { $refs.recovery_code.focus() })"
                            >
                                Use a recovery code instead
                            </button>
                            <button 
                                type="button" 
                                class="text-sm text-luxury-gold hover:text-yellow-300 underline transition duration-300"
                                x-cloak
                                x-show="recovery"
                                x-on:click="recovery = false; $nextTick(() => { $refs.code.focus() })"
                            >
                                Use an authentication code instead
                            </button>
                        </div>

                        <!-- Submit Button -->
                        <button 
                            type="submit" 
                            class="w-full bg-gradient-to-r from-luxury-gold to-yellow-500 text-luxury-dark font-semibold py-3 px-6 rounded-lg hover:from-yellow-500 hover:to-luxury-gold transform hover:scale-[1.02] transition duration-300 luxury-shadow"
                        >
                            Verify & Continue
                        </button>
                    </div>
                </form>

                
            </div>
        </div>
    </div>
</body>
</html>
