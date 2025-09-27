<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LuxeMotors - Luxury Cars Unleashed</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body class="bg-black text-white font-inter antialiased" x-data="{ loading: true }" x-init="setTimeout(() => loading = false, 1500)">
    <!-- Simple Loading Screen -->
    <div x-show="loading" x-transition:leave="transition-opacity duration-1000" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" 
         class="fixed inset-0 z-50 bg-black flex items-center justify-center">
        <div class="text-center">
            <div class="w-8 h-8 border-2 border-yellow-400 border-t-transparent rounded-full animate-spin mb-4"></div>
            <div class="text-yellow-400 text-xs tracking-widest">LATEST OFFERS FROM LUXEMOTORS</div>
        </div>
    </div>

    <!-- Clean Navigation -->
    <nav class="fixed w-full z-40 top-0 bg-black border-b border-gray-800" x-data="{ mobileMenuOpen: false }">
        <div class="max-w-7xl mx-auto px-6">
            <div class="flex justify-between items-center h-16">
                <!-- Logo -->
                <a href="{{ route('home') }}" class="text-white text-xl font-semibold">
                    🚗 LuxeMotors
                    <div class="text-xs text-yellow-400 -mt-1">LUXURY UNLEASHED</div>
                </a>
                
                <!-- Desktop Menu -->
                <div class="hidden md:flex items-center space-x-8">
                    <a href="{{ route('home') }}" class="text-white hover:text-yellow-400 text-sm transition-colors">HOME</a>
                    <a href="#" class="text-gray-400 hover:text-yellow-400 text-sm transition-colors">INVENTORY</a>
                    <a href="#" class="text-gray-400 hover:text-yellow-400 text-sm transition-colors">ABOUT</a>
                    <a href="#" class="text-gray-400 hover:text-yellow-400 text-sm transition-colors">CONTACT</a>
                </div>
                
                <!-- Login Button -->
                <div class="hidden md:block">
                    @auth
                        <!-- User is logged in -->
                        <div class="flex items-center space-x-4">
                            <span class="text-yellow-400 text-sm">Welcome, {{ Auth::user()->name }}!</span>
                            <a href="{{ route('dashboard') }}" class="text-yellow-400 hover:text-yellow-300 text-sm transition-colors">
                                🏠 DASHBOARD
                            </a>
                            <form method="POST" action="{{ route('logout') }}" class="inline">
                                @csrf
                                <button type="submit" class="text-gray-400 hover:text-yellow-400 text-sm transition-colors">
                                    🚪 LOGOUT
                                </button>
                            </form>
                        </div>
                    @else
                        <!-- User is not logged in -->
                        <div class="flex items-center space-x-4">
                            <a href="{{ route('login') }}" class="text-yellow-400 hover:text-yellow-300 text-sm transition-colors">
                                🔑 LOGIN
                            </a>
                            <a href="{{ route('register') }}" class="bg-yellow-400 hover:bg-yellow-500 text-black px-4 py-2 rounded text-sm font-medium transition-colors">
                                ✨ SIGN UP
                            </a>
                        </div>
                    @endauth
                </div>
                
                <!-- Mobile menu button -->
                <div class="md:hidden">
                    <button @click="mobileMenuOpen = !mobileMenuOpen" class="text-white">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                    </button>
                </div>
            </div>
        </div>
        
        <!-- Mobile menu -->
        <div x-show="mobileMenuOpen" x-transition class="md:hidden bg-black border-t border-gray-800">
            <div class="px-6 py-4 space-y-2">
                <a href="{{ route('home') }}" class="block text-white py-2 text-sm">HOME</a>
                <a href="#" class="block text-gray-400 hover:text-yellow-400 py-2 text-sm">INVENTORY</a>
                <a href="#" class="block text-gray-400 hover:text-yellow-400 py-2 text-sm">ABOUT</a>
                <a href="#" class="block text-gray-400 hover:text-yellow-400 py-2 text-sm">CONTACT</a>
                
                @auth
                    <!-- Mobile authenticated menu -->
                    <div class="border-t border-gray-800 pt-2 mt-2">
                        <span class="block text-yellow-400 py-2 text-sm">Welcome, {{ Auth::user()->name }}!</span>
                        <a href="{{ route('dashboard') }}" class="block text-yellow-400 hover:text-yellow-300 py-2 text-sm">🏠 DASHBOARD</a>
                        <form method="POST" action="{{ route('logout') }}" class="inline">
                            @csrf
                            <button type="submit" class="block text-gray-400 hover:text-yellow-400 py-2 text-sm">🚪 LOGOUT</button>
                        </form>
                    </div>
                @else
                    <!-- Mobile login/register -->
                    <div class="border-t border-gray-800 pt-2 mt-2 space-y-2">
                        <a href="{{ route('login') }}" class="block text-yellow-400 hover:text-yellow-300 py-2 text-sm">� LOGIN</a>
                        <a href="{{ route('register') }}" class="block bg-yellow-400 hover:bg-yellow-500 text-black px-4 py-2 rounded text-sm font-medium transition-colors text-center">✨ SIGN UP</a>
                    </div>
                @endauth
            </div>
        </div>
    </nav>

    <!-- Clean Hero Section -->
    <section class="relative h-screen overflow-hidden pt-16">
        <!-- Video Background -->
        <div class="absolute inset-0 w-full h-full bg-black">
            <video id="heroVideo" 
                   autoplay 
                   muted 
                   loop 
                   playsinline 
                   preload="auto"
                   class="absolute inset-0 w-full h-full object-cover z-10">
                <!-- Correct Laravel storage path -->
                <source src="{{ asset('storage/videos/hero-video.mp4') }}" type="video/mp4">
                <source src="/storage/videos/hero-video.mp4" type="video/mp4">
                <!-- Fallback paths -->
                <source src="{{ asset('videos/hero-video.mp4') }}" type="video/mp4">
                <source src="/videos/hero-video.mp4" type="video/mp4">
            </video>
            <!-- Debug text to show if video is missing -->
            <div id="videoDebug" class="absolute inset-0 flex items-center justify-center text-white z-20" style="display: none;">
                <div class="text-center">
                    <p>Video not found. Expected at:</p>
                    <p class="text-yellow-400">/storage/videos/hero-video.mp4</p>
                </div>
            </div>
        </div>
        
        <!-- Simple Overlay -->
        <div class="absolute inset-0 bg-black/60"></div>
        
        <!-- Hero Content -->
        <div class="relative z-20 h-full flex items-center justify-center text-center px-6" 
             x-show="!loading" 
             x-transition:enter="transition-all duration-1000 delay-500" 
             x-transition:enter-start="opacity-0 transform translate-y-8" 
             x-transition:enter-end="opacity-100 transform translate-y-0">
            
            <div class="max-w-2xl mx-auto">
                <!-- Top Badge -->
                <div class="inline-block px-4 py-2 border border-yellow-400 rounded-full mb-8">
                    <span class="text-yellow-400 text-xs tracking-widest">LATEST OFFERS FROM LUXEMOTORS</span>
                </div>
                
                <!-- Main Headline -->
                <h1 class="text-5xl md:text-7xl font-bold mb-6 leading-tight">
                    <span class="block text-white">LUXURY</span>
                    <span class="block text-white">UNLEASHED</span>
                </h1>
                
                <!-- Subtitle -->
                <p class="text-white/80 text-xl mb-12 font-light">
                    Explore world-class vehicles now available
                </p>
                
                <!-- CTA Button -->
                <button class="bg-yellow-400 hover:bg-yellow-500 text-black px-8 py-3 rounded text-sm font-medium transition-colors">
                    🔍 Search Automobiles
                </button>
            </div>
        </div>
    </section>

    <!-- Simple Search Section -->
    <section class="py-20 bg-black">
        <div class="max-w-4xl mx-auto px-6">
            <div class="bg-gray-900 rounded-lg p-8 border border-gray-800">
                <h2 class="text-2xl font-bold text-center text-white mb-8">SEARCH OUR STOCK</h2>
                
                <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
                    <!-- Filter Buttons -->
                    <div class="flex space-x-1 bg-gray-800 p-1 rounded">
                        <button class="flex-1 py-2 px-3 bg-white text-black text-sm font-medium rounded">New</button>
                        <button class="flex-1 py-2 px-3 text-white text-sm hover:bg-gray-700 rounded">Demo</button>
                        <button class="flex-1 py-2 px-3 text-white text-sm hover:bg-gray-700 rounded">Used</button>
                    </div>
                    
                    <!-- Dropdowns -->
                    <select class="w-full p-3 bg-gray-800 border border-gray-700 text-white rounded text-sm">
                        <option>Type: All</option>
                        <option>Sedan</option>
                        <option>SUV</option>
                        <option>Sports</option>
                    </select>
                    
                    <select class="w-full p-3 bg-gray-800 border border-gray-700 text-white rounded text-sm">
                        <option>Make / Model: All</option>
                        <option>Ferrari</option>
                        <option>Lamborghini</option>
                        <option>Porsche</option>
                    </select>
                    
                    <button class="w-full bg-yellow-400 hover:bg-yellow-500 text-black py-3 px-4 rounded text-sm font-medium transition-colors">
                        🔍 Search all Vehicles
                    </button>
                </div>
            </div>
        </div>
    </section>

    <!-- Clean Brand Section -->
    <section class="py-16 bg-black">
        <div class="max-w-6xl mx-auto px-6">
            <h2 class="text-2xl font-bold text-center text-white mb-12">DISCOVER OUR BRANDS</h2>
            
            <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-6 gap-6">
                @php
                $brands = [
                    'Bugatti', 'Ferrari', 'Koenigsegg', 'Lamborghini', 'Mercedes-Benz', 'Rolls Royce',
                    'Brabus', 'Aston Martin', 'Porsche', 'Bentley', 'Ford', 'Audi'
                ];
                @endphp
                
                @foreach($brands as $brand)
                <div class="bg-gray-900 hover:bg-gray-800 border border-gray-800 hover:border-yellow-400 
                           rounded-lg p-6 text-center transition-all duration-300 cursor-pointer group">
                    <div class="w-12 h-8 bg-white rounded mx-auto mb-3 flex items-center justify-center">
                        <span class="text-black text-xs font-bold">{{ substr($brand, 0, 1) }}</span>
                    </div>
                    <h3 class="text-white text-sm font-medium group-hover:text-yellow-400 transition-colors">
                        {{ $brand }}
                    </h3>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Clean Featured Section -->
    <section class="py-16 bg-black">
        <div class="max-w-7xl mx-auto px-6">
            <h2 class="text-2xl font-bold text-center text-white mb-12">FEATURED</h2>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @php
                $featuredCars = [
                    [
                        'name' => 'Porsche 911 Carrera 4S 2024',
                        'price' => '$125,000',
                        'image' => 'https://images.unsplash.com/photo-1544829099-b9a0c5303bea?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80',
                        'mileage' => '0 miles'
                    ],
                    [
                        'name' => 'Porsche 718 GTB',  
                        'price' => '$89,500',
                        'image' => 'https://images.unsplash.com/photo-1555215695-3004980ad54e?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80',
                        'mileage' => '5,420 miles'
                    ],
                    [
                        'name' => 'McLaren 720S Performance 2022',
                        'price' => '$449,000', 
                        'image' => 'https://images.unsplash.com/photo-1558618666-fcd25c85cd64?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80',
                        'mileage' => '2,100 miles'
                    ],
                    [
                        'name' => 'Lamborghini Urus 2022',
                        'price' => '$320,000',
                        'image' => 'https://images.unsplash.com/photo-1506905925346-21bda4d32df4?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80', 
                        'mileage' => '8,750 miles'
                    ],
                    [
                        'name' => 'Koenigsegg Agera RS 2016',
                        'price' => '$2,500,000',
                        'image' => 'https://images.unsplash.com/photo-1525609004556-c46c7d6cf023?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80',
                        'mileage' => '1,200 miles'
                    ],
                    [
                        'name' => 'Ferrari F8 Tributo 5 V8',
                        'price' => '$280,000',
                        'image' => 'https://images.unsplash.com/photo-1592198084033-aade902d1aae?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80',
                        'mileage' => '3,840 miles'
                    ],
                    [
                        'name' => 'Bugatti Chiron 2024', 
                        'price' => '$3,800,000',
                        'image' => 'https://images.unsplash.com/photo-1566774427310-5a99cae6e8f9?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80',
                        'mileage' => '0 miles'
                    ],
                    [
                        'name' => 'Lamborghini Huracan 2019',
                        'price' => '$200,000',
                        'image' => 'https://images.unsplash.com/photo-1555215695-3004980ad54e?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80',
                        'mileage' => '12,450 miles' 
                    ],
                    [
                        'name' => 'Bentley Flying Spur 2023',
                        'price' => '$280,000', 
                        'image' => 'https://images.unsplash.com/photo-1549317661-bd32c8ce0db2?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80',
                        'mileage' => '890 miles'
                    ]
                ];
                @endphp
                
                @foreach($featuredCars as $car)
                <div class="bg-gray-900 rounded-lg overflow-hidden hover:bg-gray-800 transition-all duration-300 group cursor-pointer">
                    <div class="relative h-48 overflow-hidden">
                        <img src="{{ $car['image'] }}" alt="{{ $car['name'] }}" 
                             class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                        <div class="absolute top-4 right-4 bg-yellow-400 text-black px-2 py-1 rounded text-xs font-medium">
                            {{ $car['price'] }}
                        </div>
                    </div>
                    
                    <div class="p-6">
                        <h3 class="text-white text-lg font-semibold mb-2 group-hover:text-yellow-400 transition-colors">
                            {{ $car['name'] }}
                        </h3>
                        <p class="text-gray-400 text-sm mb-4">{{ $car['mileage'] }}</p>
                        <button class="w-full bg-gray-800 hover:bg-yellow-400 hover:text-black text-white py-2 px-4 rounded text-sm transition-colors">
                            👁️ View Details
                        </button>
                    </div>
                </div>
                @endforeach
            </div>
            
            <div class="text-center mt-12">
                <button class="bg-yellow-400 hover:bg-yellow-500 text-black px-8 py-3 rounded text-sm font-medium transition-colors">
                    View All Inventory
                </button>
            </div>
        </div>
    </section>

    <!-- Clean Benefits Section -->
    <section class="py-16 bg-black">
        <div class="max-w-6xl mx-auto px-6">
            <h2 class="text-2xl font-bold text-center text-white mb-12">WHY LUXEMOTORS?</h2>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-12">
                <!-- Transparent Pricing -->
                <div class="text-center group">
                    <div class="bg-gray-900 hover:bg-gray-800 rounded-lg p-8 transition-all duration-300">
                        <div class="w-16 h-16 bg-white rounded-full mx-auto mb-6 flex items-center justify-center">
                            <svg class="w-8 h-8 text-black" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zM13 17h-2v-6h2v6zm0-8h-2V7h2v2z"/>
                            </svg>
                        </div>
                        <h3 class="text-xl font-bold text-white mb-4 group-hover:text-yellow-400 transition-colors">
                            TRANSPARENT PRICING
                        </h3>
                        <p class="text-gray-400 leading-relaxed">
                            No surprises here. See how much you'll pay up front with our upfront pricing every deal.
                        </p>
                    </div>
                </div>
                
                <!-- Minutes Not Hours -->
                <div class="text-center group">
                    <div class="bg-gray-900 hover:bg-gray-800 rounded-lg p-8 transition-all duration-300">
                        <div class="w-16 h-16 bg-white rounded-full mx-auto mb-6 flex items-center justify-center">
                            <svg class="w-8 h-8 text-black" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M12,2A10,10 0 0,0 2,12A10,10 0 0,0 12,22A10,10 0 0,0 22,12A10,10 0 0,0 12,2M12,20A8,8 0 0,1 4,12A8,8 0 0,1 12,4A8,8 0 0,1 20,12A8,8 0 0,1 12,20M12,6A6,6 0 0,0 6,12A6,6 0 0,0 12,18A6,6 0 0,0 18,12A6,6 0 0,0 12,6Z"/>
                            </svg>
                        </div>
                        <h3 class="text-xl font-bold text-white mb-4 group-hover:text-yellow-400 transition-colors">
                            MINUTES, NOT HOURS
                        </h3>
                        <p class="text-gray-400 leading-relaxed">
                            Get your keys in our hubs in just 10 mins and drive conveniently.
                        </p>
                    </div>
                </div>
                
                <!-- Shop Your Way -->
                <div class="text-center group">
                    <div class="bg-gray-900 hover:bg-gray-800 rounded-lg p-8 transition-all duration-300">
                        <div class="w-16 h-16 bg-white rounded-full mx-auto mb-6 flex items-center justify-center">
                            <svg class="w-8 h-8 text-black" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M7 18c-1.1 0-2 .9-2 2s.9 2 2 2 2-.9 2-2-.9-2-2-2zM1 2v2h2l3.6 7.59-1.35 2.45c-.16.28-.25.61-.25.96 0 1.1.9 2 2 2h12v-2H7.42c-.14 0-.25-.11-.25-.25l.03-.12L8.1 13h7.45c.75 0 1.41-.41 1.75-1.03L21.7 4H5.21l-.94-2H1zm16 16c-1.1 0-2 .9-2 2s.9 2 2 2 2-.9 2-2-.9-2-2-2z"/>
                            </svg>
                        </div>
                        <h3 class="text-xl font-bold text-white mb-4 group-hover:text-yellow-400 transition-colors">
                            SHOP YOUR WAY
                        </h3>
                        <p class="text-gray-400 leading-relaxed">
                            Buy online, or visit one of our showrooms. However suits you best.
                        </p>
                    </div>
                </div>
            </div>
            
            <div class="text-center mt-12">
                <button class="bg-yellow-400 hover:bg-yellow-500 text-black px-8 py-3 rounded text-sm font-medium transition-colors">
                    📝 Sign Up
                </button>
            </div>
        </div>
    </section>

    <!-- Clean Footer -->
    <footer class="bg-black py-12 border-t border-gray-800">
        <div class="max-w-6xl mx-auto px-6">
            <div class="text-center">
                <div class="text-2xl font-bold text-white mb-4">🚗 LuxeMotors</div>
                <div class="text-xs text-yellow-400 mb-8">LUXURY UNLEASHED</div>
                
                <div class="flex justify-center space-x-6 mb-8">
                    <a href="#" class="w-10 h-10 bg-gray-900 hover:bg-yellow-400 hover:text-black text-white rounded-lg flex items-center justify-center transition-colors">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/>
                        </svg>
                    </a>
                    <a href="#" class="w-10 h-10 bg-gray-900 hover:bg-yellow-400 hover:text-black text-white rounded-lg flex items-center justify-center transition-colors">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/>
                        </svg>
                    </a>
                    <a href="#" class="w-10 h-10 bg-gray-900 hover:bg-yellow-400 hover:text-black text-white rounded-lg flex items-center justify-center transition-colors">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433c-1.144 0-2.063-.926-2.063-2.065 0-1.138.92-2.063 2.063-2.063 1.14 0 2.064.925 2.064 2.063 0 1.139-.925 2.065-2.064 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/>
                        </svg>
                    </a>
                    <a href="#" class="w-10 h-10 bg-gray-900 hover:bg-yellow-400 hover:text-black text-white rounded-lg flex items-center justify-center transition-colors">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M12.017 0C5.396 0 .029 5.367.029 11.987c0 5.079 3.158 9.417 7.618 11.174-.105-.949-.199-2.403.041-3.439.219-.937 1.406-5.957 1.406-5.957s-.359-.72-.359-1.781c0-1.663.967-2.911 2.168-2.911 1.024 0 1.518.769 1.518 1.688 0 1.029-.653 2.567-.992 3.992-.285 1.193.6 2.165 1.775 2.165 2.128 0 3.768-2.245 3.768-5.487 0-2.861-2.063-4.869-5.008-4.869-3.41 0-5.409 2.562-5.409 5.199 0 1.033.394 2.143.889 2.741.096.118.11.22.081.402-.09.353-.293 1.188-.334 1.353-.053.225-.172.271-.402.165-1.495-.69-2.433-2.878-2.433-4.646 0-3.776 2.748-7.252 7.92-7.252 4.158 0 7.392 2.967 7.392 6.923 0 4.135-2.607 7.462-6.233 7.462-1.214 0-2.357-.629-2.75-1.378l-.748 2.853c-.271 1.043-1.002 2.35-1.492 3.146C9.57 23.812 10.763 24.009 12.017 24.009c6.624 0 11.99-5.367 11.99-11.988C24.007 5.367 18.641.001.012.001z.017 0z"/>
                        </svg>
                    </a>
                </div>
                
                <div class="mb-6">
                    <p class="text-yellow-400 text-lg font-medium">+4876455490</p>
                    <p class="text-gray-400 text-sm">Contact us for premium luxury vehicles</p>
                </div>
                
                <div class="pt-6 border-t border-gray-800">
                    <p class="text-gray-400 text-sm">
                        © 2025 LuxeMotors. All rights reserved. | Luxury vehicles delivered with excellence
                    </p>
                </div>
            </div>
        </div>
    </footer>

    <!-- Simple Scripts and Styles -->
    <script>
        // Video handling and smooth scrolling
        document.addEventListener('DOMContentLoaded', function() {
            // Smooth scroll behavior
            document.documentElement.style.scrollBehavior = 'smooth';
            
            // Handle hero video
            const video = document.getElementById('heroVideo');
            const debugDiv = document.getElementById('videoDebug');
            
            if (video) {
                console.log('Video element found, attempting to load...');
                
                // Check all video sources
                const sources = video.querySelectorAll('source');
                sources.forEach((source, index) => {
                    console.log(`Video source ${index + 1}: ${source.src}`);
                });
                
                // Set timeout to show debug message if video doesn't load
                let videoLoaded = false;
                setTimeout(() => {
                    if (!videoLoaded && debugDiv) {
                        debugDiv.style.display = 'flex';
                        console.log('Video failed to load after 3 seconds');
                    }
                }, 3000);
                
                // Video event listeners
                video.addEventListener('loadstart', function() {
                    console.log('Video loading started...');
                });
                
                video.addEventListener('loadeddata', function() {
                    console.log('Video loaded successfully!');
                    videoLoaded = true;
                    if (debugDiv) debugDiv.style.display = 'none';
                });
                
                video.addEventListener('canplay', function() {
                    console.log('Video can start playing');
                    videoLoaded = true;
                    this.play().catch(function(error) {
                        console.log('Video autoplay failed:', error);
                    });
                });
                
                // Handle video errors
                video.addEventListener('error', function(e) {
                    console.error('Video failed to load:', e);
                    console.error('Video error details:', this.error);
                    if (debugDiv) debugDiv.style.display = 'flex';
                });
                
                // Force load attempt
                video.load();
            } else {
                console.log('Video element not found');
            }
        });
    </script>

    <style>
        /* Clean animations */
        .transition-all { transition: all 0.3s ease; }
        .transition-colors { transition: color 0.3s ease, background-color 0.3s ease; }
        .transition-transform { transition: transform 0.3s ease; }
        
        /* Smooth scroll */
        html { scroll-behavior: smooth; }
        
        /* Clean hover effects */
        .group:hover .group-hover\:scale-105 { transform: scale(1.05); }
        .group:hover .group-hover\:text-yellow-400 { color: #fbbf24; }
    </style>
</body>
</html>