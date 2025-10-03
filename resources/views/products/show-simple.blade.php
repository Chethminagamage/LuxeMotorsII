<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $product->brand ?? 'Unknown' }} {{ $product->model ?? 'Vehicle' }} | LuxeMotors</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans bg-gray-50 text-gray-900">
    <!-- Header -->
    <header class="bg-white shadow-lg sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 py-4">
            <div class="flex justify-between items-center">
                <a href="{{ route('home') }}" class="text-2xl font-bold text-yellow-600">
                    🏆 LuxeMotors
                </a>
                <nav class="hidden md:flex space-x-8">
                    <a href="{{ route('home') }}" class="text-gray-700 hover:text-yellow-600">Home</a>
                    <a href="{{ route('brands.index') }}" class="text-gray-700 hover:text-yellow-600">Brands</a>
                </nav>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <div class="max-w-7xl mx-auto px-4 py-8">
        <!-- Breadcrumb -->
        <nav class="mb-8">
            <div class="flex items-center space-x-2 text-sm text-gray-600">
                <a href="{{ route('home') }}" class="hover:text-yellow-600">Home</a>
                <span>/</span>
                <a href="{{ route('brands.index') }}" class="hover:text-yellow-600">Brands</a>
                @if($product->brand)
                    <span>/</span>
                    <span class="text-gray-900 font-medium">{{ $product->brand }}</span>
                @endif
            </div>
        </nav>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">
            <!-- Product Images -->
            <div class="space-y-4">
                <div class="aspect-w-16 aspect-h-12 bg-gray-200 rounded-xl overflow-hidden">
                    @if(isset($product->main_image) && $product->main_image)
                        <img src="{{ asset('storage/' . $product->main_image) }}" 
                             alt="{{ $product->brand ?? 'Unknown' }} {{ $product->model ?? 'Vehicle' }}" 
                             class="w-full h-96 object-cover rounded-xl">
                    @else
                        <div class="w-full h-96 flex items-center justify-center text-gray-400 bg-gray-200 rounded-xl">
                            <span class="text-6xl">🚗</span>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Product Details -->
            <div class="space-y-8">
                <!-- Header -->
                <div>
                    <h1 class="text-4xl font-bold text-gray-900 mb-2">
                        {{ ($product->year ?? '') }} {{ ($product->brand ?? '') }} {{ ($product->model ?? '') }}
                    </h1>
                    <p class="text-2xl font-bold text-red-600">
                        ${{ number_format($product->price ?? 0, 0) }}
                    </p>
                    <p class="text-gray-600 mt-2">
                        {{ $product->location ?? 'Colombo, Sri Lanka' }}
                    </p>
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
                            <span class="text-gray-600">Status:</span>
                            <span class="font-medium text-green-600">{{ ucfirst($product->status ?? 'Available') }}</span>
                        </div>
                    </div>
                </div>

                <!-- About This Car -->
                @if(isset($product->description) && $product->description)
                <div class="bg-white rounded-xl p-6 shadow-sm border">
                    <h3 class="text-xl font-bold text-gray-900 mb-4">About This Car</h3>
                    <p class="text-gray-700 leading-relaxed">{{ $product->description }}</p>
                </div>
                @endif

                <!-- Action Buttons -->
                <div class="space-y-3">
                    <button class="w-full bg-gray-800 text-white py-4 rounded-lg font-semibold hover:bg-gray-900 transition-colors">
                        Contact Dealer
                    </button>
                    <button class="w-full border-2 border-red-500 text-red-500 py-4 rounded-lg font-semibold hover:bg-red-50 transition-colors">
                        Add to Wishlist
                    </button>
                </div>
            </div>
        </div>

        <!-- Related Products -->
        @if(isset($relatedProducts) && $relatedProducts->count() > 0)
        <div class="mt-16">
            <h2 class="text-3xl font-bold text-gray-900 mb-8">Related Vehicles</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach($relatedProducts as $relatedProduct)
                    <a href="{{ route('product.show', $relatedProduct->_id) }}" class="bg-white rounded-xl shadow-lg overflow-hidden hover:shadow-xl transition-shadow">
                        <div class="h-48 bg-gray-200 overflow-hidden">
                            @if(isset($relatedProduct->main_image) && $relatedProduct->main_image)
                                <img src="{{ asset('storage/' . $relatedProduct->main_image) }}" 
                                     alt="{{ $relatedProduct->brand ?? 'Car' }}" 
                                     class="w-full h-full object-cover hover:scale-105 transition-transform duration-300">
                            @else
                                <div class="w-full h-full flex items-center justify-center text-gray-400">
                                    <span class="text-4xl">🚗</span>
                                </div>
                            @endif
                        </div>
                        <div class="p-4">
                            <h3 class="text-lg font-bold text-gray-900 mb-2">
                                {{ ($relatedProduct->year ?? '') }} {{ ($relatedProduct->brand ?? '') }} {{ ($relatedProduct->model ?? '') }}
                            </h3>
                            <div class="text-xl font-bold text-yellow-600">
                                ${{ number_format($relatedProduct->price ?? 0, 0) }}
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
        <div class="max-w-7xl mx-auto px-4 py-12 text-center">
            <div class="text-2xl font-bold text-yellow-600 mb-4">🏆 LuxeMotors</div>
            <p class="text-gray-300 mb-4">+947645455050</p>
        </div>
    </footer>
</body>
</html>