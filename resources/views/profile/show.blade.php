@extends('layouts.customer')

@push('head')
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600;700;800;900&display=swap');
        
        * {
            font-family: 'Montserrat', sans-serif;
        }
        
        .breadcrumb-bar {
            background: #f8f9fa;
            border-bottom: 1px solid #e9ecef;
        }
        
        .elegant-card {
            background: #ffffff;
            border: 1px solid #e5e7eb;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
            transition: all 0.3s ease;
        }
        
        .elegant-card:hover {
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
            border-color: #D4AF37;
        }
        
        .btn-primary {
            background: #1a1a1a;
            color: white;
            font-weight: 600;
            transition: all 0.3s ease;
            border: none;
            padding: 0.75rem 1.5rem;
            border-radius: 0.5rem;
            cursor: pointer;
        }
        
        .btn-primary:hover {
            background: #2a2a2a;
            transform: translateY(-1px);
        }
        
        .btn-secondary {
            background: white;
            color: #1a1a1a;
            border: 2px solid #D4AF37;
            font-weight: 600;
            transition: all 0.3s ease;
            padding: 0.75rem 1.5rem;
            border-radius: 0.5rem;
            cursor: pointer;
        }
        
        .btn-secondary:hover {
            background: #D4AF37;
            color: #1a1a1a;
            transform: translateY(-1px);
        }
        
        .fade-in {
            opacity: 0;
            transform: translateY(20px);
            transition: opacity 0.5s ease, transform 0.5s ease;
        }
        
        .fade-in.visible {
            opacity: 1;
            transform: translateY(0);
        }
        
        .form-input {
            border: 2px solid #e5e7eb;
            border-radius: 0.5rem;
            padding: 0.75rem 1rem;
            font-size: 0.875rem;
            transition: all 0.3s ease;
            width: 100%;
        }
        
        .form-input:focus {
            outline: none;
            border-color: #D4AF37;
            box-shadow: 0 0 0 3px rgba(212, 175, 55, 0.1);
        }
        
        .form-label {
            font-weight: 600;
            color: #1a1a1a;
            margin-bottom: 0.5rem;
            display: block;
        }
        
        /* Override Jetstream component styles */
        .max-w-xl {
            max-width: none;
        }
        
        /* Button overrides for Jetstream components */
        button[type="button"], 
        button[type="submit"]:not(.btn-primary):not(.btn-secondary) {
            background: #1a1a1a;
            color: white;
            font-weight: 600;
            padding: 0.5rem 1rem;
            border-radius: 0.375rem;
            border: none;
            transition: all 0.3s ease;
        }
        
        button[type="button"]:hover, 
        button[type="submit"]:not(.btn-primary):not(.btn-secondary):hover {
            background: #2a2a2a;
        }
        
        /* Input overrides */
        input[type="text"]:not(.form-input), 
        input[type="email"]:not(.form-input), 
        input[type="password"]:not(.form-input) {
            border: 2px solid #e5e7eb;
            border-radius: 0.5rem;
            padding: 0.75rem 1rem;
            font-size: 0.875rem;
            transition: all 0.3s ease;
        }
        
        input[type="text"]:focus:not(.form-input), 
        input[type="email"]:focus:not(.form-input), 
        input[type="password"]:focus:not(.form-input) {
            outline: none;
            border-color: #D4AF37;
            box-shadow: 0 0 0 3px rgba(212, 175, 55, 0.1);
        }
        
        /* Action section styling */
        .text-lg.font-medium {
            font-size: 1.25rem;
            font-weight: 600;
            color: #1a1a1a;
        }
        
        .text-sm.text-gray-600 {
            color: #6b7280;
        }
    </style>
@endpush

