@extends('layouts.customer')

@section('title', 'Order Confirmation - LuxeMotors')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-gray-50 to-gray-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <!-- Page Header -->
        <div class="text-center mb-8">
            <div class="mx-auto flex items-center justify-center h-20 w-20 rounded-full bg-gradient-to-br from-green-400 to-green-600 mb-6 shadow-lg">
                <svg class="h-10 w-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path>
                </svg>
            </div>
            <h1 class="text-4xl font-bold tracking-tight text-gray-900 mb-4">
                Order Confirmed!
            </h1>
            <p class="text-xl text-gray-600 mb-8">
                Thank you for your purchase. Your order has been successfully placed.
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
                    <div class="w-12 h-1 bg-green-500 rounded-full"></div>
                    <div class="flex items-center">
                        <div class="w-10 h-10 bg-green-500 rounded-full flex items-center justify-center text-white font-bold text-lg shadow-lg">
                            ✓
                        </div>
                        <span class="ml-3 text-lg font-semibold text-gray-900">Payment</span>
                    </div>
                    <div class="w-12 h-1 bg-green-500 rounded-full"></div>
                    <div class="flex items-center">
                        <div class="w-10 h-10 bg-green-500 rounded-full flex items-center justify-center text-white font-bold text-lg shadow-lg ring-4 ring-green-200">
                            ✓
                        </div>
                        <span class="ml-3 text-lg font-semibold text-green-600">Confirmation</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Order Details -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-12">
            <!-- Order Information -->
            <div class="lg:col-span-2">
                <div class="bg-gradient-to-br from-white to-gray-50 rounded-2xl shadow-xl border border-gray-100 p-8 mb-8">
                    <!-- Order Header -->
                    <div class="flex items-center justify-between mb-8 pb-6 border-b border-gray-200">
                        <div>
                            <h2 class="text-2xl font-bold text-gray-900">Order #{{ $order->id }}</h2>
                            <p class="text-gray-600 mt-1">Placed on {{ $order->created_at->format('F j, Y \a\t g:i A') }}</p>
                        </div>
                        <div class="text-right">
                            <div class="inline-flex items-center px-4 py-2 rounded-full text-sm font-semibold
                                @if($order->status === 'pending') bg-amber-100 text-amber-800
                                @elseif($order->status === 'completed') bg-green-100 text-green-800
                                @else bg-gray-100 text-gray-800 @endif">
                                {{ ucfirst($order->status) }}
                            </div>
                        </div>
                    </div>

                    <!-- Order Items -->
                    <div class="mb-8">
                        <h3 class="text-xl font-semibold text-gray-900 mb-6">Order Items</h3>
                        <div class="space-y-6">
                            @foreach($order->items as $item)
                                @php
                                    $snapshot = json_decode($item->product_snapshot, true);
                                @endphp
                                <div class="flex items-center space-x-4 p-6 bg-white rounded-xl border border-gray-100 shadow-sm hover:shadow-md transition-shadow">
                                    @if($snapshot['main_image'] ?? null)
                                        <img src="{{ asset('storage/' . $snapshot['main_image']) }}" 
                                             alt="{{ $snapshot['brand'] ?? 'Vehicle' }} {{ $snapshot['model'] ?? '' }}" 
                                             class="w-24 h-24 object-cover rounded-xl shadow-sm">
                                    @else
                                        <div class="w-24 h-24 bg-gradient-to-br from-gray-200 to-gray-300 rounded-xl flex items-center justify-center shadow-sm">
                                            <svg class="w-12 h-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                            </svg>
                                        </div>
                                    @endif
                                    
                                    <div class="flex-1">
                                        <h4 class="text-lg font-semibold text-gray-900 mb-2">
                                            {{ $snapshot['year'] ?? '' }} {{ $snapshot['brand'] ?? 'Vehicle' }} {{ $snapshot['model'] ?? '' }}
                                        </h4>
                                        <div class="flex items-center space-x-6 text-sm text-gray-600">
                                            <span class="font-medium">Quantity: {{ $item->qty }}</span>
                                            <span class="font-medium">Unit Price: ${{ number_format($item->unit_price, 2) }}</span>
                                        </div>
                                    </div>
                                    
                                    <div class="text-right">
                                        <p class="text-2xl font-bold text-green-600">
                                            ${{ number_format($item->subtotal, 2) }}
                                        </p>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>

            <!-- Order Summary Sidebar -->
            <div class="lg:col-span-1">
                <div class="bg-gradient-to-br from-white to-gray-50 rounded-2xl shadow-xl border border-gray-100 p-8 sticky top-8">
                    <div class="flex items-center mb-8">
                        <div class="w-12 h-12 bg-gradient-to-br from-green-400 to-green-600 rounded-xl flex items-center justify-center mr-4 shadow-lg">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                            </svg>
                        </div>
                        <h2 class="text-2xl font-bold text-gray-900">Order Summary</h2>
                    </div>

                    <!-- Order Totals -->
                    <div class="space-y-6 mb-8">
                        <div class="flex justify-between text-base">
                            <span class="text-gray-600">Subtotal</span>
                            <span class="font-semibold text-gray-900">${{ number_format($order->subtotal, 2) }}</span>
                        </div>
                        
                        <div class="flex justify-between text-base">
                            <span class="text-gray-600">Shipping</span>
                            <span class="font-semibold text-green-600">
                                @if($order->shipping_amount > 0)
                                    ${{ number_format($order->shipping_amount, 2) }}
                                @else
                                    Free
                                @endif
                            </span>
                        </div>
                        
                        <div class="flex justify-between text-base">
                            <span class="text-gray-600">Tax</span>
                            <span class="font-semibold text-gray-900">${{ number_format($order->tax_amount, 2) }}</span>
                        </div>
                        
                        <div class="border-t border-gray-200 pt-6">
                            <div class="flex justify-between text-xl font-bold">
                                <span class="text-gray-900">Total</span>
                                <span class="text-green-600">${{ number_format($order->total, 2) }}</span>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Shipping Address -->
                    <div class="border-t border-gray-200 pt-8">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">Shipping Address</h3>
                        <div class="bg-gray-50 p-6 rounded-xl">
                            <address class="not-italic text-gray-700 leading-relaxed">
                                {{ $order->shippingAddress->address_line_1 }}<br>
                                @if($order->shippingAddress->address_line_2)
                                    {{ $order->shippingAddress->address_line_2 }}<br>
                                @endif
                                {{ $order->shippingAddress->city }}<br>
                                {{ $order->shippingAddress->country }}
                            </address>
                        </div>
                    </div>
                </div>
            </div>
        </div>

                <!-- Contact Information -->
                @if($order->email || $order->phone)
                    <div class="mt-8">
                        <h3 class="text-lg font-medium text-gray-900 mb-4">Contact Information</h3>
                        <div class="bg-gray-50 p-4 rounded-lg">
                            @if($order->email)
                                <p class="text-sm text-gray-700">
                                    <span class="font-medium">Email:</span> {{ $order->email }}
                                </p>
                            @endif
                            @if($order->phone)
                                <p class="text-sm text-gray-700 mt-1">
                                    <span class="font-medium">Phone:</span> {{ $order->phone }}
                                </p>
                            @endif
                        </div>
                    </div>
                @endif

                <!-- Special Instructions -->
                @if($order->special_instructions)
                    <div class="mt-8">
                        <h3 class="text-lg font-medium text-gray-900 mb-4">Special Instructions</h3>
                        <div class="bg-gray-50 p-4 rounded-lg">
                            <p class="text-sm text-gray-700">{{ $order->special_instructions }}</p>
                        </div>
                    </div>
                @endif
            </div>
        </div>

        <!-- Next Steps -->
        <div class="mt-8">
            <div class="bg-blue-50 border border-blue-200 rounded-lg p-6">
                <div class="flex">
                    <div class="flex-shrink-0">
                        <svg class="h-5 w-5 text-blue-400" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
                        </svg>
                    </div>
                    <div class="ml-3">
                        <h3 class="text-sm font-medium text-blue-800">What happens next?</h3>
                        <div class="mt-2 text-sm text-blue-700">
                            <ul class="list-disc pl-5 space-y-1">
                                <li>You will receive an order confirmation email shortly</li>
                                <li>Our team will contact you within 1-2 business days to discuss delivery details</li>
                                <li>We'll provide regular updates on your order status</li>
                                <li>Estimated delivery time varies based on vehicle availability and location</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Action Buttons -->
        <div class="mt-8 flex flex-col sm:flex-row gap-4 justify-center">
            <a href="{{ route('home') }}" 
               class="inline-flex items-center justify-center px-6 py-3 border border-gray-300 shadow-sm text-base font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-yellow-500">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                </svg>
                Continue Shopping
            </a>
            
            <a href="{{ route('customer.orders') }}" 
               class="inline-flex items-center justify-center px-6 py-3 border border-transparent text-base font-medium rounded-md text-black bg-yellow-500 hover:bg-yellow-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-yellow-500">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                </svg>
                View All Orders
            </a>
        </div>
    </div>
</div>
@endsection