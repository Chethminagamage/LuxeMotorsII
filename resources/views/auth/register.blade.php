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
            </form>

            <!-- Social Registration -->
            <div class="mt-8">
                <div class="relative">
                    <div class="absolute inset-0 flex items-center">
                        <div class="w-full border-t border-gray-600"></div>
                    </div>
                    <div class="relative flex justify-center text-sm">
                        <span class="bg-transparent px-4 text-gray-400">Or register with</span>
                    </div>
                </div>

                <div class="mt-6 grid grid-cols-3 gap-3">
                    <!-- Google -->
                    <a 
                        href="{{ route('auth.provider', 'google') }}"
                        class="w-full inline-flex justify-center py-3 px-4 border border-gray-600 rounded-lg bg-white/5 text-white hover:bg-white/10 transition-all duration-200"
                    >
                        <svg class="w-5 h-5" viewBox="0 0 24 24">
                            <path fill="#4285F4" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"/>
                            <path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/>
                            <path fill="#FBBC05" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z"/>
                            <path fill="#EA4335" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z"/>
                        </svg>
                        <span class="sr-only">Google</span>
                    </a>

                    <!-- GitHub -->
                    <a 
                        href="{{ route('auth.provider', 'github') }}"
                        class="w-full inline-flex justify-center py-3 px-4 border border-gray-600 rounded-lg bg-white/5 text-white hover:bg-white/10 transition-all duration-200"
                    >
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 0C4.477 0 0 4.484 0 10.017c0 4.425 2.865 8.18 6.839 9.504.5.092.682-.217.682-.483 0-.237-.008-.868-.013-1.703-2.782.605-3.369-1.343-3.369-1.343-.454-1.158-1.11-1.466-1.11-1.466-.908-.62.069-.608.069-.608 1.003.07 1.531 1.032 1.531 1.032.892 1.53 2.341 1.088 2.91.832.092-.647.35-1.088.636-1.338-2.22-.253-4.555-1.113-4.555-4.951 0-1.093.39-1.988 1.029-2.688-.103-.253-.446-1.272.098-2.65 0 0 .84-.27 2.75 1.026A9.564 9.564 0 0110 4.844c.85.004 1.705.115 2.504.337 1.909-1.296 2.747-1.027 2.747-1.027.546 1.379.203 2.398.1 2.651.64.7 1.028 1.595 1.028 2.688 0 3.848-2.339 4.695-4.566 4.942.359.31.678.921.678 1.856 0 1.338-.012 2.419-.012 2.747 0 .268.18.58.688.482A10.019 10.019 0 0020 10.017C20 4.484 15.522 0 10 0z" clip-rule="evenodd"/>
                        </svg>
                        <span class="sr-only">GitHub</span>
                    </a>

                    <!-- Facebook -->
                    <a 
                        href="{{ route('auth.provider', 'facebook') }}"
                        class="w-full inline-flex justify-center py-3 px-4 border border-gray-600 rounded-lg bg-white/5 text-white hover:bg-white/10 transition-all duration-200"
                    >
                        <svg class="w-5 h-5" fill="#1877F2" viewBox="0 0 24 24">
                            <path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/>
                        </svg>
                        <span class="sr-only">Facebook</span>
                    </a>
                </div>
            </div>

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
