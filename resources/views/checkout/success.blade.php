<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Confirmation | LuxeMotors</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <style>
        .luxury-card {
            @apply bg-white rounded-lg border border-gray-100 p-6;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
        }
        
        .success-icon {
            @apply mx-auto flex items-center justify-center h-20 w-20 rounded-full bg-green-100 mb-6;
        }
    </style>
</head>
<body class="bg-gray-50/30 text-gray-900">
    
    <!-- Include Customer Navigation -->
    @include('layouts.partials.customer-navigation')
    
    <!-- Page Spacer -->
    <div class="pt-20"></div>

    <!-- Main Content -->
    <main class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <!-- Success Message -->
        <div class="luxury-card text-center mb-8">
            <div class="success-icon">
                <svg class="h-10 w-10 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"></path>
                </svg>
            </div>
            
            <h1 class="text-3xl font-bold text-gray-900 mb-3">Order Confirmed!</h1>
            <p class="text-lg text-gray-600 mb-2">Thank you for your purchase</p>
            <p class="text-gray-500">Order #{{ $order->id }} has been successfully placed</p>
        </div>

        <!-- Order Details -->
        <div class="luxury-card mb-6">
            <div class="flex items-center mb-6">
                <div class="w-8 h-8 bg-yellow-500 rounded-lg flex items-center justify-center mr-3">
                    <svg class="w-4 h-4 text-black" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M9 2a1 1 0 000 2h2a1 1 0 100-2H9z"/>
                        <path fill-rule="evenodd" d="M4 5a2 2 0 012-2 3 3 0 003 3h2a3 3 0 003-3 2 2 0 012 2v6a2 2 0 01-2 2H6a2 2 0 01-2-2V5zm3 4a1 1 0 000 2h.01a1 1 0 100-2H7zm3 0a1 1 0 000 2h3a1 1 0 100-2h-3z" clip-rule="evenodd"/>
                    </svg>
                </div>
                <h2 class="text-xl font-semibold text-gray-900">Order Details</h2>
            </div>
            
            <div class="">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                    <div>
                        <h3 class="font-semibold text-gray-900 mb-2">Order Information</h3>
                        <dl class="space-y-2 text-sm">
                            <div class="flex justify-between">
                                <dt class="text-gray-600">Order Number:</dt>
                                <dd class="font-medium">#{{ $order->id }}</dd>
                            </div>
                            <div class="flex justify-between">
                                <dt class="text-gray-600">Order Date:</dt>
                                <dd class="font-medium">{{ $order->order_date->format('M j, Y') }}</dd>
                            </div>
                            <div class="flex justify-between">
                                <dt class="text-gray-600">Status:</dt>
                                <dd class="font-medium">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                                        {{ ucfirst($order->status) }}
                                    </span>
                                </dd>
                            </div>
                            <div class="flex justify-between">
                                <dt class="text-gray-600">Email:</dt>
                                <dd class="font-medium">{{ $order->email }}</dd>
                            </div>
                            @if($order->phone)
                            <div class="flex justify-between">
                                <dt class="text-gray-600">Phone:</dt>
                                <dd class="font-medium">{{ $order->phone }}</dd>
                            </div>
                            @endif
                        </dl>
                    </div>
                    
                    @if($order->shippingAddress)
                    <div>
                        <h3 class="font-semibold text-gray-900 mb-2">Shipping Address</h3>
                        <address class="text-sm text-gray-600 not-italic">
                            {{ $order->shippingAddress->first_name }} {{ $order->shippingAddress->last_name }}<br>
                            @if($order->shippingAddress->company)
                                {{ $order->shippingAddress->company }}<br>
                            @endif
                            {{ $order->shippingAddress->address_line_1 }}<br>
                            @if($order->shippingAddress->address_line_2)
                                {{ $order->shippingAddress->address_line_2 }}<br>
                            @endif
                            {{ $order->shippingAddress->city }}, {{ $order->shippingAddress->state }} {{ $order->shippingAddress->postal_code }}<br>
                            {{ $order->shippingAddress->country }}
                        </address>
                    </div>
                    @endif
                </div>
                
                @if($order->special_instructions)
                <div class="mb-6">
                    <h3 class="font-semibold text-gray-900 mb-3">Special Instructions</h3>
                    <p class="text-sm text-gray-600 bg-gray-50 p-4 rounded-lg">{{ $order->special_instructions }}</p>
                </div>
                @endif
                
                <!-- Order Items -->
                <div>
                    <h3 class="font-semibold text-gray-900 mb-4">Items Ordered</h3>
                    <div class="space-y-3">
                        @foreach($order->items as $item)
                            <div class="flex items-center space-x-4 p-4 bg-gray-50/50 rounded-lg border border-gray-100">
                                <div class="flex-shrink-0 w-20 h-20 bg-gray-200 rounded-lg overflow-hidden">
                                    @if(isset($item->product_snapshot['main_image']))
                                        <img src="{{ asset('storage/' . $item->product_snapshot['main_image']) }}" 
                                             alt="{{ $item->product_snapshot['brand'] }} {{ $item->product_snapshot['model'] }}" 
                                             class="w-full h-full object-cover">
                                    @else
                                        <div class="w-full h-full flex items-center justify-center text-gray-400">
                                            <svg class="w-8 h-8" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M4 3a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V5a2 2 0 00-2-2H4zm12 12H4l4-8 3 6 2-4 3 6z" clip-rule="evenodd"></path>
                                            </svg>
                                        </div>
                                    @endif
                                </div>
                                
                                <div class="flex-1">
                                    <h4 class="text-lg font-semibold text-gray-900">
                                        {{ $item->product_snapshot['year'] ?? '' }} 
                                        {{ $item->product_snapshot['brand'] ?? '' }} 
                                        {{ $item->product_snapshot['model'] ?? '' }}
                                    </h4>
                                    <p class="text-sm text-gray-600">
                                        {{ $item->product_snapshot['body_type'] ?? '' }} • 
                                        {{ $item->product_snapshot['fuel_type'] ?? '' }} • 
                                        {{ $item->product_snapshot['location'] ?? '' }}
                                    </p>
                                    <div class="flex items-center justify-between mt-2">
                                        <span class="text-sm text-gray-600">Quantity: {{ $item->qty }}</span>
                                        <span class="text-lg font-bold text-yellow-600">
                                            ${{ number_format($item->unit_price, 0) }}
                                        </span>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        <!-- Order Summary -->
        <div class="luxury-card mb-6">
            <div class="flex items-center mb-6">
                <div class="w-8 h-8 bg-yellow-500 rounded-lg flex items-center justify-center mr-3">
                    <svg class="w-4 h-4 text-black" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M4 4a2 2 0 00-2 2v1h16V6a2 2 0 00-2-2H4z"/>
                        <path fill-rule="evenodd" d="M18 9H2v5a2 2 0 002 2h12a2 2 0 002-2V9zM4 13a1 1 0 011-1h1a1 1 0 110 2H5a1 1 0 01-1-1zm5-1a1 1 0 100 2h1a1 1 0 100-2H9z" clip-rule="evenodd"/>
                    </svg>
                </div>
                <h2 class="text-xl font-semibold text-gray-900">Order Summary</h2>
            </div>
            
            <div>
                <dl class="space-y-3">
                    <div class="flex justify-between">
                        <dt class="text-gray-600">Subtotal ({{ $order->items->sum('qty') }} items)</dt>
                        <dd class="font-semibold">${{ number_format($order->subtotal, 0) }}</dd>
                    </div>
                    
                    <div class="flex justify-between">
                        <dt class="text-gray-600">Shipping</dt>
                        <dd class="font-semibold">
                            @if($order->shipping_amount > 0)
                                ${{ number_format($order->shipping_amount, 0) }}
                            @else
                                <span class="text-green-600">Free</span>
                            @endif
                        </dd>
                    </div>
                    
                    <div class="flex justify-between">
                        <dt class="text-gray-600">Tax</dt>
                        <dd class="font-semibold">
                            @if($order->tax_amount > 0)
                                ${{ number_format($order->tax_amount, 0) }}
                            @else
                                <span class="text-gray-600">Calculated at delivery</span>
                            @endif
                        </dd>
                    </div>
                    
                    <div class="border-t border-gray-200 pt-3">
                        <div class="flex justify-between text-lg font-bold">
                            <dt>Total</dt>
                            <dd class="text-yellow-600">${{ number_format($order->total, 0) }}</dd>
                        </div>
                    </div>
                </dl>
            </div>
        </div>

        <!-- Next Steps -->
        <div class="luxury-card bg-yellow-50 border-yellow-200 mb-6">
            <div class="flex items-center mb-4">
                <div class="w-8 h-8 bg-yellow-500 rounded-lg flex items-center justify-center mr-3">
                    <svg class="w-4 h-4 text-black" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
                    </svg>
                </div>
                <h3 class="text-lg font-semibold text-gray-900">What's Next?</h3>
            </div>
            <ul class="space-y-3 text-gray-700">
                <li class="flex items-start">
                    <svg class="h-5 w-5 text-yellow-600 mt-0.5 mr-3 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    <span>You will receive an order confirmation email shortly</span>
                </li>
                <li class="flex items-start">
                    <svg class="h-5 w-5 text-yellow-600 mt-0.5 mr-3 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    <span>Our team will contact you within 24 hours to arrange delivery</span>
                </li>
                <li class="flex items-start">
                    <svg class="h-5 w-5 text-yellow-600 mt-0.5 mr-3 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    <span>You can track your order status in your account dashboard</span>
                </li>
            </ul>
        </div>

        <!-- Action Buttons -->
        <div class="flex flex-col sm:flex-row gap-3 justify-center">
            <a href="{{ route('home') }}" 
               class="bg-yellow-500 text-black py-3 px-6 rounded-lg font-medium hover:bg-yellow-600 transition-colors text-center text-sm">
                Continue Shopping
            </a>
            
            <a href="{{ route('dashboard') }}" 
               class="bg-gray-800 text-white py-3 px-6 rounded-lg font-medium hover:bg-gray-900 transition-colors text-center text-sm">
                View Dashboard
            </a>
            
            <button onclick="window.print()" 
                    class="bg-white text-gray-700 py-3 px-6 rounded-lg font-medium border border-gray-200 hover:bg-gray-50 transition-colors text-sm">
                Print Order
            </button>
        </div>
    </main>

    <!-- Footer -->
    <footer class="bg-gray-900 text-white py-8 mt-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <div class="mb-6">
                <h3 class="text-xl font-bold mb-2">🏆 LuxeMotors</h3>
                <p class="text-gray-400 text-sm">Thank you for choosing LuxeMotors for your luxury vehicle needs.</p>
            </div>
            
            <div class="border-t border-gray-800 pt-6">
                <p class="text-gray-400 text-sm">&copy; 2025 LuxeMotors. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <script>
        // Auto-scroll to top on page load
        window.addEventListener('load', function() {
            window.scrollTo(0, 0);
        });
    </script>
</body>
</html>