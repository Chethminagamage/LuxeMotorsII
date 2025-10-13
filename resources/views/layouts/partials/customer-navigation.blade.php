<style>
    @import url('https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600;700;800;900&display=swap');
    
    * {
        font-family: 'Montserrat', sans-serif;
    }
    
    /* Hamburger Menu Styles */
    .hamburger {
        display: flex;
        flex-direction: column;
        cursor: pointer;
        padding: 4px;
    }
    
    .hamburger span {
        width: 25px;
        height: 3px;
        background: #333;
        margin: 3px 0;
        transition: 0.3s;
        border-radius: 2px;
    }
    
    .hamburger.active span:nth-child(1) {
        transform: rotate(-45deg) translate(-5px, 6px);
    }
    
    .hamburger.active span:nth-child(2) {
        opacity: 0;
    }
    
    .hamburger.active span:nth-child(3) {
        transform: rotate(45deg) translate(-5px, -6px);
    }
    
    .mobile-menu {
        position: fixed;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100vh;
        background: white;
        z-index: 1000;
        transition: left 0.3s ease;
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
    }
    
    /* Ensure hamburger is hidden on desktop */
    @media (min-width: 768px) {
        .hamburger {
            display: none !important;
        }
    }
    
    .mobile-menu.active {
        left: 0;
    }
    
    .mobile-menu a {
        color: #333;
        text-decoration: none;
        font-size: 1.5rem;
        font-weight: 600;
        margin: 1rem 0;
        transition: color 0.3s ease;
    }
    
    .mobile-menu a:hover {
        color: #f59e0b;
    }
    
    /* User Dropdown Styles */
    .user-dropdown {
        opacity: 0;
        transform: translateY(-10px) scale(0.95);
        transition: all 0.2s cubic-bezier(0.25, 0.46, 0.45, 0.94);
        pointer-events: none;
    }
    
    .user-dropdown.active {
        opacity: 1;
        transform: translateY(0) scale(1);
        pointer-events: auto;
    }
</style>

