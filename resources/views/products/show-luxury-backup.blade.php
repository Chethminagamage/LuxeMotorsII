@extends('layouts.customer')

@push('head')
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @livewireStyles
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600;700;800;900&display=swap');
        
        * {
            font-family: 'Montserrat', sans-serif;
        }
        
        .luxury-gradient {
            background: linear-gradient(135deg, #1a1a1a 0%, #2a2a2a 50%, #1a1a1a 100%);
        }
        
        .hero-section {
            background: linear-gradient(135deg, #D4AF37 0%, #B8941F 100%);
        }
        
        .glass-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(15px);
            border: 1px solid rgba(212, 175, 55, 0.2);
        }
        
        .luxury-card {
            background: linear-gradient(145deg, #ffffff 0%, #f9f9f9 100%);
            border: 1px solid rgba(212, 175, 55, 0.1);
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
        }
        
        .image-gallery {
            transition: all 0.4s cubic-bezier(0.25, 0.46, 0.45, 0.94);
        }
        
        .image-gallery:hover {
            transform: scale(1.02);
        }
        
        .stat-card {
            background: linear-gradient(145deg, #ffffff 0%, #f8f9fa 100%);
            border: 2px solid transparent;
            background-clip: padding-box;
            transition: all 0.3s ease;
        }
        
        .stat-card:hover {
            border-color: #D4AF37;
            transform: translateY(-3px);
            box-shadow: 0 15px 35px rgba(212, 175, 55, 0.2);
        }
        
        .btn-luxury {
            background: linear-gradient(135deg, #D4AF37 0%, #B8941F 100%);
            color: #1a1a1a;
            font-weight: 700;
            transition: all 0.3s ease;
        }
        
        .btn-luxury:hover {
            background: linear-gradient(135deg, #B8941F 0%, #D4AF37 100%);
            transform: translateY(-2px);
            box-shadow: 0 15px 35px rgba(212, 175, 55, 0.4);
        }
        
        .btn-secondary {
            background: linear-gradient(145deg, #f8f9fa 0%, #e9ecef 100%);
            border: 2px solid #D4AF37;
            color: #1a1a1a;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        
        .btn-secondary:hover {
            background: linear-gradient(145deg, #D4AF37 0%, #B8941F 100%);
            color: white;
            transform: translateY(-2px);
        }
        
        .price-tag {
            background: linear-gradient(135deg, #dc2626 0%, #b91c1c 100%);
            color: white;
            padding: 8px 16px;
            border-radius: 8px;
            font-weight: 800;
            font-size: 1.5rem;
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.3);
        }
        
        .fade-in {
            opacity: 0;
            transform: translateY(30px);
            transition: opacity 0.6s ease, transform 0.6s ease;
        }
        
        .fade-in.visible {
            opacity: 1;
            transform: translateY(0);
        }
        
        .luxury-detail-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
        }
        
        .detail-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0.75rem 0;
            border-bottom: 1px solid rgba(212, 175, 55, 0.1);
        }
        
        .gallery-thumbnail {
            transition: all 0.3s ease;
            border: 3px solid transparent;
        }
        
        .gallery-thumbnail:hover {
            border-color: #D4AF37;
            transform: scale(1.05);
        }
        
        .gallery-thumbnail.active {
            border-color: #D4AF37;
            box-shadow: 0 0 20px rgba(212, 175, 55, 0.4);
        }
        
        @media (max-width: 768px) {
            .hero-section h1 {
                font-size: 2rem;
            }
            
            .luxury-detail-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
@endpush

@section('content')
    {{-- Breadcrumb Bar --}}
    <div class="luxury-gradient py-3">
        <div class="container mx-auto px-6">
            <nav class="flex items-center space-x-2 text-sm text-yellow-100">
                <a href="{{ route('home') }}" class="hover:text-white transition-colors">Home</a>
                <span>/</span>
                <a href="{{ route('brands.index') }}" class="hover:text-white transition-colors">Brands</a>
                <span>/</span>
                <a href="{{ route('brands.show', strtolower(str_replace(' ', '-', $product->brand ?? 'luxury'))) }}" class="hover:text-white transition-colors">{{ $product->brand ?? 'Brand' }}</a>
                <span>/</span>
                <span class="text-white font-medium">{{ $product->model ?? 'Vehicle' }}</span>
            </nav>
        </div>
    </div>

    {{-- Hero Section --}}
    <section class="hero-section py-12">
        <div class="container mx-auto px-6 text-center">
            <div class="fade-in">
                <h1 class="text-3xl md:text-4xl lg:text-5xl font-black mb-4 text-white">
                    {{ ($product->year ?? '') }} <span class="text-gray-900">{{ ($product->brand ?? '') }}</span> {{ ($product->model ?? '') }}
                </h1>
                <p class="text-lg md:text-xl text-white/90 font-light">
                    {{ $product->location ?? 'Colombo, Sri Lanka' }} • Premium Luxury Vehicle
                </p>
                <div class="mt-6 inline-block price-tag">
                    ${{ number_format($product->price ?? 0, 0) }}
                </div>
            </div>
        </div>
    </section>

    {{-- Main Content --}}
    <section class="bg-gray-50 py-16">
        <div class="container mx-auto px-6">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">
                {{-- Image Gallery --}}
                <div class="space-y-6 fade-in">
                    {{-- Main Image --}}
                    <div class="luxury-card rounded-2xl overflow-hidden">
                        <div class="aspect-video bg-gradient-to-br from-gray-100 to-gray-200 relative overflow-hidden">
                            @if($product->images && count($product->images) > 0)
                                <img id="mainImage" src="{{ asset('storage/' . $product->images[0]) }}" 
                                     alt="{{ ($product->year ?? '') }} {{ ($product->brand ?? '') }} {{ ($product->model ?? '') }}" 
                                     class="w-full h-full object-cover image-gallery">
                            @else
                                <div class="flex items-center justify-center h-full">
                                    <div class="text-center">
                                        <svg class="w-24 h-24 text-gray-400 mx-auto mb-4" fill="currentColor" viewBox="0 0 24 24">
                                            <path d="M19 7h-3V6a4 4 0 0 0-8 0v1H5a1 1 0 0 0-1 1v11a3 3 0 0 0 3 3h10a3 3 0 0 0 3-3V8a1 1 0 0 0-1-1zM10 6a2 2 0 0 1 4 0v1h-4V6zm8 13a1 1 0 0 1-1 1H7a1 1 0 0 1-1-1V9h2v1a1 1 0 0 0 2 0V9h4v1a1 1 0 0 0 2 0V9h2v10z"/>
                                        </svg>
                                        <p class="text-gray-500 font-medium">Premium Vehicle Image</p>
                                    </div>
                                </div>
                            @endif
                            
                            {{-- Status Badge --}}
                            <div class="absolute top-6 right-6">
                                <span class="bg-green-500 text-white px-4 py-2 rounded-full text-sm font-bold shadow-lg">
                                    Available Now
                                </span>
                            </div>
                        </div>
                    </div>

                    {{-- Thumbnail Gallery --}}
                    @if($product->images && count($product->images) > 1)
                    <div class="grid grid-cols-4 gap-4">
                        @foreach(array_slice($product->images, 0, 4) as $index => $image)
                            <div class="gallery-thumbnail rounded-lg overflow-hidden cursor-pointer {{ $index === 0 ? 'active' : '' }}" 
                                 onclick="changeMainImage('{{ asset('storage/' . $image) }}', this)">
                                <img src="{{ asset('storage/' . $image) }}" 
                                     alt="Gallery image {{ $index + 1 }}" 
                                     class="w-full aspect-square object-cover">
                            </div>
                        @endforeach
                    </div>
                    @endif

                    {{-- Additional Gallery Images --}}
                    @if($product->gallery_images && is_array($product->gallery_images) && count($product->gallery_images) > 0)
                    <div class="luxury-card rounded-2xl p-6">
                        <h3 class="text-xl font-bold text-gray-900 mb-4">More Views</h3>
                        <div class="grid grid-cols-4 gap-4">
                            @foreach(array_slice($product->gallery_images, 0, 8) as $image)
                                <div class="gallery-thumbnail rounded-lg overflow-hidden cursor-pointer" 
                                     onclick="changeMainImage('{{ asset('storage/' . $image) }}', this)">
                                    <img src="{{ asset('storage/' . $image) }}" 
                                         alt="Gallery image" 
                                         class="w-full aspect-square object-cover">
                                </div>
                            @endforeach
                        </div>
                    </div>
                    @endif
                </div>

                {{-- Vehicle Information --}}
                <div class="space-y-8 fade-in">
                    {{-- Quick Stats --}}
                    <div class="grid grid-cols-2 gap-4">
                        <div class="stat-card rounded-2xl p-6 text-center">
                            <div class="text-3xl font-black text-gray-900 mb-1">{{ number_format($product->mileage ?? 0) }}</div>
                            <div class="text-sm font-semibold text-gray-600 uppercase tracking-wide">Kilometers</div>
                        </div>
                        <div class="stat-card rounded-2xl p-6 text-center">
                            <div class="text-3xl font-black text-gray-900 mb-1">{{ $product->engine ?? '4.0L V8' }}</div>
                            <div class="text-sm font-semibold text-gray-600 uppercase tracking-wide">Engine</div>
                        </div>
                        <div class="stat-card rounded-2xl p-6 text-center">
                            <div class="text-3xl font-black text-gray-900 mb-1">{{ ucfirst($product->fuel_type ?? 'Petrol') }}</div>
                            <div class="text-sm font-semibold text-gray-600 uppercase tracking-wide">Fuel Type</div>
                        </div>
                        <div class="stat-card rounded-2xl p-6 text-center">
                            <div class="text-3xl font-black text-gray-900 mb-1">{{ ucfirst($product->gearbox ?? 'Automatic') }}</div>
                            <div class="text-sm font-semibold text-gray-600 uppercase tracking-wide">Transmission</div>
                        </div>
                    </div>

                    {{-- Vehicle Details --}}
                    <div class="luxury-card rounded-2xl p-8">
                        <h3 class="text-2xl font-bold text-gray-900 mb-6">Vehicle Specifications</h3>
                        <div class="space-y-1">
                            <div class="detail-item">
                                <span class="font-semibold text-gray-700">Brand:</span>
                                <span class="font-bold text-gray-900">{{ $product->brand ?? 'Luxury Brand' }}</span>
                            </div>
                            <div class="detail-item">
                                <span class="font-semibold text-gray-700">Model:</span>
                                <span class="font-bold text-gray-900">{{ $product->model ?? 'Premium Model' }}</span>
                            </div>
                            <div class="detail-item">
                                <span class="font-semibold text-gray-700">Year:</span>
                                <span class="font-bold text-gray-900">{{ $product->year ?? 'Latest' }}</span>
                            </div>
                            <div class="detail-item">
                                <span class="font-semibold text-gray-700">Color:</span>
                                <span class="font-bold text-gray-900">{{ ucfirst($product->color ?? 'Premium') }}</span>
                            </div>
                            <div class="detail-item">
                                <span class="font-semibold text-gray-700">Body Type:</span>
                                <span class="font-bold text-gray-900">{{ ucfirst($product->body_type ?? 'Luxury') }}</span>
                            </div>
                            <div class="detail-item">
                                <span class="font-semibold text-gray-700">Doors:</span>
                                <span class="font-bold text-gray-900">{{ $product->doors ?? '4' }}</span>
                            </div>
                            <div class="detail-item">
                                <span class="font-semibold text-gray-700">Seats:</span>
                                <span class="font-bold text-gray-900">{{ $product->seats ?? '5' }}</span>
                            </div>
                            <div class="detail-item">
                                <span class="font-semibold text-gray-700">Location:</span>
                                <span class="font-bold text-gray-900">{{ $product->location ?? 'Colombo, Sri Lanka' }}</span>
                            </div>
                        </div>
                    </div>

                    {{-- Action Buttons --}}
                    <div class="space-y-4">
                        @auth
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <livewire:cart.add-to-cart :productId="$product->_id" />
                                <livewire:wishlist.add-to-wishlist :productId="$product->_id" />
                            </div>
                        @else
                            <div class="glass-card rounded-2xl p-6 text-center">
                                <h4 class="text-lg font-bold text-gray-900 mb-4">Interested in this vehicle?</h4>
                                <div class="space-y-3">
                                    <a href="{{ route('login') }}" class="btn-luxury w-full py-3 rounded-xl text-center block transition-all duration-300">
                                        Login to Purchase
                                    </a>
                                    <a href="{{ route('register') }}" class="btn-secondary w-full py-3 rounded-xl text-center block transition-all duration-300">
                                        Create Account
                                    </a>
                                </div>
                            </div>
                        @endauth

                        {{-- Contact Options --}}
                        <div class="glass-card rounded-2xl p-6">
                            <h4 class="text-lg font-bold text-gray-900 mb-4">Need More Information?</h4>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                <a href="tel:+94762456050" class="btn-secondary py-3 px-4 rounded-xl text-center transition-all duration-300 flex items-center justify-center">
                                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                                    </svg>
                                    Call Us
                                </a>
                                <a href="mailto:info@luxemotors.com" class="btn-secondary py-3 px-4 rounded-xl text-center transition-all duration-300 flex items-center justify-center">
                                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                    </svg>
                                    Email
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Vehicle Description --}}
            @if($product->description)
            <div class="mt-16 fade-in">
                <div class="luxury-card rounded-2xl p-8">
                    <h3 class="text-2xl font-bold text-gray-900 mb-6">About This Vehicle</h3>
                    <div class="prose prose-gray max-w-none">
                        <p class="text-gray-700 leading-relaxed text-lg">{{ $product->description }}</p>
                    </div>
                </div>
            </div>
            @endif

            {{-- Related Vehicles --}}
            @if(isset($relatedProducts) && $relatedProducts->count() > 0)
            <div class="mt-16 fade-in">
                <div class="text-center mb-12">
                    <h3 class="text-3xl font-bold text-gray-900 mb-4">You Might Also Like</h3>
                    <p class="text-gray-600 max-w-2xl mx-auto">Discover more luxury vehicles from our premium collection</p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                    @foreach($relatedProducts->take(3) as $relatedProduct)
                        <div class="luxury-card rounded-2xl overflow-hidden hover:transform hover:scale-105 transition-all duration-300">
                            <div class="aspect-video bg-gradient-to-br from-gray-200 to-gray-300 relative overflow-hidden">
                                @if($relatedProduct->images && count($relatedProduct->images) > 0)
                                    <img src="{{ asset('storage/' . $relatedProduct->images[0]) }}" 
                                         alt="{{ ($relatedProduct->year ?? '') }} {{ ($relatedProduct->brand ?? '') }} {{ ($relatedProduct->model ?? '') }}" 
                                         class="w-full h-full object-cover">
                                @endif
                            </div>
                            <div class="p-6">
                                <h4 class="text-xl font-bold text-gray-900 mb-2">
                                    {{ ($relatedProduct->year ?? '') }} {{ ($relatedProduct->brand ?? '') }} {{ ($relatedProduct->model ?? '') }}
                                </h4>
                                <div class="price-tag inline-block text-lg mb-4">
                                    ${{ number_format($relatedProduct->price ?? 0, 0) }}
                                </div>
                                <a href="{{ route('product.show', $relatedProduct->_id) }}" 
                                   class="btn-luxury w-full py-3 rounded-xl text-center block transition-all duration-300">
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
                rootMargin: '0px 0px -50px 0px'
            });

            fadeElements.forEach(element => {
                observer.observe(element);
            });

            // Initial load animation
            setTimeout(() => {
                fadeElements.forEach(el => el.classList.add('visible'));
            }, 200);
        });

        // Gallery functionality
        function changeMainImage(imageSrc, thumbnail) {
            document.getElementById('mainImage').src = imageSrc;
            
            // Update active thumbnail
            document.querySelectorAll('.gallery-thumbnail').forEach(thumb => {
                thumb.classList.remove('active');
            });
            thumbnail.classList.add('active');
        }
    </script>
@endpush