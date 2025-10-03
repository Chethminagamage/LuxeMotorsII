@extends('layouts.customer')

@push('head')
    <meta name="csrf-token" content="{{ csrf_token() }}">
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
        
        .cart-item {
            transition: all 0.3s ease;
            border-bottom: 1px solid #f3f4f6;
        }
        
        .cart-item:hover {
            background-color: #fafafa;
        }
        
        .cart-item:last-child {
            border-bottom: none;
        }
        
        .btn-primary {
            background: #1a1a1a;
            color: white;
            font-weight: 600;
            transition: all 0.3s ease;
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
        }
        
        .btn-secondary:hover {
            background: #D4AF37;
            color: #1a1a1a;
            transform: translateY(-1px);
        }
        
        .quantity-btn {
            width: 32px;
            height: 32px;
            border: 1px solid #d1d5db;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.2s ease;
            background: white;
        }
        
        .quantity-btn:hover {
            border-color: #D4AF37;
            background-color: #D4AF37;
            color: white;
        }
        
        .quantity-btn:disabled {
            opacity: 0.5;
            cursor: not-allowed;
        }
        
        .quantity-btn:disabled:hover {
            border-color: #d1d5db;
            background-color: white;
            color: inherit;
        }
        
        .remove-btn {
            color: #ef4444;
            padding: 8px;
            border-radius: 8px;
            transition: all 0.2s ease;
        }
        
        .remove-btn:hover {
            background-color: #fef2f2;
            color: #dc2626;
        }
        
        .price-highlight {
            color: #dc2626;
            font-weight: 800;
        }
        
        .total-highlight {
            color: #D4AF37;
            font-weight: 800;
        }
        
        .empty-cart {
            text-align: center;
            padding: 4rem 2rem;
            color: #6b7280;
        }
        
        .empty-cart-icon {
            width: 80px;
            height: 80px;
            margin: 0 auto 1.5rem;
            color: #d1d5db;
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
    </style>
@endpush

@section('content')
    {{-- Breadcrumb --}}
    <div class="breadcrumb-bar py-4">
        <div class="container mx-auto px-6">
            <nav class="flex items-center space-x-2 text-sm text-gray-600">
                <a href="{{ route('home') }}" class="hover:text-gray-900 transition-colors">Home</a>
                <span>/</span>
                <span class="text-gray-900 font-medium">Cart</span>
            </nav>
        </div>
    </div>

    {{-- Main Content --}}
    <section class="bg-gray-50 py-16">
        <div class="container mx-auto px-6">
            {{-- Page Header --}}
            <div class="mb-12 fade-in">
                <h1 class="text-4xl font-bold text-gray-900 mb-2">Shopping Cart</h1>
                <p class="text-gray-600">Review your luxury vehicle selections</p>
            </div>

            @if(session('success'))
                <div class="mb-8 fade-in">
                    <div class="bg-green-50 border border-green-200 text-green-800 px-6 py-4 rounded-lg">
                        <div class="flex items-center">
                            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            {{ session('success') }}
                        </div>
                    </div>
                </div>
            @endif

            @if($cartItems->count() > 0)
                <div class="grid grid-cols-1 xl:grid-cols-3 gap-12 fade-in">
                    {{-- Cart Items --}}
                    <div class="xl:col-span-2">
                        <div class="elegant-card rounded-lg">
                            <div class="p-6 border-b border-gray-200">
                                <h2 class="text-2xl font-bold text-gray-900">Cart Items ({{ $cartItems->count() }})</h2>
                            </div>
                            
                            <div>
                                @foreach($cartItems as $item)
                                    <div class="cart-item p-6 flex items-center space-x-6" data-item-id="{{ $item->id }}">
                                        {{-- Vehicle Image --}}
                                        <div class="flex-shrink-0 w-32 h-24 bg-gray-100 rounded-lg overflow-hidden">
                                            @if(isset($item->product_details['images']) && count($item->product_details['images']) > 0)
                                                <img src="{{ $item->product_details['images'][0] }}" 
                                                     alt="{{ $item->product_details['make'] }} {{ $item->product_details['model'] }}" 
                                                     class="w-full h-full object-cover">
                                            @else
                                                <div class="w-full h-full flex items-center justify-center text-gray-400">
                                                    <svg class="w-10 h-10" fill="currentColor" viewBox="0 0 20 20">
                                                        <path fill-rule="evenodd" d="M4 3a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V5a2 2 0 00-2-2H4zm12 12H4l4-8 3 6 2-4 3 6z" clip-rule="evenodd"></path>
                                                    </svg>
                                                </div>
                                            @endif
                                        </div>
                                        
                                        {{-- Vehicle Details --}}
                                        <div class="flex-1 min-w-0">
                                            <h3 class="text-xl font-bold text-gray-900 mb-2">
                                                {{ $item->product_details['year'] ?? '' }} {{ $item->product_details['make'] ?? '' }} {{ $item->product_details['model'] ?? '' }}
                                            </h3>
                                            <div class="flex flex-wrap gap-2 mb-3">
                                                <span class="px-3 py-1 bg-gray-100 text-gray-700 text-sm rounded-full">{{ $item->product_details['body_type'] ?? 'Luxury' }}</span>
                                                <span class="px-3 py-1 bg-gray-100 text-gray-700 text-sm rounded-full">{{ $item->product_details['fuel_type'] ?? 'Premium' }}</span>
                                            </div>
                                            <p class="text-gray-600 text-sm">{{ $item->product_details['location'] ?? 'Colombo, Sri Lanka' }}</p>
                                            <div class="price-highlight text-2xl mt-3">
                                                ${{ number_format($item->product_details['price_numeric'] ?? 0, 0) }}
                                            </div>
                                        </div>
                                        
                                        {{-- Quantity Controls --}}
                                        <div class="flex items-center space-x-3">
                                            <button onclick="updateQuantity({{ $item->id }}, {{ $item->quantity - 1 }})" 
                                                    class="quantity-btn {{ $item->quantity <= 1 ? 'opacity-50 cursor-not-allowed' : '' }}"
                                                    {{ $item->quantity <= 1 ? 'disabled' : '' }}>
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4"></path>
                                                </svg>
                                            </button>
                                            
                                            <span class="w-8 text-center font-bold text-lg">{{ $item->quantity }}</span>
                                            
                                            <button onclick="updateQuantity({{ $item->id }}, {{ $item->quantity + 1 }})" 
                                                    class="quantity-btn {{ $item->quantity >= 10 ? 'opacity-50 cursor-not-allowed' : '' }}"
                                                    {{ $item->quantity >= 10 ? 'disabled' : '' }}>
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                                                </svg>
                                            </button>
                                        </div>
                                        
                                        {{-- Remove Button --}}
                                        <button onclick="removeItem({{ $item->id }})" class="remove-btn">
                                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                            </svg>
                                        </button>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                    
                    {{-- Order Summary --}}
                    <div class="xl:col-span-1">
                        <div class="elegant-card rounded-lg sticky top-24">
                            <div class="p-6 border-b border-gray-200">
                                <h2 class="text-2xl font-bold text-gray-900">Order Summary</h2>
                            </div>
                            
                            <div class="p-6 space-y-6">
                                <div class="space-y-4">
                                    <div class="flex justify-between items-center">
                                        <span class="text-gray-700 font-medium">Subtotal ({{ $cartItems->sum('quantity') }} items)</span>
                                        <span class="font-bold text-lg">${{ number_format($cartItems->sum(function($item) { return $item->quantity * ($item->product_details['price_numeric'] ?? 0); }), 0) }}</span>
                                    </div>
                                    
                                    <div class="flex justify-between items-center">
                                        <span class="text-gray-700 font-medium">Shipping</span>
                                        <span class="text-green-600 font-bold">Free</span>
                                    </div>
                                    
                                    <div class="flex justify-between items-center">
                                        <span class="text-gray-700 font-medium">Tax</span>
                                        <span class="text-gray-600">Calculated at checkout</span>
                                    </div>
                                </div>
                                
                                <hr class="border-gray-200">
                                
                                <div class="flex justify-between items-center text-xl">
                                    <span class="font-bold">Total</span>
                                    <span class="total-highlight text-2xl">${{ number_format($cartItems->sum(function($item) { return $item->quantity * ($item->product_details['price_numeric'] ?? 0); }), 0) }}</span>
                                </div>
                                
                                <div class="space-y-4">
                                    <a href="{{ route('checkout.index') }}" class="btn-primary w-full py-4 rounded-lg text-center block text-lg">
                                        Proceed to Checkout
                                    </a>
                                    
                                    <a href="{{ route('brands.index') }}" class="btn-secondary w-full py-3 rounded-lg text-center block">
                                        Continue Shopping
                                    </a>
                                </div>
                                
                                {{-- Security Badge --}}
                                <div class="bg-gray-50 rounded-lg p-4 text-center">
                                    <div class="flex items-center justify-center text-green-600 mb-2">
                                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.818-4.954A9.036 9.036 0 0121 12c0 5.4-3.9 9.9-9 11.1-5.1-1.2-9-5.7-9-11.1 0-1.78.524-3.436 1.424-4.954L12 2.5l7.576 4.546z"></path>
                                        </svg>
                                        <span class="font-semibold text-sm">Secure Checkout</span>
                                    </div>
                                    <p class="text-gray-600 text-xs">Your information is protected with industry-standard encryption</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                {{-- Additional Actions --}}
                <div class="mt-12 fade-in">
                    <div class="elegant-card rounded-lg p-6">
                        <div class="flex flex-col sm:flex-row justify-between items-center space-y-4 sm:space-y-0">
                            <div>
                                <h3 class="text-lg font-bold text-gray-900 mb-1">Need Help?</h3>
                                <p class="text-gray-600">Contact our luxury vehicle specialists</p>
                            </div>
                            <div class="flex space-x-4">
                                <a href="tel:+94762456050" class="btn-secondary px-6 py-3 rounded-lg flex items-center">
                                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
                                    </svg>
                                    Call Us
                                </a>
                                <button onclick="clearCart()" class="text-red-600 hover:text-red-700 px-6 py-3 border border-red-300 hover:border-red-400 rounded-lg transition-colors flex items-center">
                                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                    </svg>
                                    Clear Cart
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            @else
                {{-- Empty Cart --}}
                <div class="fade-in">
                    <div class="elegant-card rounded-lg">
                        <div class="empty-cart">
                            <svg class="empty-cart-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 3h2l.4 2M7 13h10l4-8H5.4m0 0L7 13m0 0l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path>
                            </svg>
                            <h2 class="text-2xl font-bold text-gray-900 mb-4">Your cart is empty</h2>
                            <p class="text-gray-600 mb-8 max-w-md mx-auto">Start browsing our luxury vehicles to add items to your cart.</p>
                            <a href="{{ route('brands.index') }}" class="btn-primary px-8 py-4 rounded-lg inline-block text-lg">
                                Browse Vehicles
                            </a>
                        </div>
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

    // Cart functionality
    function updateQuantity(itemId, newQuantity) {
        if (newQuantity < 1 || newQuantity > 10) return;
        
        fetch(`/cart/items/${itemId}`, {
            method: 'PATCH',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({ quantity: newQuantity })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                location.reload();
            } else {
                alert('Error updating quantity');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Error updating quantity');
        });
    }

    function removeItem(itemId) {
        if (!confirm('Are you sure you want to remove this item from your cart?')) {
            return;
        }
        
        fetch(`/cart/items/${itemId}`, {
            method: 'DELETE',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                location.reload();
            } else {
                alert('Error removing item');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Error removing item');
        });
    }

    function clearCart() {
        if (!confirm('Are you sure you want to clear your entire cart?')) {
            return;
        }
        
        fetch('/cart', {
            method: 'DELETE',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                location.reload();
            } else {
                alert('Error clearing cart');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Error clearing cart');
        });
    }
</script>
@endpush