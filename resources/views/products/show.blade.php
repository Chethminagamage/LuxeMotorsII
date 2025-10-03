@extends('layouts.customer')

@push('head')
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @livewireStyles
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600;700;800;900&display=swap');
        
        * {
            font-family: 'Montserrat', sans-serif;
        }
        
        .hero-gradient {
            background: linear-gradient(135deg, #1a1a1a 0%, #2a2a2a 100%);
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
        
        .stat-box {
            background: #f9fafb;
            border: 1px solid #e5e7eb;
            transition: all 0.2s ease;
        }
        
        .stat-box:hover {
            background: #f3f4f6;
            border-color: #D4AF37;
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
        
        .price-display {
            background: #dc2626;
            color: white;
            font-weight: 800;
            padding: 8px 20px;
            border-radius: 6px;
            display: inline-block;
        }
        
        .gallery-thumb {
            border: 2px solid transparent;
            transition: all 0.2s ease;
            cursor: pointer;
        }
        
        .gallery-thumb:hover {
            border-color: #D4AF37;
        }
        
        .gallery-thumb.active {
            border-color: #D4AF37;
            box-shadow: 0 0 0 1px #D4AF37;
        }
        
        .spec-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 12px 0;
            border-bottom: 1px solid #f3f4f6;
        }
        
        .spec-row:last-child {
            border-bottom: none;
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
        
        .breadcrumb-bar {
            background: #f8f9fa;
            border-bottom: 1px solid #e9ecef;
        }
        
        @media (max-width: 768px) {
            .hero-section h1 {
                font-size: 1.875rem;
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
                <a href="{{ route('brands.index') }}" class="hover:text-gray-900 transition-colors">Brands</a>
                <span>/</span>
                <a href="{{ route('brands.show', strtolower(str_replace(' ', '-', $product->brand ?? 'luxury'))) }}" class="hover:text-gray-900 transition-colors">{{ $product->brand ?? 'Brand' }}</a>
                <span>/</span>
                <span class="text-gray-900 font-medium">{{ $product->model ?? 'Vehicle' }}</span>
            </nav>
        </div>
    </div>

    {{-- Hero Section --}}
    <section class="hero-gradient py-8">
        <div class="container mx-auto px-6">
            <div class="fade-in text-center">
                <p class="text-lg text-gray-300">
                    Vehicle Details
                </p>
            </div>
        </div>
    </section>

    {{-- Main Content --}}
    <section class="bg-gray-50 py-16">
        <div class="container mx-auto px-6">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">
                {{-- Image Gallery --}}
                <div class="fade-in">
                    {{-- Main Image --}}
                    <div class="elegant-card rounded-lg overflow-hidden mb-6">
                        <div class="aspect-video bg-gray-100 relative">
                            @if($product->images && count($product->images) > 0)
                                <img id="mainImage" src="{{ asset('storage/' . $product->images[0]) }}" 
                                     alt="{{ ($product->year ?? '') }} {{ ($product->brand ?? '') }} {{ ($product->model ?? '') }}" 
                                     class="w-full h-full object-cover">
                            @else
                                <div class="flex items-center justify-center h-full">
                                    <div class="text-center text-gray-400">
                                        <svg class="w-16 h-16 mx-auto mb-2" fill="currentColor" viewBox="0 0 24 24">
                                            <path d="M19 7h-3V6a4 4 0 0 0-8 0v1H5a1 1 0 0 0-1 1v11a3 3 0 0 0 3 3h10a3 3 0 0 0 3-3V8a1 1 0 0 0-1-1zM10 6a2 2 0 0 1 4 0v1h-4V6zm8 13a1 1 0 0 1-1 1H7a1 1 0 0 1-1-1V9h2v1a1 1 0 0 0 2 0V9h4v1a1 1 0 0 0 2 0V9h2v10z"/>
                                        </svg>
                                        <p class="text-sm">Premium Vehicle</p>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>

                    {{-- Thumbnails --}}
                    @if($product->images && count($product->images) > 1)
                    <div class="grid grid-cols-4 gap-4">
                        @foreach(array_slice($product->images, 0, 4) as $index => $image)
                            <div class="gallery-thumb rounded-lg overflow-hidden {{ $index === 0 ? 'active' : '' }}" 
                                 onclick="changeMainImage('{{ asset('storage/' . $image) }}', this)">
                                <img src="{{ asset('storage/' . $image) }}" 
                                     alt="View {{ $index + 1 }}" 
                                     class="w-full aspect-square object-cover">
                            </div>
                        @endforeach
                    </div>
                    @endif
                </div>

                {{-- Vehicle Information --}}
                <div class="fade-in">
                    {{-- Vehicle Title & Price --}}
                    <div class="mb-8">
                        <h1 class="text-3xl md:text-4xl font-bold text-gray-900 mb-2">
                            {{ ($product->year ?? '') }} {{ ($product->brand ?? '') }} {{ ($product->model ?? '') }}
                        </h1>
                        <div class="price-display text-3xl mb-4">
                            ${{ number_format($product->price ?? 0, 0) }}
                        </div>
                        <p class="text-gray-600">{{ $product->location ?? 'Colombo, Sri Lanka' }}</p>
                    </div>

                    {{-- Quick Stats --}}
                    <div class="grid grid-cols-2 gap-4 mb-8">
                        <div class="stat-box rounded-lg p-6 text-center">
                            <div class="text-2xl font-bold text-gray-900">{{ number_format($product->mileage ?? 0) }}</div>
                            <div class="text-sm text-gray-600 uppercase tracking-wide font-medium">Kilometers</div>
                        </div>
                        <div class="stat-box rounded-lg p-6 text-center">
                            <div class="text-2xl font-bold text-gray-900">{{ $product->engine ?? '4.0L V8' }}</div>
                            <div class="text-sm text-gray-600 uppercase tracking-wide font-medium">Engine</div>
                        </div>
                        <div class="stat-box rounded-lg p-6 text-center">
                            <div class="text-2xl font-bold text-gray-900">{{ ucfirst($product->fuel_type ?? 'Petrol') }}</div>
                            <div class="text-sm text-gray-600 uppercase tracking-wide font-medium">Fuel Type</div>
                        </div>
                        <div class="stat-box rounded-lg p-6 text-center">
                            <div class="text-2xl font-bold text-gray-900">{{ ucfirst($product->gearbox ?? 'Automatic') }}</div>
                            <div class="text-sm text-gray-600 uppercase tracking-wide font-medium">Transmission</div>
                        </div>
                    </div>

                    {{-- Additional Info --}}
                    @if($product->drive ?? false)
                    <div class="mb-8">
                        <div class="stat-box rounded-lg p-4">
                            <div class="text-center">
                                <span class="text-sm text-gray-600 font-medium">Drive:</span>
                                <span class="text-lg font-bold text-gray-900 ml-2">{{ strtoupper($product->drive) }}</span>
                            </div>
                        </div>
                    </div>
                    @endif

                    {{-- Vehicle Details --}}
                    <div class="elegant-card rounded-lg p-6 mb-8">
                        <h3 class="text-xl font-bold text-gray-900 mb-6">Vehicle Specifications</h3>
                        <div>
                            <div class="spec-row">
                                <span class="font-medium text-gray-700">Brand</span>
                                <span class="font-semibold text-gray-900">{{ $product->brand ?? 'Luxury Brand' }}</span>
                            </div>
                            <div class="spec-row">
                                <span class="font-medium text-gray-700">Model</span>
                                <span class="font-semibold text-gray-900">{{ $product->model ?? 'Premium Model' }}</span>
                            </div>
                            <div class="spec-row">
                                <span class="font-medium text-gray-700">Year</span>
                                <span class="font-semibold text-gray-900">{{ $product->year ?? 'Latest' }}</span>
                            </div>
                            <div class="spec-row">
                                <span class="font-medium text-gray-700">Color</span>
                                <span class="font-semibold text-gray-900">{{ ucfirst($product->color ?? 'Premium') }}</span>
                            </div>
                            <div class="spec-row">
                                <span class="font-medium text-gray-700">Body Type</span>
                                <span class="font-semibold text-gray-900">{{ ucfirst($product->body_type ?? 'Luxury') }}</span>
                            </div>
                            <div class="spec-row">
                                <span class="font-medium text-gray-700">Doors</span>
                                <span class="font-semibold text-gray-900">{{ $product->doors ?? '4' }}</span>
                            </div>
                            <div class="spec-row">
                                <span class="font-medium text-gray-700">Seats</span>
                                <span class="font-semibold text-gray-900">{{ $product->seats ?? '5' }}</span>
                            </div>
                            <div class="spec-row">
                                <span class="font-medium text-gray-700">Location</span>
                                <span class="font-semibold text-gray-900">{{ $product->location ?? 'Colombo, Sri Lanka' }}</span>
                            </div>
                        </div>
                    </div>

                    {{-- Action Buttons --}}
                    @auth
                        <div class="space-y-4">
                            <livewire:cart.add-to-cart :productId="$product->_id" />
                            <livewire:wishlist.add-to-wishlist :productId="$product->_id" />
                        </div>
                    @else
                        <div class="elegant-card rounded-lg p-6 text-center">
                            <h4 class="text-lg font-semibold text-gray-900 mb-4">Interested in this vehicle?</h4>
                            <div class="space-y-3">
                                <a href="{{ route('login') }}" class="btn-primary w-full py-3 rounded-lg text-center block">
                                    Login to Purchase
                                </a>
                                <a href="{{ route('register') }}" class="btn-secondary w-full py-3 rounded-lg text-center block">
                                    Create Account
                                </a>
                            </div>
                        </div>
                    @endauth
                </div>
            </div>

            {{-- Vehicle Description --}}
            @if($product->description)
            <div class="mt-16 fade-in">
                <div class="elegant-card rounded-lg p-8">
                    <h3 class="text-2xl font-bold text-gray-900 mb-6">About This Vehicle</h3>
                    <div class="prose prose-gray max-w-none">
                        <p class="text-gray-700 leading-relaxed text-lg">{{ $product->description }}</p>
                    </div>
                </div>
            </div>
            @endif

            {{-- Contact Information --}}
            <div class="mt-12 fade-in">
                <div class="elegant-card rounded-lg p-8 text-center">
                    <h4 class="text-xl font-bold text-gray-900 mb-6">Need More Information?</h4>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 max-w-md mx-auto">
                        <a href="tel:+94762456050" class="btn-secondary py-3 px-6 rounded-lg text-center flex items-center justify-center">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                            </svg>
                            Call Now
                        </a>
                        <a href="mailto:info@luxemotors.com" class="btn-secondary py-3 px-6 rounded-lg text-center flex items-center justify-center">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                            </svg>
                            Email Us
                        </a>
                    </div>
                </div>
            </div>

            {{-- Related Vehicles --}}
            @if(isset($relatedProducts) && $relatedProducts->count() > 0)
            <div class="mt-16 fade-in">
                <div class="text-center mb-12">
                    <h3 class="text-3xl font-bold text-gray-900 mb-4">You Might Also Like</h3>
                    <p class="text-gray-600 max-w-2xl mx-auto">Discover more luxury vehicles from our premium collection</p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                    @foreach($relatedProducts->take(3) as $relatedProduct)
                        <div class="elegant-card rounded-lg overflow-hidden">
                            <div class="aspect-video bg-gray-100">
                                @if($relatedProduct->images && count($relatedProduct->images) > 0)
                                    <img src="{{ asset('storage/' . $relatedProduct->images[0]) }}" 
                                         alt="{{ ($relatedProduct->year ?? '') }} {{ ($relatedProduct->brand ?? '') }} {{ ($relatedProduct->model ?? '') }}" 
                                         class="w-full h-full object-cover">
                                @endif
                            </div>
                            <div class="p-6">
                                <h4 class="text-xl font-semibold text-gray-900 mb-2">
                                    {{ ($relatedProduct->year ?? '') }} {{ ($relatedProduct->brand ?? '') }} {{ ($relatedProduct->model ?? '') }}
                                </h4>
                                <div class="price-display text-lg mb-4">
                                    ${{ number_format($relatedProduct->price ?? 0, 0) }}
                                </div>
                                <a href="{{ route('product.show', $relatedProduct->_id) }}" 
                                   class="btn-primary w-full py-3 rounded-lg text-center block">
                                    View Details
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
            @endif
        </div>
    </section>
@endsection

@push('scripts')
    @livewireScripts
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Smooth fade in animations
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

        // Gallery image switching
        function changeMainImage(imageSrc, thumbnail) {
            document.getElementById('mainImage').src = imageSrc;
            
            // Update active states
            document.querySelectorAll('.gallery-thumb').forEach(thumb => {
                thumb.classList.remove('active');
            });
            thumbnail.classList.add('active');
        }
    </script>
@endpush