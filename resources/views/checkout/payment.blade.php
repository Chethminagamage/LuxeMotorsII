@extends('layouts.customer')

@section('title', 'Payment - LuxeMotors')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-gray-50 to-gray-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <!-- Page Header -->
        <div class="text-center mb-8">
            <h1 class="text-4xl font-bold tracking-tight text-gray-900 mb-4">
                Secure Payment
            </h1>
            <p class="text-xl text-gray-600 mb-8">
                Complete your luxury vehicle purchase
            </p>
            
            <!-- Progress Steps -->
            <div class="flex justify-center mb-8">
                <div class="flex items-center space-x-8">
                    <div class="flex items-center">
                        <div class="w-10 h-10 bg-green-500 rounded-full flex items-center justify-center text-white font-bold text-lg shadow-lg">
                            ✓
                        </div>
                        <span class="ml-3 text-lg font-semibold text-gray-900">Cart</span>
                    </div>
                    <div class="w-12 h-1 bg-green-500 rounded-full"></div>
                    <div class="flex items-center">
                        <div class="w-10 h-10 bg-green-500 rounded-full flex items-center justify-center text-white font-bold text-lg shadow-lg">
                            ✓
                        </div>
                        <span class="ml-3 text-lg font-semibold text-gray-900">Checkout</span>
                    </div>
                    <div class="w-12 h-1 bg-amber-500 rounded-full"></div>
                    <div class="flex items-center">
                        <div class="w-10 h-10 bg-amber-500 rounded-full flex items-center justify-center text-white font-bold text-lg shadow-lg ring-4 ring-amber-200">
                            3
                        </div>
                        <span class="ml-3 text-lg font-semibold text-amber-600">Payment</span>
                    </div>
                    <div class="w-12 h-1 bg-gray-300 rounded-full"></div>
                    <div class="flex items-center">
                        <div class="w-10 h-10 bg-gray-300 rounded-full flex items-center justify-center text-white font-bold text-lg shadow-lg">
                            4
                        </div>
                        <span class="ml-3 text-lg font-semibold text-gray-400">Confirmation</span>
                    </div>
                </div>
            </div>
        </div>



        <!-- Error Messages -->
        @if ($errors->any())
            <div class="mb-8 bg-red-50 border-l-4 border-red-400 rounded-r-lg p-6 shadow-sm">
                <div class="flex">
                    <div class="flex-shrink-0">
                        <svg class="w-5 h-5 text-red-400" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                        </svg>
                    </div>
                    <div class="ml-3">
                        <h3 class="text-sm font-medium text-red-800">Payment Error</h3>
                        <ul class="mt-2 text-sm text-red-700 list-disc list-inside">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
        @endif

        @if (session('error'))
            <div class="mb-8 bg-red-50 border-l-4 border-red-400 rounded-r-lg p-6 shadow-sm">
                <div class="flex">
                    <div class="flex-shrink-0">
                        <svg class="w-5 h-5 text-red-400" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                        </svg>
                    </div>
                    <div class="ml-3">
                        <p class="text-sm font-medium text-red-800">{{ session('error') }}</p>
                    </div>
                </div>
            </div>
        @endif

        <!-- Main Content -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-12">
            
            <!-- Payment Form -->
            <div class="lg:col-span-2 space-y-8">
                
                <!-- Payment Methods -->
                <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-8 hover:shadow-xl transition-shadow duration-300">
                    <div class="flex items-center mb-8">
                        <div class="w-12 h-12 bg-gradient-to-br from-blue-400 to-blue-600 rounded-xl flex items-center justify-center mr-4 shadow-lg">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/>
                            </svg>
                        </div>
                        <h2 class="text-2xl font-bold text-gray-900">Payment Method</h2>
                    </div>

                    <form id="payment-form" action="{{ route('payment.process') }}" method="POST">
                        @csrf
                        
                        <!-- Payment Method Selection -->
                        <div class="mb-8">
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div class="relative">
                                    <input type="radio" id="credit_card" name="payment_method" value="credit_card" class="sr-only" checked>
                                    <label for="credit_card" class="flex items-center justify-center w-full p-4 border-2 border-amber-300 bg-amber-50 rounded-xl cursor-pointer hover:bg-amber-100 transition-colors">
                                        <div class="text-center">
                                            <svg class="w-8 h-8 mx-auto mb-2 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/>
                                            </svg>
                                            <span class="font-semibold text-gray-900">Credit Card</span>
                                        </div>
                                    </label>
                                </div>
                                
                                <div class="relative opacity-50">
                                    <input type="radio" id="bank_transfer" name="payment_method" value="bank_transfer" class="sr-only" disabled>
                                    <label for="bank_transfer" class="flex items-center justify-center w-full p-4 border-2 border-gray-300 bg-gray-100 rounded-xl cursor-not-allowed">
                                        <div class="text-center">
                                            <svg class="w-8 h-8 mx-auto mb-2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                                            </svg>
                                            <span class="font-semibold text-gray-500">Bank Transfer</span>
                                            <p class="text-xs text-gray-400 mt-1">Coming Soon</p>
                                        </div>
                                    </label>
                                </div>
                            </div>
                        </div>

                        <!-- Credit Card Form -->
                        <div id="credit-card-form" class="space-y-6">
                            <div class="grid grid-cols-1 gap-6">
                                <div>
                                    <label for="card_holder_name" class="block text-sm font-medium text-gray-700 mb-2">
                                        Cardholder Name
                                    </label>
                                    <input type="text" 
                                           id="card_holder_name" 
                                           name="card_holder_name" 
                                           class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-amber-500 focus:border-amber-500 transition-colors" 
                                           placeholder="John Doe"
                                           value="{{ session('checkout_data.first_name', '') }} {{ session('checkout_data.last_name', '') }}"
                                           required>
                                </div>
                                
                                <div>
                                    <label for="card_number" class="block text-sm font-medium text-gray-700 mb-2">
                                        Card Number
                                    </label>
                                    <input type="text" 
                                           id="card_number" 
                                           name="card_number" 
                                           class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-amber-500 focus:border-amber-500 transition-colors" 
                                           placeholder="1234 5678 9012 3456"
                                           maxlength="19"
                                           required>
                                    
                                </div>
                                
                                <div class="grid grid-cols-2 gap-4">
                                    <div>
                                        <label for="expiry_date" class="block text-sm font-medium text-gray-700 mb-2">
                                            Expiry Date
                                        </label>
                                        <input type="text" 
                                               id="expiry_date" 
                                               name="expiry_date" 
                                               class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-amber-500 focus:border-amber-500 transition-colors" 
                                               placeholder="MM/YY"
                                               maxlength="5"
                                               required>
                                    </div>
                                    
                                    <div>
                                        <label for="cvv" class="block text-sm font-medium text-gray-700 mb-2">
                                            CVV
                                        </label>
                                        <input type="text" 
                                               id="cvv" 
                                               name="cvv" 
                                               class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-amber-500 focus:border-amber-500 transition-colors" 
                                               placeholder="123"
                                               maxlength="4"
                                               required>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Billing Address -->
                        <div class="border-t border-gray-200 pt-8 mt-8">
                            <div class="flex items-center mb-6">
                                <input type="checkbox" id="same_as_shipping" name="same_as_shipping" class="mr-3 h-4 w-4 text-amber-600 focus:ring-amber-500 border-gray-300 rounded" checked>
                                <label for="same_as_shipping" class="text-sm font-medium text-gray-700">
                                    Billing address is the same as shipping address
                                </label>
                            </div>
                        </div>


                    </form>
                </div>
            </div>

            <!-- Order Summary -->
            <div class="lg:col-span-1">
                <div class="bg-gradient-to-br from-white to-gray-50 rounded-2xl shadow-xl border border-gray-100 p-8 sticky top-8">
                    <div class="flex items-center mb-8">
                        <div class="w-12 h-12 bg-gradient-to-br from-amber-400 to-amber-600 rounded-xl flex items-center justify-center mr-4 shadow-lg">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                            </svg>
                        </div>
                        <h2 class="text-2xl font-bold text-gray-900">Order Summary</h2>
                    </div>

                    @if(session('checkout_data.items'))
                        <!-- Order Items -->
                        <div class="space-y-4 mb-6">
                            @foreach(session('checkout_data.items') as $item)
                                <div class="flex items-center space-x-4 p-4 bg-white rounded-lg shadow-sm border border-gray-100">
                                    @if(isset($item['image']) && $item['image'])
                                        <img src="{{ $item['image'] }}" alt="{{ $item['name'] }}" class="w-16 h-12 object-cover rounded-lg">
                                    @else
                                        <div class="w-16 h-12 bg-gray-200 rounded-lg flex items-center justify-center">
                                            <svg class="w-6 h-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                            </svg>
                                        </div>
                                    @endif
                                    <div class="flex-1">
                                        <h4 class="font-semibold text-gray-900 text-sm">{{ $item['name'] }}</h4>
                                        <p class="text-gray-600 text-xs">Qty: {{ $item['quantity'] }}</p>
                                    </div>
                                    <div class="text-right">
                                        <p class="font-bold text-gray-900">${{ number_format($item['total'], 2) }}</p>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif

                    <!-- Order Totals -->
                    <div class="space-y-3 mb-8">
                        <div class="flex justify-between text-base">
                            <span class="text-gray-600">Subtotal</span>
                            <span class="font-medium text-gray-900">${{ number_format(session('checkout_data.subtotal', 0), 2) }}</span>
                        </div>
                        
                        <div class="flex justify-between text-base">
                            <span class="text-gray-600">Shipping</span>
                            <span class="font-medium text-green-600">Free</span>
                        </div>
                        
                        <div class="flex justify-between text-base">
                            <span class="text-gray-600">Tax</span>
                            <span class="font-medium text-gray-900">${{ number_format(session('checkout_data.tax', 0), 2) }}</span>
                        </div>
                        
                        <div class="border-t border-gray-200 pt-3">
                            <div class="flex justify-between text-lg font-bold">
                                <span class="text-gray-900">Total</span>
                                <span class="text-amber-600">${{ number_format(session('checkout_data.total', 0), 2) }}</span>
                            </div>
                        </div>
                    </div>

                    <!-- Process Payment Button -->
                    <div class="space-y-4">
                        <button type="button" 
                                id="process-payment-btn"
                                onclick="processPayment()"
                                class="w-full bg-gradient-to-r from-amber-500 to-amber-600 hover:from-amber-600 hover:to-amber-700 text-white font-bold py-4 px-6 rounded-xl shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 transition-all duration-200 focus:outline-none focus:ring-4 focus:ring-amber-300">
                            <svg class="w-6 h-6 mr-3 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                            </svg>
                            Process Payment Securely
                        </button>
                        
                        <!-- Back to Checkout Button -->
                        <a href="{{ route('checkout.index') }}" 
                           class="w-full bg-gray-100 hover:bg-gray-200 text-gray-700 font-semibold py-3 px-6 rounded-xl border border-gray-300 transition-colors duration-200 text-center block">
                            <svg class="w-5 h-5 mr-2 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                            </svg>
                            Back to Checkout
                        </a>
                    </div>

                    <!-- Security Note -->
                    <div class="mt-6 text-center">
                        <p class="text-xs text-gray-500">
                            <svg class="w-4 h-4 inline mr-1" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 616 0z" clip-rule="evenodd"/>
                            </svg>
                            Your payment is secured with SSL encryption
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Payment Processing Modal -->
<div id="payment-processing-modal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50">
    <div class="bg-white rounded-2xl p-8 max-w-md w-full mx-4 shadow-2xl">
        <div class="text-center">
            <div class="mb-6">
                <!-- Animated Loading Spinner -->
                <div class="relative">
                    <div class="w-20 h-20 mx-auto">
                        <svg class="animate-spin w-20 h-20 text-amber-500" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                    </div>
                    <!-- Credit Card Icon in Center -->
                    <div class="absolute inset-0 flex items-center justify-center">
                        <svg class="w-8 h-8 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/>
                        </svg>
                    </div>
                </div>
            </div>
            
            <h3 class="text-2xl font-bold text-gray-900 mb-2">Processing Payment</h3>
            <p class="text-gray-600 mb-6">Please wait while we securely process your payment...</p>
            
            <!-- Progress Steps -->
            <div class="space-y-3 text-left">
                <div id="step-validating" class="flex items-center text-sm">
                    <div class="w-4 h-4 bg-amber-500 rounded-full mr-3 flex items-center justify-center">
                        <svg class="w-2 h-2 text-white animate-pulse" fill="currentColor" viewBox="0 0 8 8">
                            <circle cx="4" cy="4" r="3"/>
                        </svg>
                    </div>
                    <span class="text-gray-700">Validating payment information...</span>
                </div>
                
                <div id="step-processing" class="flex items-center text-sm opacity-50">
                    <div class="w-4 h-4 bg-gray-300 rounded-full mr-3"></div>
                    <span class="text-gray-500">Processing payment...</span>
                </div>
                
                <div id="step-creating" class="flex items-center text-sm opacity-50">
                    <div class="w-4 h-4 bg-gray-300 rounded-full mr-3"></div>
                    <span class="text-gray-500">Creating your order...</span>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Card number formatting
