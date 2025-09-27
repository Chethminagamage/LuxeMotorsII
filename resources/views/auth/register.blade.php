<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Account - LuxeMotors</title>
    <script src="https://cdn.tailwindcss.com"></script>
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
            <h1 class="text-4xl font-bold text-white mb-2">
                <span class="text-luxury-gold">Luxe</span>Motors
            </h1>
            <p class="text-gray-300 text-sm">Join the luxury experience</p>
        </div>

        <!-- Registration Card -->
        <div class="glass-effect rounded-2xl p-8 luxury-shadow">
            <h2 class="text-2xl font-semibold text-white text-center mb-8">Create Account</h2>
            
            <!-- Display validation errors (Jetstream component) -->
            <x-validation-errors class="mb-6" />

            <form method="POST" action="{{ route('register') }}" class="space-y-6">
                @csrf
                
                <!-- Name Input -->
                <div class="space-y-2">
                    <label for="name" class="block text-sm font-medium text-gray-200">Full Name</label>
                    <input 
                        id="name" 
                        type="text" 
                        name="name" 
                        value="{{ old('name') }}"
                        required 
                        autofocus 
                        autocomplete="name"
                        class="w-full px-4 py-3 bg-white/10 border border-white/20 rounded-lg text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-luxury-gold focus:border-transparent transition-all duration-300"
                        placeholder="Enter your full name"
                    >
                </div>

                <!-- Email Input -->
                <div class="space-y-2">
                    <label for="email" class="block text-sm font-medium text-gray-200">Email Address</label>
                    <input 
                        id="email" 
                        type="email" 
                        name="email" 
                        value="{{ old('email') }}"
                        required 
                        autocomplete="username"
                        class="w-full px-4 py-3 bg-white/10 border border-white/20 rounded-lg text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-luxury-gold focus:border-transparent transition-all duration-300"
                        placeholder="Enter your email"
                    >
                </div>

                <!-- Password Input -->
                <div class="space-y-2">
                    <label for="password" class="block text-sm font-medium text-gray-200">Password</label>
                    <input 
                        id="password" 
                        type="password" 
                        name="password" 
                        required 
                        autocomplete="new-password"
                        class="w-full px-4 py-3 bg-white/10 border border-white/20 rounded-lg text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-luxury-gold focus:border-transparent transition-all duration-300"
                        placeholder="Create a password"
                    >
                </div>

                <!-- Confirm Password Input -->
                <div class="space-y-2">
                    <label for="password_confirmation" class="block text-sm font-medium text-gray-200">Confirm Password</label>
                    <input 
                        id="password_confirmation" 
                        type="password" 
                        name="password_confirmation" 
                        required 
                        autocomplete="new-password"
                        class="w-full px-4 py-3 bg-white/10 border border-white/20 rounded-lg text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-luxury-gold focus:border-transparent transition-all duration-300"
                        placeholder="Confirm your password"
                    >
                </div>

                <!-- Terms and Privacy Policy (if enabled in Jetstream) -->
                @if (Laravel\Jetstream\Jetstream::hasTermsAndPrivacyPolicyFeature())
                    <div class="space-y-2">
                        <label class="flex items-start text-sm text-gray-300">
                            <input 
                                type="checkbox" 
                                name="terms" 
                                id="terms" 
                                required
                                class="mt-0.5 rounded border-gray-300 text-luxury-gold shadow-sm focus:ring-luxury-gold"
                            >
                            <span class="ml-2 leading-relaxed">
                                I agree to the 
                                <a target="_blank" href="{{ route('terms.show') }}" class="text-luxury-gold hover:text-yellow-400 underline transition-colors duration-200">
                                    Terms of Service
                                </a> 
                                and 
                                <a target="_blank" href="{{ route('policy.show') }}" class="text-luxury-gold hover:text-yellow-400 underline transition-colors duration-200">
                                    Privacy Policy
                                </a>
                            </span>
                        </label>
                    </div>
                @endif

                <!-- Register Button -->
                <button 
                    type="submit" 
                    class="w-full bg-gradient-to-r from-luxury-gold to-yellow-500 text-luxury-dark font-semibold py-3 px-4 rounded-lg hover:from-yellow-500 hover:to-luxury-gold transition-all duration-300 transform hover:scale-105 shadow-lg"
                >
                    Create Account
                </button>

                <!-- Divider -->
                <div class="relative my-6">
                    <div class="absolute inset-0 flex items-center">
                        <div class="w-full border-t border-gray-600"></div>
                    </div>
                    <div class="relative flex justify-center text-sm">
                        <span class="px-2 bg-transparent text-gray-400">Already have an account?</span>
                    </div>
                </div>

                <!-- Login Link -->
                <div class="text-center">
                    <a href="{{ route('login') }}" class="text-luxury-gold hover:text-yellow-400 transition-colors duration-200 font-medium">
                        Sign in to your account
                    </a>
                </div>
            </form>
        </div>

        <!-- Additional Links -->
        <div class="text-center mt-8 space-y-4">
            <div class="flex justify-center space-x-6 text-sm">
                <a href="{{ url('/') }}" class="text-gray-400 hover:text-white transition-colors duration-200">
                    Back to Home
                </a>
                <span class="text-gray-600">|</span>
                <a href="{{ route('admin.login') }}" class="text-gray-400 hover:text-white transition-colors duration-200">
                    Admin Login
                </a>
            </div>
            
            <p class="text-xs text-gray-500">
                © {{ date('Y') }} LuxeMotors. All rights reserved.
            </p>
        </div>
    </div>
</body>
</html>
