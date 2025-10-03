@extends('layouts.customer')

@push('head')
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
        
        .fade-in {
            opacity: 0;
            transform: translateY(20px);
            transition: opacity 0.4s ease, transform 0.4s ease;
        }
        
        .fade-in.visible {
            opacity: 1;
            transform: translateY(0);
        }
        
        .vehicle-card {
            transition: all 0.3s cubic-bezier(0.25, 0.46, 0.45, 0.94);
        }
        
        .vehicle-card:hover {
            transform: translateY(-8px) scale(1.02);
            box-shadow: 0 25px 50px rgba(212, 175, 55, 0.15);
        }
        
        .filter-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(212, 175, 55, 0.2);
        }
        
        .btn-luxury {
            background: linear-gradient(135deg, #D4AF37 0%, #B8941F 100%);
            color: #1a1a1a;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        
        .btn-luxury:hover {
            background: linear-gradient(135deg, #B8941F 0%, #D4AF37 100%);
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(212, 175, 55, 0.3);
        }
        
        .input-luxury:focus {
            border-color: #D4AF37;
            ring-color: #D4AF37;
            box-shadow: 0 0 0 3px rgba(212, 175, 55, 0.1);
        }
    </style>
@endpush

@section('content')
    {{-- Notice Bar --}}
    <div class="luxury-gradient text-center py-3">
        <p class="text-sm text-yellow-100 tracking-wide font-medium">{{ $brandName }} LUXURY COLLECTION</p>
    </div>

    {{-- Hero Section --}}
    <section class="hero-section py-20">
        <div class="container mx-auto px-6 text-center">
            <div class="fade-in">
                {{-- Breadcrumb --}}
                <nav class="mb-8">
                    <div class="flex items-center justify-center space-x-2 text-sm text-white/80">
                        <a href="{{ route('home') }}" class="hover:text-white transition-colors">Home</a>
                        <span>/</span>
                        <a href="{{ route('brands.index') }}" class="hover:text-white transition-colors">Brands</a>
                        <span>/</span>
                        <span class="text-white font-medium">{{ $brandName }}</span>
                    </div>
                </nav>

                <h1 class="text-4xl md:text-5xl lg:text-6xl font-black mb-6 text-white">
                    {{ $brandName }} <span class="text-gray-900">VEHICLES</span>
                </h1>
                <p class="text-lg md:text-xl text-white/90 font-light max-w-3xl mx-auto">
                    Explore our exclusive collection of {{ $brandName }} luxury vehicles
                </p>
            </div>
        </div>
    </section>

    {{-- Main Content --}}
    <section class="bg-gray-50 py-16">
        <div class="container mx-auto px-6">
            {{-- Filters Card --}}
            <div class="filter-card rounded-2xl shadow-xl p-8 mb-12 fade-in">
                <form method="GET" action="{{ route('brands.show', strtolower(str_replace(' ', '-', $brandName))) }}" class="space-y-6">
                    <h3 class="text-2xl font-bold text-gray-900 mb-6 text-center">Refine Your Search</h3>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 xl:grid-cols-5 gap-6">
                        {{-- Year Filter --}}
                        <div>
                            <label for="year" class="block text-sm font-semibold text-gray-700 mb-2">Year</label>
                            <select name="year" id="year" class="input-luxury w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none transition-all">
                                <option value="">Any Year</option>
                                @foreach($years as $year)
                                    <option value="{{ $year }}" {{ request('year') == $year ? 'selected' : '' }}>
                                        {{ $year }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Price Range --}}
                        <div>
                            <label for="price_min" class="block text-sm font-semibold text-gray-700 mb-2">Min Price</label>
                            <input type="number" name="price_min" id="price_min" placeholder="Min Price" value="{{ request('price_min') }}" 
                                   class="input-luxury w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none transition-all">
                        </div>

                        <div>
                            <label for="price_max" class="block text-sm font-semibold text-gray-700 mb-2">Max Price</label>
                            <input type="number" name="price_max" id="price_max" placeholder="Max Price" value="{{ request('price_max') }}" 
                                   class="input-luxury w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none transition-all">
                        </div>

                        {{-- Fuel Type --}}
                        <div>
                            <label for="fuel_type" class="block text-sm font-semibold text-gray-700 mb-2">Fuel Type</label>
                            <select name="fuel_type" id="fuel_type" class="input-luxury w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none transition-all">
                                <option value="">Any Fuel Type</option>
                                @foreach($fuelTypes as $fuelType)
                                    <option value="{{ $fuelType }}" {{ request('fuel_type') == $fuelType ? 'selected' : '' }}>
                                        {{ ucfirst($fuelType) }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Body Type --}}
                        <div>
                            <label for="body_type" class="block text-sm font-semibold text-gray-700 mb-2">Body Type</label>
                            <select name="body_type" id="body_type" class="input-luxury w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none transition-all">
                                <option value="">Any Body Type</option>
                                @foreach($bodyTypes as $bodyType)
                                    <option value="{{ $bodyType }}" {{ request('body_type') == $bodyType ? 'selected' : '' }}>
                                        {{ ucfirst($bodyType) }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    {{-- Action Buttons --}}
                    <div class="flex justify-center space-x-4 pt-4">
                        <button type="submit" class="btn-luxury px-8 py-3 rounded-lg font-semibold transition-all duration-300">
                            Apply Filters
                        </button>
                        <a href="{{ route('brands.show', strtolower(str_replace(' ', '-', $brandName))) }}" 
                           class="bg-gray-200 hover:bg-gray-300 text-gray-700 px-8 py-3 rounded-lg font-semibold transition-colors">
                            Clear Filters
                        </a>
                    </div>
                </form>
            </div>

            {{-- Results Summary --}}
            <div class="flex justify-between items-center mb-8 fade-in">
                <div>
                    <h2 class="text-2xl font-bold text-gray-900">Available Vehicles</h2>
                    <p class="text-gray-600">Showing {{ $products->count() }} of {{ $products->count() }} vehicles</p>
                </div>
                
                <div class="flex items-center space-x-4">
                    <label for="sort" class="text-sm font-medium text-gray-700">Sort by:</label>
                    <form method="GET" action="{{ route('brands.show', strtolower(str_replace(' ', '-', $brandName))) }}" class="inline">
                        @foreach(request()->except('sort') as $key => $value)
                            <input type="hidden" name="{{ $key }}" value="{{ $value }}">
                        @endforeach
                        <select name="sort" id="sort" onchange="this.form.submit()" 
                                class="input-luxury border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none">
                            <option value="newest" {{ request('sort') == 'newest' ? 'selected' : '' }}>Newest First</option>
                            <option value="price_low" {{ request('sort') == 'price_low' ? 'selected' : '' }}>Price: Low to High</option>
                            <option value="price_high" {{ request('sort') == 'price_high' ? 'selected' : '' }}>Price: High to Low</option>
                            <option value="year_new" {{ request('sort') == 'year_new' ? 'selected' : '' }}>Year: Newest</option>
                            <option value="year_old" {{ request('sort') == 'year_old' ? 'selected' : '' }}>Year: Oldest</option>
                        </select>
                    </form>
                </div>
            </div>

            {{-- Vehicles Grid --}}
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 fade-in">
                @forelse($products as $product)
                    <div class="vehicle-card bg-white rounded-2xl overflow-hidden shadow-lg border border-gray-100">
                        {{-- Vehicle Image --}}
                        <div class="relative h-64 bg-gradient-to-br from-gray-200 to-gray-300 overflow-hidden">
                            @if($product->images && count($product->images) > 0)
                                <img src="{{ asset('storage/' . $product->images[0]) }}" 
                                     alt="{{ $product->name }}" 
                                     class="w-full h-full object-cover transition-transform duration-300 hover:scale-110">
                            @else
                                <div class="flex items-center justify-center h-full">
                                    <svg class="w-16 h-16 text-gray-400" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M19 7h-3V6a4 4 0 0 0-8 0v1H5a1 1 0 0 0-1 1v11a3 3 0 0 0 3 3h10a3 3 0 0 0 3-3V8a1 1 0 0 0-1-1zM10 6a2 2 0 0 1 4 0v1h-4V6zm8 13a1 1 0 0 1-1 1H7a1 1 0 0 1-1-1V9h2v1a1 1 0 0 0 2 0V9h4v1a1 1 0 0 0 2 0V9h2v10z"/>
                                    </svg>
                                </div>
                            @endif
                            
                            {{-- Status Badge --}}
                            <div class="absolute top-4 right-4">
                                <span class="bg-green-500 text-white px-3 py-1 rounded-full text-xs font-semibold">
                                    Available
                                </span>
                            </div>
                        </div>

                        {{-- Vehicle Info --}}
                        <div class="p-6">
                            <div class="mb-4">
                                <h3 class="text-xl font-bold text-gray-900 mb-2 line-clamp-2">{{ $product->name }}</h3>
                                <p class="text-sm text-gray-600">{{ $product->year ?? 'N/A' }} • {{ ucfirst($product->body_type ?? 'Luxury Vehicle') }}</p>
                            </div>

                            <div class="mb-4">
                                <div class="text-3xl font-black text-yellow-600 mb-1">
                                    ${{ number_format($product->price ?? 0) }}
                                </div>
                                <p class="text-sm text-gray-500">Starting price</p>
                            </div>

                            {{-- Vehicle Features --}}
                            <div class="grid grid-cols-2 gap-2 text-xs text-gray-600 mb-6">
                                <div class="flex items-center">
                                    <svg class="w-4 h-4 mr-2 text-yellow-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"/>
                                    </svg>
                                    {{ ucfirst($product->fuel_type ?? 'Premium') }}
                                </div>
                                <div class="flex items-center">
                                    <svg class="w-4 h-4 mr-2 text-yellow-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                    {{ $product->mileage ?? 'Low Miles' }}
                                </div>
                            </div>

                            {{-- Action Buttons --}}
                            <div class="space-y-3">
                                <a href="{{ route('product.show', $product->_id) }}" 
                                   class="btn-luxury w-full py-3 rounded-lg text-center block transition-all duration-300">
                                    View Details
                                </a>
                                
                                <div class="flex space-x-2">
                                    @auth('customer')
                                        <div class="flex-1">
                                            <livewire:cart.add-to-cart :productId="$product->_id" :compact="true" />
                                        </div>
                                        
                                        <livewire:wishlist.add-to-wishlist :productId="$product->_id" />
                                    @else
                                        <button onclick="alert('Please login to add items to cart')" 
                                                class="flex-1 bg-gray-300 text-gray-500 py-2 px-4 rounded-lg text-sm font-medium cursor-not-allowed">
                                            Login Required
                                        </button>
                                    @endauth
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full text-center py-16">
                        <div class="max-w-md mx-auto">
                            <div class="w-24 h-24 mx-auto bg-gray-100 rounded-full flex items-center justify-center mb-6">
                                <svg class="w-12 h-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                </svg>
                            </div>
                            <h3 class="text-2xl font-bold text-gray-900 mb-4">No {{ $brandName }} vehicles found</h3>
                            <p class="text-gray-600 mb-6">
                                We couldn't find any {{ $brandName }} vehicles matching your criteria. Try adjusting your filters or browse our complete collection.
                            </p>
                            <div class="space-y-3">
                                <a href="{{ route('brands.show', strtolower(str_replace(' ', '-', $brandName))) }}" 
                                   class="btn-luxury inline-block px-6 py-3 rounded-lg transition-all duration-300">
                                    Clear All Filters
                                </a>
                                <br>
                                <a href="{{ route('brands.index') }}" 
                                   class="text-gray-600 hover:text-gray-900 transition-colors">
                                    ← Browse All Brands
                                </a>
                            </div>
                        </div>
                    </div>
                @endforelse
            </div>

            {{-- Back to Brands Link --}}
            <div class="text-center mt-12 fade-in">
                <a href="{{ route('brands.index') }}" 
                   class="inline-flex items-center text-gray-600 hover:text-yellow-600 transition-colors font-medium">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                    </svg>
                    Back to All Brands
                </a>
            </div>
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
            rootMargin: '0px 0px -50px 0px'
        });

        fadeElements.forEach(element => {
            observer.observe(element);
        });

        // Initial load animation
        setTimeout(() => {
            fadeElements.forEach(el => el.classList.add('visible'));
        }, 100);
    });
</script>
@endpush