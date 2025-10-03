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
        
        .wishlist-item {
            transition: all 0.3s ease;
            border-bottom: 1px solid #f3f4f6;
        }
        
        .wishlist-item:hover {
            background-color: #fafafa;
        }
        
        .wishlist-item:last-child {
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
        
        .btn-danger {
            background: white;
            color: #dc2626;
            border: 2px solid #dc2626;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        
        .btn-danger:hover {
            background: #dc2626;
            color: white;
            transform: translateY(-1px);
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
        
        .move-to-cart-btn {
            color: #D4AF37;
            padding: 8px;
            border-radius: 8px;
            transition: all 0.2s ease;
        }
        
        .move-to-cart-btn:hover {
            background-color: #fef3cd;
            color: #B8941F;
        }
        
        .price-highlight {
            color: #dc2626;
            font-weight: 800;
        }
        
        .empty-wishlist {
            text-align: center;
            padding: 4rem 2rem;
            color: #6b7280;
        }
        
        .empty-wishlist-icon {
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
        
        .wishlist-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 2rem;
        }
        
        @media (max-width: 768px) {
            .wishlist-grid {
                grid-template-columns: 1fr;
            }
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
                <span class="text-gray-900 font-medium">Wishlist</span>
            </nav>
        </div>
    </div>

    {{-- Main Content --}}
    <section class="bg-gray-50 py-16">
        <div class="container mx-auto px-6">
            {{-- Page Header --}}
            <div class="mb-12 fade-in">
                <h1 class="text-4xl font-bold text-gray-900 mb-2">My Wishlist</h1>
                <p class="text-gray-600">Your saved luxury vehicles</p>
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

            @if($wishlistItems->count() > 0)
                {{-- Wishlist Summary --}}
                <div class="mb-8 fade-in">
                    <div class="elegant-card rounded-lg p-6">
                        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center space-y-4 sm:space-y-0">
                            <div>
                                <h2 class="text-xl font-bold text-gray-900 mb-2">{{ $wishlistItems->count() }} {{ $wishlistItems->count() == 1 ? 'Vehicle' : 'Vehicles' }} Saved</h2>
                                <p class="text-gray-600">Total estimated value: <span class="font-bold text-lg">${{ number_format($wishlistItems->sum(function($item) { return $item->product_details['price_numeric'] ?? 0; }), 0) }}</span></p>
                            </div>
                            <div class="flex space-x-4">
                                <button onclick="moveAllToCart()" class="btn-secondary px-6 py-3 rounded-lg">
                                    Move All to Cart
                                </button>
                                <button onclick="clearWishlist()" class="btn-danger px-6 py-3 rounded-lg">
                                    Clear Wishlist
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Wishlist Items Grid --}}
                <div class="wishlist-grid fade-in">
                    @foreach($wishlistItems as $item)
                        <div class="elegant-card rounded-lg overflow-hidden" data-item-id="{{ $item->id }}">
                            {{-- Vehicle Image --}}
                            <div class="aspect-video bg-gray-100 relative overflow-hidden">
                                @if(isset($item->product_details['images']) && count($item->product_details['images']) > 0)
                                    <img src="{{ $item->product_details['images'][0] }}" 
                                         alt="{{ $item->product_details['make'] }} {{ $item->product_details['model'] }}" 
                                         class="w-full h-full object-cover">
                                @else
                                    <div class="w-full h-full flex items-center justify-center text-gray-400">
                                        <svg class="w-16 h-16" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M4 3a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V5a2 2 0 00-2-2H4zm12 12H4l4-8 3 6 2-4 3 6z" clip-rule="evenodd"></path>
                                        </svg>
                                    </div>
                                @endif
                                
                                {{-- Actions Overlay --}}
                                <div class="absolute top-4 right-4 flex space-x-2">
                                    <button onclick="moveToCart({{ $item->id }})" 
                                            class="move-to-cart-btn bg-white rounded-full p-2 shadow-lg" 
                                            title="Move to Cart">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4m0 0L7 13m0 0l-1.5 6M7 13l-1.5-6m0 0h12.5M17 13v6a2 2 0 01-2 2H9a2 2 0 01-2-2v-6m8 0V9a2 2 0 00-2-2H9a2 2 0 00-2 2v4.01"></path>
                                        </svg>
                                    </button>
                                    <button onclick="removeFromWishlist({{ $item->id }})" 
                                            class="remove-btn bg-white rounded-full p-2 shadow-lg" 
                                            title="Remove from Wishlist">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                        </svg>
                                    </button>
                                </div>
                            </div>

                            {{-- Vehicle Details --}}
                            <div class="p-6">
                                <h3 class="text-xl font-bold text-gray-900 mb-2">
                                    {{ $item->product_details['year'] ?? '' }} {{ $item->product_details['make'] ?? '' }} {{ $item->product_details['model'] ?? '' }}
                                </h3>
                                
                                <div class="flex flex-wrap gap-2 mb-3">
                                    <span class="px-3 py-1 bg-gray-100 text-gray-700 text-sm rounded-full">{{ $item->product_details['body_type'] ?? 'Luxury' }}</span>
                                    <span class="px-3 py-1 bg-gray-100 text-gray-700 text-sm rounded-full">{{ $item->product_details['fuel_type'] ?? 'Premium' }}</span>
                                </div>
                                
                                <p class="text-gray-600 text-sm mb-3">{{ $item->product_details['location'] ?? 'Colombo, Sri Lanka' }}</p>
                                
                                <div class="price-highlight text-2xl mb-4">
                                    ${{ number_format($item->product_details['price_numeric'] ?? 0, 0) }}
                                </div>
                                
                                <div class="flex space-x-2">
                                    <a href="{{ route('product.show', $item->product_id) }}" 
                                       class="btn-primary flex-1 py-3 rounded-lg text-center text-sm">
                                        View Details
                                    </a>
                                    <button onclick="moveToCart({{ $item->id }})" 
                                            class="btn-secondary px-4 py-3 rounded-lg text-sm">
                                        Add to Cart
                                    </button>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                {{-- Additional Actions --}}
                <div class="mt-12 fade-in">
                    <div class="elegant-card rounded-lg p-6">
                        <div class="flex flex-col sm:flex-row justify-between items-center space-y-4 sm:space-y-0">
                            <div>
                                <h3 class="text-lg font-bold text-gray-900 mb-1">Need Assistance?</h3>
                                <p class="text-gray-600">Our luxury vehicle specialists are here to help</p>
                            </div>
                            <div class="flex space-x-4">
                                <a href="tel:+94762456050" class="btn-secondary px-6 py-3 rounded-lg flex items-center">
                                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
                                    </svg>
                                    Call Us
                                </a>
                                <a href="{{ route('brands.index') }}" class="btn-primary px-6 py-3 rounded-lg flex items-center">
                                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                                    </svg>
                                    Browse More
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            @else
                {{-- Empty Wishlist --}}
                <div class="fade-in">
                    <div class="elegant-card rounded-lg">
                        <div class="empty-wishlist">
                            <svg class="empty-wishlist-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>
                            </svg>
                            <h2 class="text-2xl font-bold text-gray-900 mb-4">Your wishlist is empty</h2>
                            <p class="text-gray-600 mb-8 max-w-md mx-auto">Start browsing our luxury vehicles to save your favorites for later.</p>
                            <a href="{{ route('brands.index') }}" class="btn-primary px-8 py-4 rounded-lg inline-block text-lg">
                                Explore Vehicles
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

    // Wishlist functionality
    function moveToCart(itemId) {
        fetch(`/wishlist/${itemId}/move-to-cart`, {
            method: 'POST',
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
                alert('Error moving item to cart');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Error moving item to cart');
        });
    }

    function removeFromWishlist(itemId) {
        if (!confirm('Are you sure you want to remove this item from your wishlist?')) {
            return;
        }
        
        fetch(`/wishlist/items/${itemId}`, {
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
                alert('Error removing item from wishlist');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Error removing item from wishlist');
        });
    }

    function moveAllToCart() {
        if (!confirm('Are you sure you want to move all items to your cart?')) {
            return;
        }
        
        // Implementation for moving all items to cart
        alert('Move all to cart functionality will be implemented');
    }

    function clearWishlist() {
        if (!confirm('Are you sure you want to clear your entire wishlist?')) {
            return;
        }
        
        // Implementation for clearing wishlist
        alert('Clear wishlist functionality will be implemented');
    }
</script>
@endpush