<nav class="bg-white shadow-sm fixed w-full top-0 z-50">
    <div class="container mx-auto px-6 py-4">
        <div class="flex items-center justify-between">
            {{-- Logo --}}
            <div class="flex items-center">
                <a href="{{ route('home') }}">
                    <img src="{{ asset('storage/logo.png') }}" alt="LuxeMotors Logo" class="h-12 w-auto object-contain">
                </a>
            </div>
            
            {{-- Desktop Navigation Links --}}
            <div class="hidden md:flex items-center space-x-8">
                <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'text-yellow-600' : 'text-gray-700 hover:text-yellow-600' }} font-medium transition-colors">Home</a>
                <a href="{{ route('brands.index') }}" class="{{ request()->routeIs('brands.*') ? 'text-yellow-600' : 'text-gray-700 hover:text-yellow-600' }} font-medium transition-colors">Brands</a>
                <a href="#" class="text-gray-700 hover:text-yellow-600 font-medium transition-colors">Services</a>
                <a href="{{ route('about') }}" class="{{ request()->routeIs('about') ? 'text-yellow-600' : 'text-gray-700 hover:text-yellow-600' }} font-medium transition-colors">About</a>
                <a href="{{ route('contact') }}" class="{{ request()->routeIs('contact') ? 'text-yellow-600' : 'text-gray-700 hover:text-yellow-600' }} font-medium transition-colors">Contact</a>
            </div>
            
            {{-- Right Side Elements --}}
            <div class="flex items-center space-x-4">
                {{-- Search Bar - Desktop Only --}}
                <div class="hidden md:block w-80">
                    <livewire:vehicle-search />
                </div>
                
                {{-- Cart & Wishlist Counts --}}
                <livewire:navigation.cart-wishlist-counts />
                
                {{-- User Dropdown - Desktop Only --}}
                <div class="relative hidden md:block">
                    <button onclick="toggleUserDropdown()" class="flex items-center text-gray-700 hover:text-yellow-600 transition-all duration-300 p-2">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                        </svg>
                    </button>
                    
                    {{-- Dropdown Menu --}}
                    <div id="userDropdown" class="user-dropdown absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-lg border z-50">
                        @auth('customer')
                            <div class="px-4 py-3 border-b">
                                <p class="text-sm text-gray-700 font-medium">Welcome!</p>
                                <p class="text-sm text-gray-500 truncate">{{ Auth::guard('customer')->user()->name }}</p>
                            </div>
                            <div class="py-1">
                                <a href="{{ route('profile.show') }}" class="flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                    </svg>
                                    Profile
                                </a>
                                <a href="{{ route('dashboard') }}" class="flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                                    </svg>
                                    Dashboard
                                </a>
                                <a href="{{ route('wishlist.index') }}" class="flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>
                                    </svg>
                                    Wishlist
                                </a>
                                <a href="{{ route('cart.index') }}" class="flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4m0 0L7 13m0 0l-1.5 6M7 13l-1.5-6m0 0h12.5M17 13v6a2 2 0 01-2 2H9a2 2 0 01-2-2v-6m8 0V9a2 2 0 00-2-2H9a2 2 0 00-2 2v4.01"></path>
                                    </svg>
                                    Cart
                                </a>
                                <div class="border-t my-1"></div>
                                <form method="POST" action="{{ route('logout') }}" class="block">
                                    @csrf
                                    <button type="submit" class="w-full flex items-center text-left px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
                                        </svg>
                                        Logout
                                    </button>
                                </form>
                            </div>
                        @else
                            <div class="py-1">
                                <a href="{{ route('login') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Login</a>
                                <a href="{{ route('register') }}" class="block px-4 py-2 text-sm text-white bg-yellow-500 hover:bg-yellow-600 font-medium">Sign Up</a>
                            </div>
                        @endauth
                    </div>
                </div>
                
                {{-- Hamburger Menu - Mobile Only (Hidden on screens larger than md) --}}
                <div class="hamburger block md:hidden" onclick="toggleMobileMenu()">
                    <span></span>
                    <span></span>
                    <span></span>
                </div>
            </div>
        </div>
    </div>

    {{-- Mobile Menu --}}
    <div class="mobile-menu" id="mobileMenu">
        <div class="absolute top-4 right-4">
            <div class="hamburger active" onclick="toggleMobileMenu()">
                <span></span>
                <span></span>
                <span></span>
            </div>
        </div>
        
        <div class="flex flex-col items-center space-y-6">
            <a href="{{ route('home') }}" onclick="toggleMobileMenu()">Home</a>
            <a href="{{ route('brands.index') }}" onclick="toggleMobileMenu()">Brands</a>
            <a href="#" onclick="toggleMobileMenu()">Services</a>
            <a href="{{ route('about') }}" onclick="toggleMobileMenu()">About</a>
            <a href="{{ route('contact') }}" onclick="toggleMobileMenu()">Contact</a>
            
            @auth('customer')
                <div class="flex flex-col items-center space-y-4 pt-4 border-t">
                    <span class="text-gray-700">Welcome, {{ Auth::guard('customer')->user()->name }}</span>
                    <a href="{{ route('dashboard') }}" onclick="toggleMobileMenu()" class="text-gray-700 hover:text-yellow-600 text-lg">Dashboard</a>
                    <a href="{{ route('profile.show') }}" onclick="toggleMobileMenu()" class="text-gray-700 hover:text-yellow-600 text-lg">Profile</a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="text-red-600 hover:text-red-700">Logout</button>
                    </form>
                </div>
            @else
                <div class="flex flex-col items-center space-y-4 pt-4 border-t">
                    <a href="{{ route('login') }}" onclick="toggleMobileMenu()" class="text-gray-700 hover:text-yellow-600 text-lg">LOGIN</a>
                    <a href="{{ route('register') }}" onclick="toggleMobileMenu()" class="bg-yellow-500 hover:bg-yellow-600 text-white px-6 py-3 rounded-lg font-medium">SIGN UP</a>
                </div>
            @endauth
        </div>
    </div>
</nav>

<script>
    // Hamburger menu toggle function
    function toggleMobileMenu() {
        const mobileMenu = document.getElementById('mobileMenu');
        const hamburgers = document.querySelectorAll('.hamburger');
        
        mobileMenu.classList.toggle('active');
        hamburgers.forEach(hamburger => {
            hamburger.classList.toggle('active');
        });
    }

    // User dropdown toggle function
    function toggleUserDropdown() {
        const dropdown = document.getElementById('userDropdown');
        dropdown.classList.toggle('active');
    }

    // Cart click handler
    function handleCartClick() {
        @auth('customer')
            // User is authenticated, proceed to cart
            window.location.href = '{{ route("cart.index") ?? "#" }}';
        @else
            // User is not authenticated, show login message
            alert('Please login first to access your cart.');
            window.location.href = '{{ route("login") }}';
        @endauth
    }

    // Close mobile menu and user dropdown when clicking outside
    document.addEventListener('click', (e) => {
        const mobileMenu = document.getElementById('mobileMenu');
        const hamburger = document.querySelector('.hamburger');
        const userDropdown = document.getElementById('userDropdown');
        const userButton = userDropdown?.previousElementSibling;
        
        // Close mobile menu
        if (mobileMenu && mobileMenu.classList.contains('active') && 
            !mobileMenu.contains(e.target) && 
            !hamburger.contains(e.target)) {
            toggleMobileMenu();
        }
        
        // Close user dropdown
        if (userDropdown && userDropdown.classList.contains('active') && 
            !userDropdown.contains(e.target) && 
            !userButton.contains(e.target)) {
            userDropdown.classList.remove('active');
        }
    });
</script>