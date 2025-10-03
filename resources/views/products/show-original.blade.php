<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ ($product->year ?? '') }} {{ ($product->brand ?? '') }} {{ ($product->model ?? '') }} | LuxeMotors</title>
    @livewireStyles
                                {{ ($relatedProduct->year ?? '') }} {{ ($relatedProduct->brand ?? '') }} {{ ($relatedProduct->model ?? '') }}
                            </h3>
                            <div class="text-xl font-bold text-yellow-600">
                                ${{ number_format($relatedProduct->price ?? 0, 0) }}
                            </div>otors</title>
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
                    <a href="{{ route('brands.index') }}" class="text-gray-700 hover:text-yellow-600 font-medium transition-colors">Browse by Brand</a>
                    <a href="#inventory" class="text-gray-700 hover:text-yellow-600 font-medium transition-colors">Inventory</a>
                    <a href="#about" class="text-gray-700 hover:text-yellow-600 font-medium transition-colors">About</a>
                    <a href="#contact" class="text-gray-700 hover:text-yellow-600 font-medium transition-colors">Contact</a>
                </nav>
                
                <div class="flex items-center space-x-4">
                    <!-- Livewire Cart & Wishlist Counts -->
                    <livewire:navigation.cart-wishlist-counts />
                        
                    @auth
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
                <a href="{{ route('brands.show', strtolower(str_replace([' ', '-'], '-', $product->brand))) }}" class="hover:text-yellow-600 transition-colors">{{ $product->brand }}</a>
                <span>/</span>
                <span class="text-gray-900 font-medium">{{ $product->model }}</span>
            </div>
        </nav>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">
            <!-- Product Images -->
            <div class="space-y-4">
                <!-- Main Image -->
                <div class="aspect-w-16 aspect-h-12 bg-gray-200 rounded-xl overflow-hidden">
                    @if($product->main_image)
                        <img src="{{ asset('storage/' . $product->main_image) }}" 
                             alt="{{ ($product->year ?? '') }} {{ ($product->brand ?? '') }} {{ ($product->model ?? '') }}" 
                             class="w-full h-96 object-cover rounded-xl">
                    @else
                        <div class="w-full h-96 flex items-center justify-center text-gray-400 bg-gray-200 rounded-xl">
                            <svg class="w-24 h-24" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 9l-7 7-7-7"></path>
                            </svg>
                            <span class="ml-2 text-lg">No Image Available</span>
                        </div>
                    @endif
                </div>

                <!-- Gallery Images -->
                @if($product->gallery_images && is_array($product->gallery_images) && count($product->gallery_images) > 0)
                <div class="grid grid-cols-4 gap-4">
                    @foreach(array_slice($product->gallery_images, 0, 4) as $image)
                        <div class="aspect-square bg-gray-200 rounded-lg overflow-hidden cursor-pointer hover:opacity-75 transition-opacity">
                            <img src="{{ asset('storage/' . $image) }}" 
                                 alt="Gallery image" 
                                 class="w-full h-full object-cover">
                        </div>
                    @endforeach
                </div>
                @endif
            </div>

            <!-- Product Details -->
            <div class="space-y-8">
                <!-- Header -->
                <div>
                    <h1 class="text-4xl font-bold text-gray-900 mb-2">{{ ($product->year ?? '') }} {{ ($product->brand ?? '') }} {{ ($product->model ?? '') }}</h1>
                    <p class="text-2xl font-bold text-red-600">${{ number_format($product->price ?? 0, 0) }}</p>
                    <p class="text-gray-600 mt-2">{{ $product->location ?? 'Colombo, Sri Lanka' }}</p>
                </div>

                <!-- Quick Stats -->
                <div class="grid grid-cols-2 gap-4">
                    <div class="bg-white p-4 rounded-lg shadow-sm border">
                        <div class="text-sm text-gray-600">Mileage</div>
                        <div class="text-lg font-semibold">{{ number_format($product->mileage ?? 0) }} KM</div>
                    </div>
                    <div class="bg-white p-4 rounded-lg shadow-sm border">
                        <div class="text-sm text-gray-600">Engine</div>
                        <div class="text-lg font-semibold">{{ $product->engine ?? 'N/A' }}</div>
                    </div>
                    <div class="bg-white p-4 rounded-lg shadow-sm border">
                        <div class="text-sm text-gray-600">Fuel</div>
                        <div class="text-lg font-semibold">{{ ucfirst($product->fuel_type ?? 'Petrol') }}</div>
                    </div>
                    <div class="bg-white p-4 rounded-lg shadow-sm border">
                        <div class="text-sm text-gray-600">Gearbox</div>
                        <div class="text-lg font-semibold">{{ ucfirst($product->gearbox ?? 'Automatic') }}</div>
                    </div>
                </div>

                <!-- Vehicle Details -->
                <div class="bg-white rounded-xl p-6 shadow-sm border">
                    <h3 class="text-xl font-bold text-gray-900 mb-4">Vehicle Details</h3>
                    <div class="grid grid-cols-2 gap-4 text-sm">
                        <div class="flex justify-between">
                            <span class="text-gray-600">Brand:</span>
                            <span class="font-medium">{{ $product->brand ?? 'N/A' }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Model:</span>
                            <span class="font-medium">{{ $product->model ?? 'N/A' }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Year:</span>
                            <span class="font-medium">{{ $product->year ?? 'N/A' }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Color:</span>
                            <span class="font-medium">{{ $product->color ?? 'N/A' }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Body Type:</span>
                            <span class="font-medium">{{ ucfirst($product->body_type ?? 'N/A') }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Doors:</span>
                            <span class="font-medium">{{ $product->doors ?? 'N/A' }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Seats:</span>
                            <span class="font-medium">{{ $product->seats ?? 'N/A' }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Location:</span>
                            <span class="font-medium">{{ $product->location ?? 'Colombo, Sri Lanka' }}</span>
                        </div>
                    </div>
                </div>

                <!-- Engine & Performance -->
                <div class="bg-white rounded-xl p-6 shadow-sm border">
                    <h3 class="text-xl font-bold text-gray-900 mb-4">Engine & Performance</h3>
                    <div class="space-y-3">
                        <div class="flex items-center">
                            <div class="w-8 h-8 bg-red-100 rounded-full flex items-center justify-center mr-3">
                                <span class="text-red-600 text-sm">🔧</span>
                            </div>
                            <div>
                                <span class="text-gray-600">Engine:</span>
                                <span class="font-medium ml-2">{{ $product->engine ?? '4.0L V8' }}</span>
                            </div>
                        </div>
                        <div class="flex items-center">
                            <div class="w-8 h-8 bg-blue-100 rounded-full flex items-center justify-center mr-3">
                                <span class="text-blue-600 text-sm">⛽</span>
                            </div>
                            <div>
                                <span class="text-gray-600">Fuel Type:</span>
                                <span class="font-medium ml-2">{{ ucfirst($product->fuel_type ?? 'Petrol') }}</span>
                            </div>
                        </div>
                        <div class="flex items-center">
                            <div class="w-8 h-8 bg-purple-100 rounded-full flex items-center justify-center mr-3">
                                <span class="text-purple-600 text-sm">⚙️</span>
                            </div>
                            <div>
                                <span class="text-gray-600">Transmission:</span>
                                <span class="font-medium ml-2">{{ ucfirst($product->gearbox ?? 'Automatic') }}</span>
                            </div>
                        </div>
                        <div class="flex items-center">
                            <div class="w-8 h-8 bg-red-100 rounded-full flex items-center justify-center mr-3">
                                <span class="text-red-600 text-sm">🚗</span>
                            </div>
                            <div>
                                <span class="text-gray-600">Drive:</span>
                                <span class="font-medium ml-2">{{ strtoupper($product->drive ?? 'AWD') }}</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- About This Car -->
                @if($product->description)
                <div class="bg-white rounded-xl p-6 shadow-sm border">
                    <h3 class="text-xl font-bold text-gray-900 mb-4">About This Car</h3>
                    <p class="text-gray-700 leading-relaxed">{{ $product->description }}</p>
                </div>
                @endif

                <!-- Action Buttons - Livewire Component -->
                <livewire:product-actions :product-id="$product->_id" />

                <!-- Publication Settings -->
                <div class="bg-green-50 border border-green-200 rounded-lg p-4">
                    <div class="flex items-center">
                        <span class="text-green-600 mr-2">✓</span>
                        <span class="font-medium text-green-800">Published on Website</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Related Products -->
        @if($relatedProducts->count() > 0)
        <div class="mt-16">
            <h2 class="text-3xl font-bold text-gray-900 mb-8">Related Vehicles</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach($relatedProducts as $relatedProduct)
                    <a href="{{ route('product.show', $relatedProduct->_id) }}" class="bg-white rounded-xl shadow-lg overflow-hidden hover:shadow-xl transition-shadow duration-300">
                        <!-- Product Image -->
                        <div class="h-48 bg-gray-200 overflow-hidden">
                            @if($relatedProduct->main_image)
                                <img src="{{ asset('storage/' . $relatedProduct->main_image) }}" 
                                     alt="{{ ($relatedProduct->year ?? '') }} {{ ($relatedProduct->brand ?? '') }} {{ ($relatedProduct->model ?? '') }}" 
                                     class="w-full h-full object-cover hover:scale-105 transition-transform duration-300">
                            @else
                                <div class="w-full h-full flex items-center justify-center text-gray-400">
                                    <span class="text-4xl">🚗</span>
                                </div>
                            @endif
                        </div>

                        <!-- Product Details -->
                        <div class="p-4">
                            <h3 class="text-lg font-bold text-gray-900 mb-2">
                                {{ $relatedProduct->getFullNameAttribute() }}
                            </h3>
                            <div class="text-xl font-bold text-yellow-600">
                                ${{ number_format($relatedProduct->price, 0) }}
                            </div>
                            <div class="text-sm text-gray-600 mt-1">
                                {{ number_format($relatedProduct->mileage ?? 0) }} km
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>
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
        // Image gallery functionality (can be enhanced with a lightbox)
        document.querySelectorAll('[data-gallery-item]').forEach(item => {
            item.addEventListener('click', function() {
                const mainImage = document.querySelector('[data-main-image]');
                if (mainImage) {
                    mainImage.src = this.src;
                }
            });
        });

        // Add to Cart functionality
        const addToCartBtn = document.getElementById('addToCartBtn');
        if (addToCartBtn) {
            addToCartBtn.addEventListener('click', function() {
                const productId = this.getAttribute('data-product-id');
                const btnText = this.querySelector('.btn-text');
                const loading = this.querySelector('.loading');
                
                // Disable button and show loading
                this.disabled = true;
                btnText.classList.add('hidden');
                loading.classList.remove('hidden');
                
                fetch(`/product/${productId}/add-to-cart`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '{{ csrf_token() }}'
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        showNotification(data.message, 'success');
                        // Update button text to indicate success
                        btnText.textContent = 'Added to Cart!';
                        setTimeout(() => {
                            btnText.textContent = 'Buy Now';
                        }, 2000);
                    } else {
                        showNotification(data.message, 'error');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    showNotification('Failed to add product to cart', 'error');
                })
                .finally(() => {
                    // Re-enable button and hide loading
                    this.disabled = false;
                    btnText.classList.remove('hidden');
                    loading.classList.add('hidden');
                });
            });
        }

        // Add to Wishlist functionality
        const addToWishlistBtn = document.getElementById('addToWishlistBtn');
        if (addToWishlistBtn) {
            addToWishlistBtn.addEventListener('click', function() {
                const productId = this.getAttribute('data-product-id');
                const btnText = this.querySelector('.btn-text');
                const loading = this.querySelector('.loading');
                
                // Disable button and show loading
                this.disabled = true;
                btnText.classList.add('hidden');
                loading.classList.remove('hidden');
                
                fetch(`/product/${productId}/add-to-wishlist`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '{{ csrf_token() }}'
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        showNotification(data.message, 'success');
                        // Update button text and style to indicate success
                        btnText.textContent = 'Added to Wishlist!';
                        this.classList.remove('border-red-500', 'text-red-500', 'hover:bg-red-50');
                        this.classList.add('border-green-500', 'text-green-500', 'hover:bg-green-50');
                        setTimeout(() => {
                            btnText.textContent = 'In Wishlist';
                        }, 2000);
                    } else {
                        showNotification(data.message, 'error');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    showNotification('Failed to add product to wishlist', 'error');
                })
                .finally(() => {
                    // Re-enable button and hide loading
                    this.disabled = false;
                    btnText.classList.remove('hidden');
                    loading.classList.add('hidden');
                });
            });
        }

        // Notification system
        function showNotification(message, type = 'success') {
            // Remove existing notifications
            const existingNotifications = document.querySelectorAll('.notification');
            existingNotifications.forEach(n => n.remove());

            // Create notification element
            const notification = document.createElement('div');
            notification.className = `notification fixed top-4 right-4 px-6 py-3 rounded-lg shadow-lg text-white z-50 transform transition-transform duration-300 ${
                type === 'success' ? 'bg-green-500' : 'bg-red-500'
            }`;
            notification.textContent = message;

            // Add to DOM
            document.body.appendChild(notification);

            // Animate in
            setTimeout(() => {
                notification.style.transform = 'translateX(0)';
            }, 100);

            // Auto remove after 3 seconds
            setTimeout(() => {
                notification.style.transform = 'translateX(100%)';
                setTimeout(() => {
                    notification.remove();
                }, 300);
            }, 3000);
        }
    </script>

    @livewireScripts
    <script src="//unpkg.com/alpinejs" defer></script>
</body>
</html>