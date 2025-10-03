<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}"                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
    <title>Checkout | LuxeMotors</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600;700;800;900&display=swap');
        
        * {
            font-family: 'Montserrat', sans-serif;
        }
        
        .luxury-gradient {
            background: linear-gradient(135deg, #1a1a1a 0%, #2a2a2a 100%);
        }
        
        .gold-text {
            color: #D4AF37;
        }
        
        .luxury-input {
            @apply w-full px-4 py-3.5 bg-white border border-gray-200 rounded-lg focus:outline-none transition-all duration-200 text-gray-900 placeholder-gray-500;
            font-size: 15px;
            font-weight: 400;
        }
        
        .luxury-input:focus {
            border-color: #D4AF37;
            box-shadow: 0 0 0 1px #D4AF37;
        }
        
        .luxury-input:hover:not(:focus) {
            border-color: #D4AF37;
        }
        
        .luxury-select {
            @apply w-full px-4 py-3.5 bg-white border border-gray-200 rounded-lg focus:outline-none transition-all duration-200 text-gray-900;
            font-size: 15px;
            font-weight: 400;
            background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 20 20'%3e%3cpath stroke='%236b7280' stroke-linecap='round' stroke-linejoin='round' stroke-width='1.5' d='m6 8 4 4 4-4'/%3e%3c/svg%3e");
            background-position: right 0.75rem center;
            background-repeat: no-repeat;
            background-size: 1.25em 1.25em;
            padding-right: 2.5rem;
        }
        
        .luxury-select:focus {
            border-color: #D4AF37;
            box-shadow: 0 0 0 1px #D4AF37;
        }
        
        .luxury-select:hover:not(:focus) {
            border-color: #D4AF37;
        }
        
        .luxury-textarea {
            @apply w-full px-4 py-3.5 bg-white border border-gray-200 rounded-lg focus:outline-none transition-all duration-200 text-gray-900 placeholder-gray-500 resize-none;
            font-size: 15px;
            font-weight: 400;
            min-height: 100px;
            line-height: 1.5;
        }
        
        .luxury-textarea:focus {
            border-color: #D4AF37;
            box-shadow: 0 0 0 1px #D4AF37;
        }
        
        .luxury-textarea:hover:not(:focus) {
            border-color: #D4AF37;
        }
        
        .form-label {
            @apply block text-sm font-medium text-gray-700 mb-2;
            font-size: 14px;
        }
        
        .luxury-button {
            @apply bg-gradient-to-r from-yellow-600 to-yellow-500 text-black font-semibold py-4 px-8 rounded-xl hover:from-yellow-500 hover:to-yellow-400 transition-all duration-300 transform hover:scale-105 shadow-lg;
            font-size: 16px;
        }
        
        .luxury-card {
            @apply bg-white rounded-lg border border-gray-100 p-6;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
        }
        
        .checkout-step {
            @apply flex items-center space-x-3 text-gray-600;
        }
        
        .checkout-step.active {
            @apply text-yellow-600 font-semibold;
        }
    </style>
</head>
<body class="bg-gray-50/30">

<!-- Include Customer Navigation -->
@include('layouts.partials.customer-navigation')
<!-- Page Header -->
<div class="bg-white shadow-sm pt-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
        <div class="text-center">
            <h1 class="text-4xl font-bold text-gray-900 mb-4">Secure Checkout</h1>
            <p class="text-lg text-gray-600 mb-6">Complete your luxury vehicle purchase</p>
            
            <!-- Progress Steps -->
            <div class="flex justify-center items-center space-x-8 mb-6">
                <div class="checkout-step">
                    <div class="w-8 h-8 rounded-full bg-gray-200 flex items-center justify-center">
                        <span class="text-sm font-bold">1</span>
                    </div>
                    <span>Cart</span>
                </div>
                <div class="w-16 h-0.5 bg-gray-300"></div>
                <div class="checkout-step active">
                    <div class="w-8 h-8 rounded-full bg-yellow-500 text-black flex items-center justify-center">
                        <span class="text-sm font-bold">2</span>
                    </div>
                    <span>Checkout</span>
                </div>
                <div class="w-16 h-0.5 bg-gray-300"></div>
                <div class="checkout-step">
                    <div class="w-8 h-8 rounded-full bg-gray-200 flex items-center justify-center">
                        <span class="text-sm font-bold">3</span>
                    </div>
                    <span>Confirmation</span>
                </div>
            </div>
            
            <!-- Breadcrumb -->
            <nav class="flex justify-center items-center space-x-2 text-sm">
                <a href="{{ route('home') }}" class="text-gray-500 hover:text-yellow-600 transition-colors">Home</a>
                <span class="text-gray-300">•</span>
                <a href="{{ route('cart.index') }}" class="text-gray-500 hover:text-yellow-600 transition-colors">Cart</a>
                <span class="text-gray-300">•</span>
                <span class="text-gray-900 font-semibold">Checkout</span>
            </nav>
        </div>
    </div>
</div>

<!-- Main Content -->
<div class="bg-gradient-to-br from-gray-50 to-gray-100 py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        @if(session('success'))
            <div class="mb-8 bg-green-50 border-l-4 border-green-400 p-4 rounded-r-lg">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <svg class="h-5 w-5 text-green-400" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                        </svg>
                    </div>
                    <div class="ml-3">
                        <p class="text-green-800 font-medium">{{ session('success') }}</p>
                    </div>
                </div>
            </div>
        @endif

        @if(session('error'))
            <div class="mb-8 bg-red-50 border-l-4 border-red-400 p-4 rounded-r-lg">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <svg class="h-5 w-5 text-red-400" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                        </svg>
                    </div>
                    <div class="ml-3">
                        <p class="text-red-800 font-medium">{{ session('error') }}</p>
                    </div>
                </div>
            </div>
        @endif

        <form method="POST" action="{{ route('checkout.store') }}" class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            @csrf
            
            <!-- Checkout Form -->
            <div class="lg:col-span-2 space-y-6">
                <!-- Contact Information -->
                <div class="luxury-card">
                    <div class="flex items-center mb-6">
                        <div class="w-8 h-8 bg-yellow-500 rounded-lg flex items-center justify-center mr-3">
                            <svg class="w-4 h-4 text-black" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z"/>
                                <path d="M18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z"/>
                            </svg>
                        </div>
                        <h2 class="text-xl font-semibold text-gray-900">Contact Information</h2>
                    </div>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="email" class="form-label">Email Address *</label>
                            <input type="email" 
                                   id="email" 
                                   name="email" 
                                   value="{{ old('email', Auth::user()->email ?? '') }}" 
                                   required
                                   placeholder="Enter your email address"
                                   class="luxury-input @error('email') border-red-500 @enderror">
                            @error('email')
                                <p class="mt-2 text-sm text-red-600 flex items-center">
                                    <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                                    </svg>
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>
                        
                        <div>
                            <label for="phone" class="form-label">Phone Number</label>
                            <input type="tel" 
                                   id="phone" 
                                   name="phone" 
                                   value="{{ old('phone') }}"
                                   placeholder="Enter your phone number"
                                   class="luxury-input @error('phone') border-red-500 @enderror">
                            @error('phone')
                                <p class="mt-2 text-sm text-red-600 flex items-center">
                                    <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                                    </svg>
                                        {{ $message }}
                                </p>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Shipping Address -->
                <div class="luxury-card">
                    <div class="flex items-center mb-6">
                        <div class="w-8 h-8 bg-yellow-500 rounded-lg flex items-center justify-center mr-3">
                            <svg class="w-4 h-4 text-black" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd"/>
                            </svg>
                        </div>
                        <h2 class="text-xl font-semibold text-gray-900">Shipping Address</h2>
                    </div>
                    
                    <div class="space-y-4">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label for="first_name" class="form-label">First Name *</label>
                                <input type="text" 
                                       id="first_name" 
                                       name="first_name" 
                                       value="{{ old('first_name', Auth::user()->name ? explode(' ', Auth::user()->name)[0] : '') }}" 
                                       required
                                       placeholder="Enter your first name"
                                       class="luxury-input @error('first_name') border-red-500 @enderror">
                                @error('first_name')
                                    <p class="mt-2 text-sm text-red-600 flex items-center">
                                        <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                                        </svg>
                                        {{ $message }}
                                    </p>
                                @enderror
                            </div>
                            
                            <div>
                                <label for="last_name" class="form-label">Last Name *</label>
                                <input type="text" 
                                       id="last_name" 
                                       name="last_name" 
                                       value="{{ old('last_name', Auth::user()->name && count(explode(' ', Auth::user()->name)) > 1 ? explode(' ', Auth::user()->name)[1] : '') }}" 
                                       required
                                       placeholder="Enter your last name"
                                       class="luxury-input @error('last_name') border-red-500 @enderror">
                                @error('last_name')
                                    <p class="mt-2 text-sm text-red-600 flex items-center">
                                        <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                                        </svg>
                                        {{ $message }}
                                    </p>
                                @enderror
                            </div>
                        </div>
                        
                        <div>
                            <label for="company" class="form-label">Company (Optional)</label>
                            <input type="text" 
                                   id="company" 
                                   name="company" 
                                   value="{{ old('company') }}"
                                   placeholder="Enter your company name (optional)"
                                   class="luxury-input @error('company') border-red-500 @enderror">
                            @error('company')
                                <p class="mt-2 text-sm text-red-600 flex items-center">
                                    <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                                    </svg>
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>
                        
                        <div>
                            <label for="address_line_1" class="form-label">Address Line 1 *</label>
                            <input type="text" 
                                   id="address_line_1" 
                                   name="address_line_1" 
                                   value="{{ old('address_line_1') }}" 
                                   required
                                   placeholder="Enter your street address"
                                   class="luxury-input @error('address_line_1') border-red-500 @enderror">
                            @error('address_line_1')
                                <p class="mt-2 text-sm text-red-600 flex items-center">
                                    <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                                    </svg>
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>
                        
                        <div>
                            <label for="address_line_2" class="form-label">Address Line 2 (Optional)</label>
                            <input type="text" 
                                   id="address_line_2" 
                                   name="address_line_2" 
                                   value="{{ old('address_line_2') }}"
                                   placeholder="Apartment, suite, unit, etc. (optional)"
                                   class="luxury-input @error('address_line_2') border-red-500 @enderror">
                            @error('address_line_2')
                                <p class="mt-2 text-sm text-red-600 flex items-center">
                                    <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                                    </svg>
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>
                        
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                            <div>
                                <label for="city" class="form-label">City *</label>
                                <input type="text" 
                                       id="city" 
                                       name="city" 
                                       value="{{ old('city') }}" 
                                       required
                                       placeholder="Enter your city"
                                       class="luxury-input @error('city') border-red-500 @enderror">
                                @error('city')
                                    <p class="mt-2 text-sm text-red-600 flex items-center">
                                        <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                                        </svg>
                                        {{ $message }}
                                    </p>
                                @enderror
                            </div>
                            
                            <div>
                                <label for="state" class="form-label">State/Province *</label>
                                <input type="text" 
                                       id="state" 
                                       name="state" 
                                       value="{{ old('state') }}" 
                                       required
                                       placeholder="Enter your state/province"
                                       class="luxury-input @error('state') border-red-500 @enderror">
                                @error('state')
                                    <p class="mt-2 text-sm text-red-600 flex items-center">
                                        <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                                        </svg>
                                        {{ $message }}
                                    </p>
                                @enderror
                            </div>
                            
                            <div>
                                <label for="postal_code" class="form-label">Postal Code *</label>
                                <input type="text" 
                                       id="postal_code" 
                                       name="postal_code" 
                                       value="{{ old('postal_code') }}" 
                                       required
                                       placeholder="Enter your postal code"
                                       class="luxury-input @error('postal_code') border-red-500 @enderror">
                                @error('postal_code')
                                    <p class="mt-2 text-sm text-red-600 flex items-center">
                                        <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                                        </svg>
                                        {{ $message }}
                                    </p>
                                @enderror
                            </div>
                        </div>
                        
                        <div>
                            <label for="country" class="form-label">Country *</label>
                            <select id="country" 
                                    name="country" 
                                    required
                                    class="luxury-select @error('country') border-red-500 @enderror">
                                <option value="">Select Country</option>
                                <option value="US" {{ old('country') == 'US' ? 'selected' : '' }}>United States</option>
                                <option value="CA" {{ old('country') == 'CA' ? 'selected' : '' }}>Canada</option>
                                <option value="GB" {{ old('country') == 'GB' ? 'selected' : '' }}>United Kingdom</option>
                                <option value="AU" {{ old('country') == 'AU' ? 'selected' : '' }}>Australia</option>
                                <option value="LK" {{ old('country') == 'LK' ? 'selected' : '' }}>Sri Lanka</option>
                                <option value="IN" {{ old('country') == 'IN' ? 'selected' : '' }}>India</option>
                                <!-- Add more countries as needed -->
                            </select>
                            @error('country')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Special Instructions -->
                <div class="luxury-card">
                    <div class="flex items-center mb-6">
                        <div class="w-8 h-8 bg-yellow-500 rounded-lg flex items-center justify-center mr-3">
                            <svg class="w-4 h-4 text-black" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 011-1h.01a1 1 0 110 2H12a1 1 0 01-1-1zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
                            </svg>
                        </div>
                        <h2 class="text-xl font-semibold text-gray-900">Special Instructions</h2>
                    </div>
                    
                    <div>
                        <label for="special_instructions" class="form-label">Additional Notes (Optional)</label>
                        <textarea id="special_instructions" 
                                  name="special_instructions" 
                                  placeholder="Any special delivery instructions, preferred delivery time, or additional notes about your vehicle purchase..."
                                  class="luxury-textarea @error('special_instructions') border-red-500 @enderror">{{ old('special_instructions') }}</textarea>
                        @error('special_instructions')
                            <p class="mt-2 text-sm text-red-600 flex items-center">
                                <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                                </svg>
                                {{ $message }}
                            </p>
                        @enderror
                    </div>
                </div>
            </div>
            
            <!-- Order Summary -->
            <div class="lg:col-span-1">
                <div class="luxury-card sticky top-24">
                    <div class="flex items-center mb-6">
                        <div class="w-10 h-10 bg-yellow-500 rounded-full flex items-center justify-center mr-4">
                            <svg class="w-5 h-5 text-black" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M3 4a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zm0 4a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zm0 4a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1z" clip-rule="evenodd"/>
                            </svg>
                        </div>
                        <h2 class="text-2xl font-bold text-gray-900">Order Summary</h2>
                    </div>
                    
                    <!-- Cart Items -->
                    <div class="space-y-4 mb-8">
                        @foreach($cartItems as $item)
                            <div class="flex items-center space-x-4 p-4 bg-gray-50 rounded-lg border border-gray-100">
                                <div class="flex-shrink-0 w-20 h-16 bg-gray-200 rounded-lg overflow-hidden">
                                    @if(isset($item->product_details['main_image']))
                                        <img src="{{ asset('storage/' . $item->product_details['main_image']) }}" 
                                             alt="{{ $item->product_details['brand'] }} {{ $item->product_details['model'] }}" 
                                             class="w-full h-full object-cover">
                                    @else
                                        <div class="w-full h-full flex items-center justify-center text-gray-400">
                                            <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M4 3a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V5a2 2 0 00-2-2H4zm12 12H4l4-8 3 6 2-4 3 6z" clip-rule="evenodd"></path>
                                            </svg>
                                        </div>
                                    @endif
                                </div>
                                
                                <div class="flex-1 min-w-0">
                                    <h4 class="text-sm font-bold text-gray-900 mb-1">
                                        {{ $item->product_details['year'] ?? '' }} {{ $item->product_details['brand'] ?? '' }} {{ $item->product_details['model'] ?? '' }}
                                    </h4>
                                    <p class="text-xs text-gray-500 mb-2">Quantity: {{ $item->quantity }}</p>
                                    <div class="flex justify-between items-center">
                                        <span class="text-sm text-gray-600">Price:</span>
                                        <span class="text-sm font-bold gold-text">
                                            ${{ number_format($item->product_details['price_numeric'] ?? 0, 0) }}
                                        </span>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                    
                    <!-- Totals -->
                    <div class="border-t-2 border-gray-100 pt-6 space-y-4">
                        <div class="flex justify-between items-center">
                            <span class="text-gray-700 font-medium">Subtotal ({{ $cartItems->sum('quantity') }} {{ Str::plural('item', $cartItems->sum('quantity')) }})</span>
                            <span class="font-bold text-lg">${{ number_format($subtotal, 0) }}</span>
                        </div>
                        
                        <div class="flex justify-between items-center">
                            <span class="text-gray-700 font-medium">Shipping</span>
                            <span class="font-bold text-green-600">
                                @if($shipping > 0)
                                    ${{ number_format($shipping, 0) }}
                                @else
                                    Free
                                @endif
                            </span>
                        </div>
                        
                        <div class="flex justify-between items-center">
                            <span class="text-gray-700 font-medium">Tax</span>
                            <span class="font-bold text-gray-600">
                                @if($tax > 0)
                                    ${{ number_format($tax, 0) }}
                                @else
                                    Calculated at delivery
                                @endif
                            </span>
                        </div>
                        
                        <div class="border-t-2 border-yellow-200 pt-4">
                            <div class="flex justify-between items-center">
                                <span class="text-xl font-bold text-gray-900">Total</span>
                                <span class="text-2xl font-bold gold-text">${{ number_format($total, 0) }}</span>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Place Order Button -->
                    <button type="submit" 
                            class="luxury-button w-full mt-8 py-4 text-lg font-bold">
                        <div class="flex items-center justify-center space-x-2">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M5 2a1 1 0 011 1v1h1a1 1 0 010 2H6v1a1 1 0 01-2 0V6H3a1 1 0 010-2h1V3a1 1 0 011-1zm0 10a1 1 0 011 1v1h1a1 1 0 110 2H6v1a1 1 0 11-2 0v-1H3a1 1 0 110-2h1v-1a1 1 0 011-1zM12 2a1 1 0 01.967.744L14.146 7.2 17.5 9.134a1 1 0 010 1.732L14.146 12.8l-1.179 4.456a1 1 0 01-1.885-.512L12.72 12h-1.44l1.638 4.744a1 1 0 01-1.885.512L9.854 12.8 6.5 10.866a1 1 0 010-1.732L9.854 7.2l1.179-4.456A1 1 0 0112 2z" clip-rule="evenodd"/>
                            </svg>
                            <span>Complete Purchase</span>
                        </div>
                    </button>
                    
                    <!-- Security Notice -->
                    <div class="mt-6 p-4 bg-green-50 border border-green-200 rounded-lg">
                        <div class="flex items-start space-x-3">
                            <svg class="w-5 h-5 text-green-600 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M2.166 4.999A11.954 11.954 0 0010 1.944 11.954 11.954 0 0017.834 5c.11.65.166 1.32.166 2.001 0 5.225-3.34 9.67-8 11.317C5.34 16.67 2 12.225 2 7c0-.682.057-1.35.166-2.001zm11.541 3.708a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                            </svg>
                            <div>
                                <p class="text-sm font-semibold text-green-800 mb-1">Secure Checkout</p>
                                <p class="text-xs text-green-700">Your payment information is protected with 256-bit SSL encryption.</p>
                            </div>
                        </div>
                    </div>
                    
                    <p class="text-xs text-gray-500 mt-4 text-center leading-relaxed">
                        By placing your order, you agree to our 
                        <a href="#" class="text-yellow-600 hover:underline font-medium">Terms of Service</a> and 
                        <a href="#" class="text-yellow-600 hover:underline font-medium">Privacy Policy</a>.
                    </p>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Trust Indicators -->
<div class="bg-white py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 text-center">
            <div class="flex flex-col items-center">
                <div class="w-16 h-16 bg-yellow-100 rounded-full flex items-center justify-center mb-4">
                    <svg class="w-8 h-8 text-yellow-600" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M2.166 4.999A11.954 11.954 0 0010 1.944 11.954 11.954 0 0017.834 5c.11.65.166 1.32.166 2.001 0 5.225-3.34 9.67-8 11.317C5.34 16.67 2 12.225 2 7c0-.682.057-1.35.166-2.001zm11.541 3.708a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                    </svg>
                </div>
                <h3 class="text-lg font-bold text-gray-900 mb-2">Secure Payment</h3>
                <p class="text-gray-600">256-bit SSL encryption protects your personal and payment information.</p>
            </div>
            
            <div class="flex flex-col items-center">
                <div class="w-16 h-16 bg-yellow-100 rounded-full flex items-center justify-center mb-4">
                    <svg class="w-8 h-8 text-yellow-600" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M3 4a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zm0 4a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zm0 4a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1z"/>
                    </svg>
                </div>
                <h3 class="text-lg font-bold text-gray-900 mb-2">Free Inspection</h3>
                <p class="text-gray-600">Professional 150-point inspection included with every luxury vehicle.</p>
            </div>
            
            <div class="flex flex-col items-center">
                <div class="w-16 h-16 bg-yellow-100 rounded-full flex items-center justify-center mb-4">
                    <svg class="w-8 h-8 text-yellow-600" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-6-3a2 2 0 11-4 0 2 2 0 014 0zm-2 4a5 5 0 00-4.546 2.916A5.986 5.986 0 0010 16a5.986 5.986 0 004.546-2.084A5 5 0 0010 11z" clip-rule="evenodd"/>
                    </svg>
                </div>
                <h3 class="text-lg font-bold text-gray-900 mb-2">Expert Support</h3>
                <p class="text-gray-600">Dedicated luxury car specialists available 24/7 for assistance.</p>
            </div>
        </div>
    </div>
</div>

</body>
</html>