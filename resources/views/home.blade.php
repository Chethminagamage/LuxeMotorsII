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
                
                {{-- Dynamic Vehicle Search --}}
                <div class="w-full md:w-auto">
                    <livewire:vehicle-search />
                </div>
                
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