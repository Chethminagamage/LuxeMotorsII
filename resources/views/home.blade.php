@extends('layouts.customer')

@push('head')
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600;700;800;900&display=swap');
        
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
        
        .slide-in-left {
            opacity: 0;
            transform: translateX(-30px);
            transition: opacity 0.4s ease, transform 0.4s ease;
        }
        
        .slide-in-left.visible {
            opacity: 1;
            transform: translateX(0);
        }
        
        .slide-in-right {
            opacity: 0;
            transform: translateX(30px);
            transition: opacity 0.4s ease, transform 0.4s ease;
        }
        
        .slide-in-right.visible {
            opacity: 1;
            transform: translateX(0);
        }
        
        .scale-in {
            opacity: 0;
            transform: scale(0.95);
            transition: opacity 0.3s ease, transform 0.3s ease;
        }
        
        .scale-in.visible {
            opacity: 1;
            transform: scale(1);
        }
        
        /* Enhanced scroll animations */
        .slide-up {
            opacity: 0;
            transform: translateY(30px);
            transition: all 0.4s cubic-bezier(0.25, 0.46, 0.45, 0.94);
        }
        
        .slide-up.visible {
            opacity: 1;
            transform: translateY(0);
        }
        
        .stagger-animation {
            transition-delay: calc(var(--delay) * 0.05s);
        }
        
        /* Smooth scroll behavior */
        html {
            scroll-behavior: smooth;
        }
        
        /* Parallax effect */
        .parallax {
            transform: translateZ(0);
            transition: transform 0.3s ease-out;
        }
        
        /* Enhanced hover effects */
        .enhanced-hover {
            transition: all 0.3s cubic-bezier(0.25, 0.46, 0.45, 0.94);
        }
        
        .enhanced-hover:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
        }
        
        .hero-video-container {
            position: relative;
            height: 100vh;
            overflow: hidden;
        }
        
        .hero-video {
            position: absolute;
            top: 50%;
            left: 50%;
            min-width: 100%;
            min-height: 100%;
            width: auto;
            height: auto;
            transform: translateX(-50%) translateY(-50%);
            object-fit: cover;
        }
        
        .hero-overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            z-index: 1;
        }
        
        .hero-content {
            position: relative;
            z-index: 2;
            display: flex;
            align-items: center;
            justify-content: center;
            height: 100vh;
            width: 100%;
        }
        
        .card-hover {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        
        .card-hover:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
        }
        
        .brand-logo {
            transition: transform 0.3s ease, filter 0.3s ease;
            filter: grayscale(100%);
        }
        
        .brand-logo:hover {
            transform: scale(1.1);
            filter: grayscale(0%);
        }
    </style>
@endpush

