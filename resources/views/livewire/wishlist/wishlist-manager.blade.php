<div>
    @if($message)
        <div class="fixed top-4 right-4 z-50 p-4 rounded-lg shadow-lg {{ $messageType === 'success' ? 'bg-green-100 text-green-800 border border-green-200' : 'bg-red-100 text-red-800 border border-red-200' }}"
             x-data="{ show: true }" 
             x-show="show" 
             x-transition 
             x-init="setTimeout(() => show = false, 3000)">
            {{ $message }}
        </div>
    @endif

    @if($wishlistItems->count() > 0)
        {{-- Wishlist Header --}}
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 mb-8">
            <div class="p-6 flex justify-between items-center">
                <div>
                    <h2 class="text-2xl font-bold text-gray-900">{{ $itemCount }} Vehicle{{ $itemCount > 1 ? 's' : '' }} Saved</h2>
                    <p class="text-gray-600 mt-1">Total estimated value: <span class="font-semibold">${{ number_format($totalValue, 0) }}</span></p>
                </div>
                <div class="flex space-x-4">
                    <button 
                        wire:click="clearWishlist" 
                        class="px-6 py-3 border border-red-300 text-red-600 hover:border-red-400 hover:text-red-700 rounded-lg transition-colors"
                        wire:confirm="Are you sure you want to clear your entire wishlist?"
                    >
                        Clear Wishlist
                    </button>
                </div>
            </div>
        </div>

        {{-- Wishlist Items --}}
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($wishlistItems as $item)
                <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden hover:shadow-md transition-shadow">
                    {{-- Vehicle Image --}}
                    <div class="relative h-48 bg-gray-100">
                        @if(isset($item->product_details['images']) && count($item->product_details['images']) > 0)
                            <img src="{{ $item->product_details['images'][0] }}" 
                                 alt="{{ $item->product_details['make'] }} {{ $item->product_details['model'] }}" 
                                 class="w-full h-full object-cover">
                        @else
                            <div class="w-full h-full flex items-center justify-center text-gray-400">
                                <svg class="w-16 h-16" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M4 3a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V5a2 2 0 00-2-2H4zm12 12H4l4-8 3 6 2-4 3 6z" clip-rule="evenodd"></path>
                                </svg>
                            </div>
                        @endif
                        
                        {{-- Action Buttons --}}
                        <div class="absolute top-4 right-4 flex space-x-2">
                            <button 
                                wire:click="moveToCart({{ $item->id }})" 
                                class="bg-white rounded-full p-2 shadow-lg hover:bg-yellow-50 transition-colors"
                                title="Move to Cart"
                            >
                                <svg class="w-5 h-5 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                                </svg>
                            </button>
                            
                            <button 
                                wire:click="removeItem({{ $item->id }})" 
                                class="bg-white rounded-full p-2 shadow-lg hover:bg-red-50 transition-colors"
                                title="Remove from Wishlist"
                                wire:confirm="Are you sure you want to remove this item from your wishlist?"
                            >
                                <svg class="w-5 h-5 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                </svg>
                            </button>
                        </div>
                    </div>

                    {{-- Vehicle Details --}}
                    <div class="p-6">
                        <h3 class="text-xl font-bold text-gray-900 mb-2">
                            {{ $item->product_details['year'] ?? 'N/A' }} 
                            {{ $item->product_details['make'] ?? 'Unknown' }} 
                            {{ $item->product_details['model'] ?? 'Model' }}
                        </h3>
                        
                        <div class="flex items-center space-x-4 text-sm text-gray-600 mb-3">
                            <span>{{ $item->product_details['body_type'] ?? 'Coupe' }}</span>
                            <span>{{ $item->product_details['fuel_type'] ?? 'Petrol' }}</span>
                        </div>
                        
                        <p class="text-sm text-gray-500 mb-4">{{ $item->product_details['location'] ?? 'Location' }}</p>
                        
                        <div class="text-2xl font-bold text-red-600 mb-6">
                            ${{ number_format($item->product_details['price_numeric'] ?? 0, 0) }}
                        </div>
                        
                        <div class="flex space-x-3">
                            <a href="{{ route('product.show', $item->product_id) }}" 
                               class="flex-1 bg-black text-white text-center py-2 px-4 rounded-lg hover:bg-gray-800 transition-colors">
                                View Details
                            </a>
                            
                            <button 
                                wire:click="moveToCart({{ $item->id }})"
                                class="bg-gray-200 hover:bg-gray-300 text-gray-700 px-4 py-2 rounded-lg transition-colors">
                                Add to Cart
                            </button>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        {{-- Empty Wishlist --}}
        <div class="text-center py-16">
            <div class="max-w-md mx-auto">
                <div class="w-24 h-24 mx-auto bg-gray-100 rounded-full flex items-center justify-center mb-6">
                    <svg class="w-12 h-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>
                    </svg>
                </div>
                <h2 class="text-2xl font-bold text-gray-900 mb-4">Your wishlist is empty</h2>
                <p class="text-gray-600 mb-8">Start browsing our luxury vehicles to save your favorites for later.</p>
                <a href="{{ route('brands.index') }}" class="inline-block bg-black text-white px-8 py-3 rounded-lg hover:bg-gray-800 transition-colors font-semibold">
                    Explore Vehicles
                </a>
            </div>
        </div>
    @endif
</div>