@section('content')
    {{-- Breadcrumb --}}
    <div class="breadcrumb-bar py-4">
        <div class="container mx-auto px-6">
            <nav class="flex items-center space-x-2 text-sm text-gray-600">
                <a href="{{ route('home') }}" class="hover:text-gray-900 transition-colors">Home</a>
                <span>/</span>
                <span class="text-gray-900 font-medium">Profile</span>
            </nav>
        </div>
    </div>

    {{-- Main Content --}}
    <section class="bg-gray-50 py-16">
        <div class="container mx-auto px-6">
            {{-- Page Header --}}
            <div class="mb-12 fade-in">
                <h1 class="text-4xl font-bold text-gray-900 mb-2">My Profile</h1>
                <p class="text-gray-600">Manage your account information and preferences</p>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                {{-- Profile Information Section --}}
                @if (Laravel\Fortify\Features::canUpdateProfileInformation())
                    <div class="lg:col-span-2 fade-in">
                        <div class="elegant-card rounded-lg p-8">
                            @livewire('profile.update-profile-information-form')
                        </div>
                    </div>
                @endif

                {{-- Sidebar --}}
                <div class="space-y-6 fade-in">
                    {{-- Account Summary --}}
                    <div class="elegant-card rounded-lg p-6">
                        <h3 class="text-lg font-bold text-gray-900 mb-4">Account Summary</h3>
                        <div class="space-y-3">
                            <div class="flex items-center justify-between">
                                <span class="text-gray-600">Account Type:</span>
                                <span class="font-medium text-gray-900">{{ ucfirst(Auth::guard('customer')->user()->user_type ?? 'Customer') }}</span>
                            </div>
                            <div class="flex items-center justify-between">
                                <span class="text-gray-600">Member Since:</span>
                                <span class="font-medium text-gray-900">{{ Auth::guard('customer')->user()->created_at->format('M Y') }}</span>
                            </div>
                            <div class="flex items-center justify-between">
                                <span class="text-gray-600">Email Verified:</span>
                                <span class="font-medium {{ Auth::guard('customer')->user()->email_verified_at ? 'text-green-600' : 'text-red-600' }}">
                                    {{ Auth::guard('customer')->user()->email_verified_at ? 'Yes' : 'No' }}
                                </span>
                            </div>
                        </div>
                    </div>

                    {{-- Quick Actions --}}
                    <div class="elegant-card rounded-lg p-6">
                        <h3 class="text-lg font-bold text-gray-900 mb-4">Quick Actions</h3>
                        <div class="space-y-3">
                            <a href="{{ route('dashboard') }}" class="btn-secondary w-full text-center block">
                                View Dashboard
                            </a>
                            <a href="{{ route('wishlist.index') }}" class="btn-secondary w-full text-center block">
                                My Wishlist
                            </a>
                            <a href="{{ route('cart.index') }}" class="btn-secondary w-full text-center block">
                                My Cart
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Password Update Section --}}
            @if (Laravel\Fortify\Features::enabled(Laravel\Fortify\Features::updatePasswords()))
                <div class="mt-8 fade-in">
                    <div class="elegant-card rounded-lg p-8">
                        <h2 class="text-2xl font-bold text-gray-900 mb-6">Update Password</h2>
                        @livewire('profile.update-password-form')
                    </div>
                </div>
            @endif

            {{-- Two-Factor Authentication Section --}}
            @if (Laravel\Fortify\Features::canManageTwoFactorAuthentication())
                <div class="mt-8 fade-in">
                    <div class="elegant-card rounded-lg p-8">
                        <h2 class="text-2xl font-bold text-gray-900 mb-6">Two-Factor Authentication</h2>
                        @livewire('profile.two-factor-authentication-form')
                    </div>
                </div>
            @endif

            {{-- Browser Sessions Section --}}
            <div class="mt-8 fade-in">
                <div class="elegant-card rounded-lg p-8">
                    <h2 class="text-2xl font-bold text-gray-900 mb-6">Browser Sessions</h2>
                    @livewire('profile.logout-other-browser-sessions-form')
                </div>
            </div>

            {{-- Account Deletion Section --}}
            @if (Laravel\Jetstream\Jetstream::hasAccountDeletionFeatures())
                <div class="mt-8 fade-in">
                    <div class="elegant-card rounded-lg p-8 border-red-200">
                        <h2 class="text-2xl font-bold text-red-600 mb-6">Delete Account</h2>
                        @livewire('profile.delete-user-form')
                    </div>
                </div>
            @endif
        </div>
    </section>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Fade in animations
        const fadeElements = document.querySelectorAll('.fade-in');
        
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('visible');
                }
            });
        }, {
            threshold: 0.1,
            rootMargin: '0px 0px -30px 0px'
        });

        fadeElements.forEach(element => {
            observer.observe(element);
        });

        // Initial animation trigger
        setTimeout(() => {
            fadeElements.forEach(el => el.classList.add('visible'));
        }, 150);
    });
</script>
@endpush
