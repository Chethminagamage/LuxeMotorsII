<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $brandName }} Vehicles | LuxeMotors</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&family=Orbitron:wght@400;700;900&display=swap" rel="stylesheet">
</head>
<body class="font-inter bg-gray-50 text-gray-900">
    <!-- Header -->
    <header class="bg-white shadow-lg sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center py-4">
                <a href="{{ route('home') }}" class="flex items-center text-2xl font-bold text-yellow-600 hover:text-yellow-700 transition-colors">
                    🏆 LuxeMotors
                </a>
                
                <nav class="hidden md:flex space-x-8">
                    <a href="{{ route('home') }}" class="text-gray-700 hover:text-yellow-600 font-medium transition-colors">Home</a>
                    <a href="{{ route('brands.index') }}" class="text-yellow-600 font-medium">Browse by Brand</a>
                    <a href="#inventory" class="text-gray-700 hover:text-yellow-600 font-medium transition-colors">Inventory</a>
                    <a href="#about" class="text-gray-700 hover:text-yellow-600 font-medium transition-colors">About</a>
                    <a href="#contact" class="text-gray-700 hover:text-yellow-600 font-medium transition-colors">Contact</a>
                </nav>
                
                <div class="flex items-center space-x-4">
                    @auth
                        <!-- Cart & Wishlist Icons with Counts -->
                        <a href="{{ route('cart.index') }}" class="relative text-gray-700 hover:text-yellow-600 transition-colors">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4m0 0L7 13m0 0l-1.5 6M7 13l-1.5-6m0 0h12.5M17 13v6a2 2 0 01-2 2H9a2 2 0 01-2-2v-6m8 0V9a2 2 0 00-2-2H9a2 2 0 00-2 2v4.01"></path>
                            </svg>
                            @if(Auth::user()->cart && Auth::user()->cart->items->count() > 0)
                                <span class="absolute -top-2 -right-2 bg-red-500 text-white text-xs rounded-full h-5 w-5 flex items-center justify-center">
                                    {{ Auth::user()->cart->items->sum('quantity') }}
                                </span>
                            @endif
                        </a>
                        
                        <a href="{{ route('wishlist.index') }}" class="relative text-gray-700 hover:text-yellow-600 transition-colors">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>
                            </svg>
                            @if(Auth::user()->wishlist && Auth::user()->wishlist->items->count() > 0)
                                <span class="absolute -top-2 -right-2 bg-red-500 text-white text-xs rounded-full h-5 w-5 flex items-center justify-center">
                                    {{ Auth::user()->wishlist->items->count() }}
                                </span>
                            @endif
                        </a>
                        
                        <!-- User Dropdown -->
                        <div class="relative group">
                            <button class="flex items-center space-x-2 bg-white border border-gray-300 text-gray-700 px-4 py-2 rounded-md font-medium hover:bg-gray-50 transition-colors">
                                <span>{{ explode(' ', Auth::user()->name ?? 'User')[0] }}</span>
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                                </svg>
                            </button>
                            
                            <div class="absolute right-0 mt-2 w-48 bg-white border border-gray-200 rounded-md shadow-lg opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all z-50">
                                <a href="{{ route('dashboard') }}" class="block px-4 py-2 text-gray-700 hover:bg-gray-100">Dashboard</a>
                                <a href="{{ route('customer.orders') }}" class="block px-4 py-2 text-gray-700 hover:bg-gray-100">My Orders</a>
                                <a href="{{ route('profile.show') }}" class="block px-4 py-2 text-gray-700 hover:bg-gray-100">Profile</a>
                                <div class="border-t border-gray-100"></div>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="block w-full text-left px-4 py-2 text-gray-700 hover:bg-gray-100">Sign Out</button>
                                </form>
                            </div>
                        </div>
                    @else
                        <a href="{{ route('login') }}" class="bg-white border border-gray-300 text-gray-700 px-4 py-2 rounded-md font-medium hover:bg-gray-50 hover:-translate-y-0.5 transition-all">
                            LOGIN / SIGN UP
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <!-- Breadcrumb -->
        <nav class="mb-8">
            <div class="flex items-center space-x-2 text-sm text-gray-600">
                <a href="{{ route('home') }}" class="hover:text-yellow-600 transition-colors">Home</a>
                <span>/</span>
                <a href="{{ route('brands.index') }}" class="hover:text-yellow-600 transition-colors">Brands</a>
                <span>/</span>
                <span class="text-gray-900 font-medium">{{ $brandName }}</span>
            </div>
        </nav>

        <!-- Page Header -->
        <div class="text-center mb-8">
            <h1 class="text-4xl md:text-5xl font-bold text-gray-900 mb-4">
                {{ $brandName }} Vehicles
            </h1>
            <p class="text-lg text-gray-600">
                Explore our collection of {{ $brandName }} luxury vehicles
            </p>
        </div>

        <!-- Filters -->
        <div class="bg-white rounded-xl shadow-lg p-6 mb-8">
            <form method="GET" action="{{ route('brands.show', strtolower(str_replace(' ', '-', $brandName))) }}" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 xl:grid-cols-5 gap-4">
                <!-- Year Filter -->
                <div>
                    <label for="year" class="block text-sm font-medium text-gray-700 mb-2">Year</label>
                    <select name="year" id="year" class="w-full border border-gray-300 rounded-md px-3 py-2 focus:ring-yellow-500 focus:border-yellow-500">
                        <option value="">Any Year</option>
                        @foreach($years as $year)
                            <option value="{{ $year }}" {{ request('year') == $year ? 'selected' : '' }}>
                                {{ $year }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Price Range -->
                <div>
                    <label for="price_min" class="block text-sm font-medium text-gray-700 mb-2">Min Price</label>
                    <input type="number" name="price_min" id="price_min" placeholder="Min Price" value="{{ request('price_min') }}" 
                           class="w-full border border-gray-300 rounded-md px-3 py-2 focus:ring-yellow-500 focus:border-yellow-500">
                </div>

                <div>
                    <label for="price_max" class="block text-sm font-medium text-gray-700 mb-2">Max Price</label>
                    <input type="number" name="price_max" id="price_max" placeholder="Max Price" value="{{ request('price_max') }}" 
                           class="w-full border border-gray-300 rounded-md px-3 py-2 focus:ring-yellow-500 focus:border-yellow-500">
                </div>

                <!-- Fuel Type -->
                <div>
                    <label for="fuel_type" class="block text-sm font-medium text-gray-700 mb-2">Fuel Type</label>
                    <select name="fuel_type" id="fuel_type" class="w-full border border-gray-300 rounded-md px-3 py-2 focus:ring-yellow-500 focus:border-yellow-500">
                        <option value="">Any Fuel Type</option>
                        @foreach($fuelTypes as $fuelType)
                            <option value="{{ $fuelType }}" {{ request('fuel_type') == $fuelType ? 'selected' : '' }}>
                                {{ ucfirst($fuelType) }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Body Type -->
                <div>
                    <label for="body_type" class="block text-sm font-medium text-gray-700 mb-2">Body Type</label>
                    <select name="body_type" id="body_type" class="w-full border border-gray-300 rounded-md px-3 py-2 focus:ring-yellow-500 focus:border-yellow-500">
                        <option value="">Any Body Type</option>
                        @foreach($bodyTypes as $bodyType)
                            <option value="{{ $bodyType }}" {{ request('body_type') == $bodyType ? 'selected' : '' }}>
                                {{ ucfirst($bodyType) }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Filter Buttons -->
                <div class="md:col-span-2 lg:col-span-4 xl:col-span-5 flex justify-center space-x-4 mt-4">
                    <button type="submit" class="bg-yellow-600 text-white px-6 py-2 rounded-md font-medium hover:bg-yellow-700 transition-colors">
                        Apply Filters
                    </button>
                    <a href="{{ route('brands.show', strtolower(str_replace(' ', '-', $brandName))) }}" class="bg-gray-300 text-gray-700 px-6 py-2 rounded-md font-medium hover:bg-gray-400 transition-colors">
                        Clear Filters
                    </a>
                </div>
            </form>
        </div>

        <!-- Sorting -->
        <div class="flex justify-between items-center mb-6">
            <div class="text-gray-600">
                Showing {{ $products->count() }} of {{ $products->total() }} vehicles
            </div>
            
            <div class="flex items-center space-x-2">
                <span class="text-sm text-gray-600">Sort by:</span>
                <select onchange="window.location.href = updateUrlParameter(window.location.href, 'sort', this.value)" 
                        class="border border-gray-300 rounded-md px-3 py-1 text-sm focus:ring-yellow-500 focus:border-yellow-500">
                    <option value="created_at" {{ request('sort') == 'created_at' || !request('sort') ? 'selected' : '' }}>Newest First</option>
                    <option value="price_low" {{ request('sort') == 'price_low' ? 'selected' : '' }}>Price: Low to High</option>
                    <option value="price_high" {{ request('sort') == 'price_high' ? 'selected' : '' }}>Price: High to Low</option>
                    <option value="year_new" {{ request('sort') == 'year_new' ? 'selected' : '' }}>Year: Newest First</option>
                    <option value="year_old" {{ request('sort') == 'year_old' ? 'selected' : '' }}>Year: Oldest First</option>
                    <option value="mileage" {{ request('sort') == 'mileage' ? 'selected' : '' }}>Mileage: Low to High</option>
                </select>
            </div>
        </div>

        <!-- Products Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6 mb-8">
            @forelse($products as $product)
                <div class="bg-white rounded-xl shadow-lg overflow-hidden hover:shadow-xl transition-shadow duration-300">
                    <!-- Product Image -->
                    <div class="h-48 bg-gray-200 overflow-hidden">
                        @if($product->main_image)
                            <img src="{{ asset('storage/' . $product->main_image) }}" 
                                 alt="{{ $product->getFullNameAttribute() }}" 
                                 class="w-full h-full object-cover hover:scale-105 transition-transform duration-300">
                        @else
                            <div class="w-full h-full flex items-center justify-center text-gray-400">
                                <span class="text-4xl">🚗</span>
                            </div>
                        @endif
                    </div>

                    <!-- Product Details -->
                    <div class="p-6">
                        <h3 class="text-lg font-bold text-gray-900 mb-2">
                            {{ $product->getFullNameAttribute() }}
                        </h3>
                        
                        <div class="space-y-2 mb-4">
                            @if($product->year)
                                <div class="flex justify-between text-sm">
                                    <span class="text-gray-600">Year:</span>
                                    <span class="font-medium">{{ $product->year }}</span>
                                </div>
                            @endif
                            
                            @if($product->mileage)
                                <div class="flex justify-between text-sm">
                                    <span class="text-gray-600">Mileage:</span>
                                    <span class="font-medium">{{ number_format($product->mileage) }} km</span>
                                </div>
                            @endif
                            
                            @if($product->fuel_type)
                                <div class="flex justify-between text-sm">
                                    <span class="text-gray-600">Fuel:</span>
                                    <span class="font-medium">{{ ucfirst($product->fuel_type) }}</span>
                                </div>
                            @endif
                        </div>

                        <div class="flex justify-between items-center">
                            <div class="text-2xl font-bold text-yellow-600">
                                ${{ number_format($product->price, 0) }}
                            </div>
                            <a href="{{ route('product.show', $product->_id) }}" class="bg-yellow-600 text-white px-4 py-2 rounded-md font-medium hover:bg-yellow-700 transition-colors">
                                View Details
                            </a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-span-full text-center py-12">
                    <div class="text-gray-500">
                        <h3 class="text-xl font-semibold mb-2">No vehicles found</h3>
                        <p>Try adjusting your filters or browse other brands.</p>
                        <a href="{{ route('brands.index') }}" class="inline-block mt-4 bg-yellow-600 text-white px-6 py-2 rounded-md font-medium hover:bg-yellow-700 transition-colors">
                            Browse All Brands
                        </a>
                    </div>
                </div>
            @endforelse
        </div>

        <!-- Pagination -->
        @if($products->hasPages())
            <div class="flex justify-center">
                {{ $products->links() }}
            </div>
        @endif
    </div>

    <!-- Footer -->
    <footer class="bg-gray-800 text-white mt-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 text-center">
            <div class="text-2xl font-bold text-yellow-600 mb-4">🏆 LuxeMotors</div>
            <p class="text-gray-300 mb-4 font-semibold">+947645455050</p>
            
            <div class="max-w-4xl mx-auto text-gray-400 text-sm space-y-3 mb-6">
                <p>LuxeMotors is authorised and regulated by the Financial Conduct Authority ("FCA") under Firm Reference Number (FRN) 660610. We are a credit broker not a lender and we do not charge a fee for our credit broking services.</p>
                <p>We can introduce you to a limited number of lenders and their finance products which may have different interest rates and charges. Whichever lender we introduce you to, we will typically receive commission from them, calculated by reference to the amount you borrow.</p>
            </div>
            
            <div class="flex justify-center space-x-4">
                <a href="#" class="w-10 h-10 bg-gray-600 rounded-full flex items-center justify-center text-white hover:bg-yellow-600 transition-colors">📘</a>
                <a href="#" class="w-10 h-10 bg-gray-600 rounded-full flex items-center justify-center text-white hover:bg-yellow-600 transition-colors">📺</a>
                <a href="#" class="w-10 h-10 bg-gray-600 rounded-full flex items-center justify-center text-white hover:bg-yellow-600 transition-colors">💼</a>
                <a href="#" class="w-10 h-10 bg-gray-600 rounded-full flex items-center justify-center text-white hover:bg-yellow-600 transition-colors">📷</a>
            </div>
        </div>
    </footer>

    <script>
        function updateUrlParameter(url, param, paramVal) {
            var newAdditionalURL = "";
            var tempArray = url.split("?");
            var baseURL = tempArray[0];
            var additionalURL = tempArray[1];
            var temp = "";
            if (additionalURL) {
                tempArray = additionalURL.split("&");
                for (var i = 0; i < tempArray.length; i++) {
                    if (tempArray[i].split('=')[0] != param) {
                        newAdditionalURL += temp + tempArray[i];
                        temp = "&";
                    }
                }
            }
            var rows_txt = temp + "" + param + "=" + paramVal;
            return baseURL + "?" + newAdditionalURL + rows_txt;
        }
    </script>
</body>
</html>