document.getElementById('card_number').addEventListener('input', function(e) {
    let value = e.target.value.replace(/\s/g, '');
    let formattedValue = '';
    
    for (let i = 0; i < value.length; i++) {
        if (i > 0 && i % 4 === 0) {
            formattedValue += ' ';
        }
        formattedValue += value[i];
    }
    
    e.target.value = formattedValue;
});

// Expiry date formatting
document.getElementById('expiry_date').addEventListener('input', function(e) {
    let value = e.target.value.replace(/\D/g, '');
    if (value.length >= 2) {
        value = value.substring(0, 2) + '/' + value.substring(2, 4);
    }
    e.target.value = value;
});

// CVV numeric only
document.getElementById('cvv').addEventListener('input', function(e) {
    e.target.value = e.target.value.replace(/\D/g, '');
});

// Payment processing function
async function processPayment() {
    const form = document.getElementById('payment-form');
    
    // Basic validation
    if (!form.checkValidity()) {
        form.reportValidity();
        return;
    }
    
    // Show processing modal
    const modal = document.getElementById('payment-processing-modal');
    modal.classList.remove('hidden');
    modal.classList.add('flex');
    
    // Disable button
    const button = document.getElementById('process-payment-btn');
    button.disabled = true;
    
    // Simulate payment processing steps
    setTimeout(() => {
        // Step 1: Validating -> Processing
        document.getElementById('step-validating').classList.remove('opacity-50');
        document.getElementById('step-validating').innerHTML = `
            <div class="w-4 h-4 bg-green-500 rounded-full mr-3 flex items-center justify-center">
                <svg class="w-2 h-2 text-white" fill="currentColor" viewBox="0 0 8 8">
                    <path d="M6.5 1L3 4.5 1.5 3"/>
                </svg>
            </div>
            <span class="text-gray-700">Payment information validated ✓</span>
        `;
        
        document.getElementById('step-processing').classList.remove('opacity-50');
        document.getElementById('step-processing').innerHTML = `
            <div class="w-4 h-4 bg-amber-500 rounded-full mr-3 flex items-center justify-center">
                <svg class="w-2 h-2 text-white animate-pulse" fill="currentColor" viewBox="0 0 8 8">
                    <circle cx="4" cy="4" r="3"/>
                </svg>
            </div>
            <span class="text-gray-700">Processing payment...</span>
        `;
    }, 1500);
    
    setTimeout(() => {
        // Step 2: Processing -> Creating
        document.getElementById('step-processing').innerHTML = `
            <div class="w-4 h-4 bg-green-500 rounded-full mr-3 flex items-center justify-center">
                <svg class="w-2 h-2 text-white" fill="currentColor" viewBox="0 0 8 8">
                    <path d="M6.5 1L3 4.5 1.5 3"/>
                </svg>
            </div>
            <span class="text-gray-700">Payment processed successfully ✓</span>
        `;
        
        document.getElementById('step-creating').classList.remove('opacity-50');
        document.getElementById('step-creating').innerHTML = `
            <div class="w-4 h-4 bg-amber-500 rounded-full mr-3 flex items-center justify-center">
                <svg class="w-2 h-2 text-white animate-pulse" fill="currentColor" viewBox="0 0 8 8">
                    <circle cx="4" cy="4" r="3"/>
                </svg>
            </div>
            <span class="text-gray-700">Creating your order...</span>
        `;
    }, 3000);
    
    setTimeout(() => {
        // Step 3: Complete and submit form
        document.getElementById('step-creating').innerHTML = `
            <div class="w-4 h-4 bg-green-500 rounded-full mr-3 flex items-center justify-center">
                <svg class="w-2 h-2 text-white" fill="currentColor" viewBox="0 0 8 8">
                    <path d="M6.5 1L3 4.5 1.5 3"/>
                </svg>
            </div>
            <span class="text-gray-700">Order created successfully ✓</span>
        `;
        
        // Submit the form
        form.submit();
    }, 4500);
}

// Add card input focus effects
document.querySelectorAll('#credit-card-form input').forEach(input => {
    input.addEventListener('focus', function() {
        this.classList.add('card-input-focus');
    });
    
    input.addEventListener('blur', function() {
        this.classList.remove('card-input-focus');
    });
});
</script>

<style>
.card-input-focus {
    box-shadow: 0 0 0 3px rgba(245, 158, 11, 0.1);
    border-color: #f59e0b;
}
</style>

@endsection