@section('content')

    {{-- Notice Bar --}}
    <div class="bg-gray-100 text-center py-3">
        <p class="text-sm text-gray-600 tracking-wide font-medium">LATEST OFFERS FROM LUXEMOTORS</p>
    </div>

    {{-- Hero Section --}}
    <section class="hero-video-container">
        <video class="hero-video" autoplay muted loop playsinline>
            <source src="{{ asset('storage/videos/hero-video.mp4') }}" type="video/mp4">
            Your browser does not support the video tag.
        </video>
        <div class="hero-overlay"></div>
        <div class="hero-content absolute inset-0">
            <div class="text-center text-white fade-in px-4 max-w-4xl mx-auto">
                <h1 class="text-4xl md:text-6xl lg:text-7xl font-black mb-8 tracking-tight leading-tight">
                    LUXURY <span class="text-yellow-400">UNLEASHED</span>
                </h1>
                <p class="text-lg md:text-xl lg:text-2xl mb-10 text-gray-200 font-light max-w-3xl mx-auto leading-relaxed">
                    Explore world-class vehicles now available
                </p>
                <button class="bg-yellow-500 hover:bg-yellow-400 text-black px-10 py-4 rounded-full font-bold text-lg transition-all duration-300 transform hover:scale-105 shadow-2xl hover:shadow-yellow-400/25">
                    Search Automobiles
                </button>
            </div>
        </div>
    </section>

    {{-- Search Section --}}
    <section class="bg-white py-16">
        <div class="container mx-auto px-6">
            <h2 class="text-3xl font-bold text-center mb-8 slide-up">SEARCH OUR STOCK</h2>
            
            <div class="flex flex-wrap justify-center gap-6 mb-8 slide-up">
                <button class="px-8 py-3 border-b-3 border-yellow-600 font-bold text-gray-800 enhanced-hover">New</button>
                <button class="px-8 py-3 text-gray-600 hover:text-gray-800 transition-all duration-300 enhanced-hover">Demo</button>
                <button class="px-8 py-3 text-gray-600 hover:text-gray-800 transition-all duration-300 enhanced-hover">Used</button>
            </div>
            
            <div class="flex flex-col md:flex-row justify-center gap-4 slide-up max-w-4xl mx-auto">
                <select class="px-6 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-yellow-500 w-full md:w-auto">
                    <option>Type: All</option>
                    <option>Sedan</option>
                    <option>SUV</option>
                    <option>Coupe</option>
                    <option>Convertible</option>
                    <option>Sports Car</option>
                </select>
                <select class="px-6 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-yellow-500 w-full md:w-auto">
                    <option>Make / Model: All</option>
                    <option>Mercedes-Benz</option>
                    <option>BMW</option>
                    <option>Audi</option>
                    <option>Porsche</option>
                    <option>Lamborghini</option>
                </select>
                <button class="bg-gray-900 text-white px-8 py-3 rounded-lg hover:bg-yellow-600 transition duration-300 w-full md:w-auto font-medium">
                    Search All Vehicles
                </button>
            </div>
        </div>
    </section>

    {{-- Brands Section --}}
    <section class="py-16 bg-gray-50">
        <div class="container mx-auto px-6">
            <h2 class="text-3xl font-bold text-center mb-12 slide-up">DISCOVER OUR BRANDS</h2>
            
            <div class="grid grid-cols-3 md:grid-cols-6 gap-8 items-center">
                @php
                    $brands = ['Bugatti', 'Ferrari', 'Koenigsegg', 'Lamborghini', 'Mercedes-Benz', 'Rolls-Royce', 
                               'Jaguar', 'Brabus', 'Aston Martin', 'Porsche', 'Bentley', 'BMW', 
                               'Maserati', 'Ford', 'Audi'];
                @endphp
                
                @foreach($brands as $index => $brand)
                <div class="flex justify-center scale-in stagger-animation" style="--delay: {{ $index }}">
                    <div class="w-24 h-24 bg-white rounded-xl flex items-center justify-center brand-logo cursor-pointer shadow-md hover:shadow-xl transition-all duration-300 enhanced-hover">
                        <span class="text-xs text-center font-semibold text-gray-700">{{ $brand }}</span>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Featured Vehicles --}}
    <section class="py-16 bg-white">
        <div class="container mx-auto px-6">
            <h2 class="text-3xl font-bold text-center mb-12 slide-up">FEATURED</h2>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @forelse($featuredCars as $index => $vehicle)
                    <a href="{{ route('product.show', $vehicle->_id) }}" class="block bg-white rounded-xl overflow-hidden shadow-lg enhanced-hover slide-up stagger-animation" style="--delay: {{ $index }}">
                        <!-- Vehicle Image -->
                        <div class="h-52 bg-gradient-to-br from-gray-200 to-gray-300 relative overflow-hidden">
                            @if($vehicle->main_image)
                                <img src="{{ asset('storage/' . $vehicle->main_image) }}" 
                                     alt="{{ $vehicle->brand }} {{ $vehicle->model }}" 
                                     class="w-full h-full object-cover hover:scale-105 transition-transform duration-300"
                                     onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                                <div class="hidden w-full h-full bg-gradient-to-br from-gray-200 to-gray-300 items-center justify-center">
                                    <svg class="w-16 h-16 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M4 3a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V5a2 2 0 00-2-2H4zm12 12H4l4-8 3 6 2-4 3 6z" clip-rule="evenodd"></path>
                                    </svg>
                                </div>
                            @else
                                <div class="w-full h-full bg-gradient-to-br from-gray-200 to-gray-300 flex items-center justify-center">
                                    <svg class="w-16 h-16 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M4 3a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V5a2 2 0 00-2-2H4zm12 12H4l4-8 3 6 2-4 3 6z" clip-rule="evenodd"></path>
                                    </svg>
                                </div>
                            @endif
                        </div>
                        
                        <!-- Vehicle Details -->
                        <div class="p-6">
                            <h3 class="font-bold text-xl mb-3 text-gray-800">
                                {{ $vehicle->year }} {{ $vehicle->brand }} {{ $vehicle->model }}
                            </h3>
                            <p class="text-2xl font-bold text-yellow-600 mb-2">
                                ${{ number_format($vehicle->price) }}
                            </p>
                            <p class="text-sm text-gray-500">{{ $vehicle->location ?? 'Colombo, Sri Lanka' }}</p>
                            
                            <!-- Featured Badge -->
                            <div class="mt-3">
                                <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                                    Featured Vehicle
                                </span>
                            </div>
                        </div>
                    </a>
                @empty
                    <!-- Fallback when no featured vehicles -->
                    <div class="col-span-full text-center py-12">
                        <div class="text-gray-500 mb-4">
                            <svg class="w-16 h-16 mx-auto mb-4" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M4 3a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V5a2 2 0 00-2-2H4zm12 12H4l4-8 3 6 2-4 3 6z" clip-rule="evenodd"></path>
                            </svg>
                        </div>
                        <h3 class="text-xl font-semibold text-gray-700 mb-2">No Featured Vehicles Yet</h3>
                        <p class="text-gray-500">Check back soon for our latest featured luxury vehicles!</p>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    {{-- Why LuxeMotors --}}
    <section class="py-16 bg-gray-50">
        <div class="container mx-auto px-6">
            <h2 class="text-3xl font-bold text-center mb-12 slide-up">WHY LUXEMOTORS?</h2>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="text-center slide-up stagger-animation" style="--delay: 0">
                    <div class="w-16 h-16 mx-auto mb-4 bg-yellow-500 rounded-full flex items-center justify-center enhanced-hover">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <h3 class="font-bold text-xl mb-3">TRANSPARENT PRICING</h3>
                    <p class="text-gray-600 text-sm">No surprises here. See how much you'll pay on every car</p>
                </div>
                
                <div class="text-center slide-up stagger-animation" style="--delay: 1">
                    <div class="w-16 h-16 mx-auto mb-4 bg-yellow-500 rounded-full flex items-center justify-center enhanced-hover">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <h3 class="font-bold text-xl mb-3">MINUTES, NOT HOURS</h3>
                    <p class="text-gray-600 text-sm">Use our tools to buy your car faster and more conveniently</p>
                </div>
                
                <div class="text-center slide-up stagger-animation" style="--delay: 2">
                    <div class="w-16 h-16 mx-auto mb-4 bg-yellow-500 rounded-full flex items-center justify-center enhanced-hover">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
                        </svg>
                    </div>
                    <h3 class="font-bold text-xl mb-3">SHOP YOUR WAY</h3>
                    <p class="text-gray-600 text-sm">Buy online, in person, or even the phone-whatever suits you best</p>
                </div>
            </div>
        </div>
    </section>

    {{-- Footer --}}
    <footer class="bg-white py-12 border-t">
        <div class="container mx-auto px-6">
            <div class="flex justify-center mb-6">
                <div class="flex items-center space-x-2">
                    <svg class="w-10 h-10 text-yellow-600" fill="currentColor" viewBox="0 0 24 24">
                        <circle cx="12" cy="12" r="10"/>
                    </svg>
                    <span class="text-2xl font-bold text-gray-800">LuxeMotors</span>
                </div>
            </div>
            
            <div class="flex justify-center space-x-6 mb-6">
                <a href="#" class="text-gray-600 hover:text-yellow-600 transition">
                    <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
                </a>
                <a href="#" class="text-gray-600 hover:text-yellow-600 transition">
                    <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24"><path d="M23.953 4.57a10 10 0 01-2.825.775 4.958 4.958 0 002.163-2.723c-.951.555-2.005.959-3.127 1.184a4.92 4.92 0 00-8.384 4.482C7.69 8.095 4.067 6.13 1.64 3.162a4.822 4.822 0 00-.666 2.475c0 1.71.87 3.213 2.188 4.096a4.904 4.904 0 01-2.228-.616v.06a4.923 4.923 0 003.946 4.827 4.996 4.996 0 01-2.212.085 4.936 4.936 0 004.604 3.417 9.867 9.867 0 01-6.102 2.105c-.39 0-.779-.023-1.17-.067a13.995 13.995 0 007.557 2.209c9.053 0 13.998-7.496 13.998-13.985 0-.21 0-.42-.015-.63A9.935 9.935 0 0024 4.59z"/></svg>
                </a>
                <a href="#" class="text-gray-600 hover:text-yellow-600 transition">
                    <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24"><path d="M12 0C8.74 0 8.333.015 7.053.072 5.775.132 4.905.333 4.14.63c-.789.306-1.459.717-2.126 1.384S.935 3.35.63 4.14C.333 4.905.131 5.775.072 7.053.012 8.333 0 8.74 0 12s.015 3.667.072 4.947c.06 1.277.261 2.148.558 2.913.306.788.717 1.459 1.384 2.126.667.666 1.336 1.079 2.126 1.384.766.296 1.636.499 2.913.558C8.333 23.988 8.74 24 12 24s3.667-.015 4.947-.072c1.277-.06 2.148-.262 2.913-.558.788-.306 1.459-.718 2.126-1.384.666-.667 1.079-1.335 1.384-2.126.296-.765.499-1.636.558-2.913.06-1.28.072-1.687.072-4.947s-.015-3.667-.072-4.947c-.06-1.277-.262-2.149-.558-2.913-.306-.789-.718-1.459-1.384-2.126C21.319 1.347 20.651.935 19.86.63c-.765-.297-1.636-.499-2.913-.558C15.667.012 15.26 0 12 0zm0 2.16c3.203 0 3.585.016 4.85.071 1.17.055 1.805.249 2.227.415.562.217.96.477 1.382.896.419.42.679.819.896 1.381.164.422.36 1.057.413 2.227.057 1.266.07 1.646.07 4.85s-.015 3.585-.074 4.85c-.061 1.17-.256 1.805-.421 2.227-.224.562-.479.96-.899 1.382-.419.419-.824.679-1.38.896-.42.164-1.065.36-2.235.413-1.274.057-1.649.07-4.859.07-3.211 0-3.586-.015-4.859-.074-1.171-.061-1.816-.256-2.236-.421-.569-.224-.96-.479-1.379-.899-.421-.419-.69-.824-.9-1.38-.165-.42-.359-1.065-.42-2.235-.045-1.26-.061-1.649-.061-4.844 0-3.196.016-3.586.061-4.861.061-1.17.255-1.814.42-2.234.21-.57.479-.96.9-1.381.419-.419.81-.689 1.379-.898.42-.166 1.051-.361 2.221-.421 1.275-.045 1.65-.06 4.859-.06l.045.03zm0 3.678c-3.405 0-6.162 2.76-6.162 6.162 0 3.405 2.76 6.162 6.162 6.162 3.405 0 6.162-2.76 6.162-6.162 0-3.405-2.76-6.162-6.162-6.162zM12 16c-2.21 0-4-1.79-4-4s1.79-4 4-4 4 1.79 4 4-1.79 4-4 4zm7.846-10.405c0 .795-.646 1.44-1.44 1.44-.795 0-1.44-.646-1.44-1.44 0-.794.646-1.439 1.44-1.439.793-.001 1.44.645 1.44 1.439z"/></svg>
                </a>
            </div>
            
            <div class="text-center mb-6">
                <p class="text-gray-600 font-semibold">+94762456050</p>
            </div>
            
            <div class="text-center text-xs text-gray-500 mb-6 max-w-3xl mx-auto">
                <p class="mb-2">LuxeMotors is authorised and regulated by the Financial Conduct Authority (FCA) under firm reference number #7826. We are a credit broker and not a lender. We offer car finance from a limited number of lenders and their finance products which may have different commission payments which may have an effect on the amounts you pay for your used vehicle.</p>
                <p>We will individually work with you and provide advice on which product we believe is most appropriate and relevant for your specific circumstances. We are not limited by our preferred lender and do not solely consider the amount of commission we receive from a lender, your needs will remain our priority.</p>
            </div>
            
            <div class="flex justify-center space-x-4 mb-4">
                <img src="https://via.placeholder.com/50x30/1434CB/ffffff?text=VISA" alt="Visa" class="h-6">
                <img src="https://via.placeholder.com/50x30/EB001B/ffffff?text=MC" alt="Mastercard" class="h-6">
                <img src="https://via.placeholder.com/50x30/016FD0/ffffff?text=AMEX" alt="Amex" class="h-6">
            </div>
            
            <div class="text-center text-xs text-gray-500">
                <p>© Copyright 2025 LuxeMotors Automotive | Company No: LKA35 FT01 | LuxeMotors Automotive WD2 0W503</p>
            </div>
        </div>
    </footer>

    {{-- Sign Up Button --}}
    <div class="fixed bottom-8 right-8 z-50">
        <button class="bg-gray-900 text-white px-6 py-3 rounded-full font-semibold hover:bg-yellow-600 transition duration-300 shadow-lg">
            Sign Up
        </button>
    </div>

    <script>
        // Intersection Observer for fast scroll animations
        const observerOptions = {
            threshold: 0.05, // Reduced threshold for earlier triggering
            rootMargin: '0px 0px 50px 0px' // Changed to trigger earlier
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach((entry, index) => {
                if (entry.isIntersecting) {
                    // Immediate animation without delay for faster loading
                    setTimeout(() => {
                        entry.target.classList.add('visible');
                    }, index * 20); // Very short delay of 20ms
                }
            });
        }, observerOptions);

        // Observe all animated elements and trigger some immediately
        document.addEventListener('DOMContentLoaded', () => {
            const animatedElements = document.querySelectorAll('.fade-in, .slide-in-left, .slide-in-right, .scale-in, .slide-up');
            animatedElements.forEach(el => observer.observe(el));
            
            // Immediately show elements that are already in viewport
            animatedElements.forEach((el, index) => {
                const rect = el.getBoundingClientRect();
                if (rect.top < window.innerHeight && rect.bottom > 0) {
                    setTimeout(() => {
                        el.classList.add('visible');
                    }, index * 10); // Very fast staggering for initial load
                }
            });
        });

        // Enhanced scroll animations with staggered effects and parallax
        window.addEventListener('scroll', () => {
            const navbar = document.querySelector('nav');
            const scrollY = window.scrollY;
            
            // Enhanced navbar effect
            if (scrollY > 100) {
                navbar.classList.add('shadow-lg');
                navbar.style.background = 'rgba(255, 255, 255, 0.98)';
            } else {
                navbar.classList.remove('shadow-lg');
                navbar.style.background = 'rgba(255, 255, 255, 0.95)';
            }
            
            // Parallax effect for hero section
            const heroVideo = document.querySelector('.hero-video');
            if (heroVideo) {
                const parallaxValue = scrollY * 0.5;
                heroVideo.style.transform = `translateX(-50%) translateY(calc(-50% + ${parallaxValue}px))`;
            }
            
            // Animate elements as they come into view with faster, reduced staggered effect
            const elementsToAnimate = document.querySelectorAll('.fade-in, .slide-up, .scale-in');
            elementsToAnimate.forEach((element, index) => {
                const elementTop = element.getBoundingClientRect().top;
                const elementVisible = 50; // Reduced from 150 to trigger earlier
                
                if (elementTop < window.innerHeight - elementVisible) {
                    element.style.transitionDelay = `${index * 0.03}s`; // Reduced from 0.1s to 0.03s
                    element.classList.add('visible');
                }
            });
        });
        
        // Smooth scroll for internal links
        document.addEventListener('DOMContentLoaded', () => {
            const links = document.querySelectorAll('a[href^="#"]');
            links.forEach(link => {
                link.addEventListener('click', (e) => {
                    e.preventDefault();
                    const targetId = link.getAttribute('href');
                    const targetSection = document.querySelector(targetId);
                    if (targetSection) {
                        targetSection.scrollIntoView({
                            behavior: 'smooth',
                            block: 'start'
                        });
                    }
                });
            });
        });
    </script>
@endsection