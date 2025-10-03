@extends('layouts.customer')

@push('head')
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Montse            <div class="flex justify-center space-x-4">
                <a href="#" class="w-10 h-10 bg-gray-600 rounded-full flex items-center justify-center text-white hover:bg-yellow-600 transition-colors">📘</a>
                <a href="#" class="w-10 h-10 bg-gray-600 rounded-full flex items-center justify-center text-white hover:bg-yellow-600 transition-colors">📱</a>
                <a href="#" class="w-10 h-10 bg-gray-600 rounded-full flex items-center justify-center text-white hover:bg-yellow-600 transition-colors">💼</a>
                <a href="#" class="w-10 h-10 bg-gray-600 rounded-full flex items-center justify-center text-white hover:bg-yellow-600 transition-colors">📷</a>
            </div>
        </div>
    </footer>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Fade in animations
        const fadeElements = document.querySelectorAll('.fade-in');
        
        // Initial load
        setTimeout(() => {
            fadeElements.forEach(el => el.classList.add('visible'));
        }, 100);
    });
</script>
@endpush300;400;500;600;700;800;900&display=swap');
        
        * {
            font-family: 'Montserrat', sans-serif;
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
        
        .brand-card {
            transition: all 0.3s cubic-bezier(0.25, 0.46, 0.45, 0.94);
        }
        
        .brand-card:hover {
            transform: translateY(-8px) scale(1.02);
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.15);
        }
        
        .hero-section {
            background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
        }
    </style>
@endpush

@section('content')
    {{-- Notice Bar --}}
    <div class="bg-gray-100 text-center py-3">
        <p class="text-sm text-gray-600 tracking-wide font-medium">LUXURY BRANDS COLLECTION</p>
    </div>

    {{-- Hero Section --}}
    <section class="hero-section py-20">
        <div class="container mx-auto px-6 text-center">
            <div class="fade-in">
                <h1 class="text-4xl md:text-5xl lg:text-6xl font-black mb-6 text-white">
                    BROWSE BY <span class="text-gray-900">BRAND</span>
                </h1>
                <p class="text-lg md:text-xl text-white/90 font-light max-w-3xl mx-auto">
                    Discover luxury vehicles from the world's most prestigious automotive brands
                </p>
            </div>
        </div>
    </section>

    {{-- Main Content --}}
    <section class="bg-white py-16">
        <div class="container mx-auto px-6">
            {{-- Filter Section --}}
            <div class="text-center mb-12 fade-in">
                <h2 class="text-3xl font-bold text-gray-900 mb-4">LUXURY AUTOMOTIVE BRANDS</h2>
                <p class="text-gray-600 max-w-2xl mx-auto mb-8">
                    Choose from our premium collection of world-renowned automotive manufacturers
                </p>
                
                <div class="inline-block bg-yellow-500 text-black px-6 py-3 rounded-full font-bold">
                    {{ count($brandsWithCounts) }} Premium Brands Available
                </div>
            </div>

            {{-- Brands Grid --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-8 fade-in">
                @forelse($brandsWithCounts as $brand)
                    <a href="{{ route('brands.show', $brand['slug']) }}" 
                       class="brand-card bg-white rounded-2xl p-8 text-center shadow-lg border border-gray-100 group">
                        <div class="mb-6">
                            <div class="w-16 h-16 mx-auto bg-gradient-to-br from-yellow-400 to-yellow-600 rounded-full flex items-center justify-center mb-4">
                                <span class="text-2xl font-black text-white">{{ substr($brand['name'], 0, 1) }}</span>
                            </div>
                        </div>
                        
                        <div class="text-xl font-bold text-gray-900 mb-2 group-hover:text-yellow-600 transition-colors">
                            {{ $brand['name'] }}
                        </div>
                        
                        <div class="text-gray-600 text-sm mb-4">
                            {{ $brand['count'] }} {{ $brand['count'] == 1 ? 'vehicle' : 'vehicles' }} available
                        </div>
                        
                        <div class="text-yellow-600 font-medium text-sm">
                            Explore Collection →
                        </div>
                    </a>
                @empty
                    <div class="col-span-full text-center py-16">
                        <div class="text-gray-500">
                            <div class="w-24 h-24 mx-auto bg-gray-100 rounded-full flex items-center justify-center mb-6">
                                <svg class="w-12 h-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                </svg>
                            </div>
                            <h3 class="text-2xl font-bold text-gray-900 mb-2">No brands available</h3>
                            <p class="text-gray-600 max-w-md mx-auto">
                                Our luxury collection is being updated. Please check back later or contact us for more information.
                            </p>
                        </div>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    {{-- Footer Section --}}
    <footer class="bg-gray-900 text-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 text-center">
            <div class="text-2xl font-bold text-yellow-600 mb-4">🏆 LuxeMotors</div>
            <p class="text-gray-300 mb-4 font-semibold">+947645455050</p>
            
            <div class="max-w-4xl mx-auto text-gray-400 text-sm space-y-3 mb-6">
                <p>LuxeMotors is authorised and regulated by the Financial Conduct Authority ("FCA") under Firm Reference Number (FRN) 660610. We are a credit broker not a lender and we do not charge a fee for our credit broking services.</p>
                <p>We can introduce you to a limited number of lenders and their finance products which may have different interest rates and charges. Whichever lender we introduce you to, we will typically receive commission from them, calculated by reference to the amount you borrow.</p>
            </div>
            
            <div class="flex justify-center space-x-4">
                <a href="#" class="w-10 h-10 bg-gray-600 rounded-full flex items-center justify-center text-white hover:bg-yellow-600 transition-colors">📘</a>
                <a href="#" class="w-10 h-10 bg-gray-600 rounded-full flex items-center justify-center text-white hover:bg-yellow-600 transition-colors">�</a>
                <a href="#" class="w-10 h-10 bg-gray-600 rounded-full flex items-center justify-center text-white hover:bg-yellow-600 transition-colors">💼</a>
                <a href="#" class="w-10 h-10 bg-gray-600 rounded-full flex items-center justify-center text-white hover:bg-yellow-600 transition-colors">📷</a>
            </div>
        </div>
    </footer>
</body>
</html>