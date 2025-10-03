<div>
    @if(session()->has('success'))
        <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 3000)" 
             class="fixed top-4 right-4 bg-green-500 text-white px-6 py-3 rounded-lg shadow-lg z-50 transition-all duration-300">
            {{ session('success') }}
        </div>
    @endif

    @if(session()->has('error'))
        <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 3000)" 
             class="fixed top-4 right-4 bg-red-500 text-white px-6 py-3 rounded-lg shadow-lg z-50 transition-all duration-300">
            {{ session('error') }}
        </div>
    @endif

    @if(session()->has('info'))
        <div x-data="{ show: true }" x-show="show" x-init="setTimeout () => show = false, 3000)" 
             class="fixed top-4 right-4 bg-blue-500 text-white px-6 py-3 rounded-lg shadow-lg z-50 transition-all duration-300">
            {{ session('info') }}
        </div>
    @endif

    @auth
        <div class="space-y-4">
            <!-- Add to Cart Button -->
            <button wire:click="addToCart" 
                    wire:loading.attr="disabled"
                    class="w-full bg-gray-800 text-white py-4 px-6 rounded-lg font-semibold hover:bg-gray-900 transition-colors disabled:opacity-50 disabled:cursor-not-allowed flex items-center justify-center space-x-2">
                <span wire:loading.remove wire:target="addToCart">
                    @if($isInCart)
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                        </svg>
                        <span>In Cart - Add More</span>
                    @else
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4m0 0L7 13m0 0l-1.5 6M7 13l-1.5-6m0 0h12.5M17 13v6a2 2 0 01-2 2H9a2 2 0 01-2-2v-6m8 0V9a2 2 0 00-2-2H9a2 2 0 00-2 2v4.01"></path>
                        </svg>
                        <span>Buy Now</span>
                    @endif
                </span>
                <span wire:loading wire:target="addToCart" class="flex items-center space-x-2">
                    <svg class="animate-spin h-5 w-5" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                    </svg>
                    <span>Adding...</span>
                </span>
            </button>

            <!-- Add to Wishlist Button -->
            <button wire:click="addToWishlist" 
                    wire:loading.attr="disabled"
                    class="w-full border-2 py-4 px-6 rounded-lg font-semibold transition-colors disabled:opacity-50 disabled:cursor-not-allowed flex items-center justify-center space-x-2 {{ $isInWishlist ? 'border-red-500 text-red-500 bg-red-50 hover:bg-red-100' : 'border-red-500 text-red-500 hover:bg-red-50' }}">
                <span wire:loading.remove wire:target="addToWishlist">
                    <svg class="w-5 h-5 {{ $isInWishlist ? 'fill-current' : '' }}" fill="{{ $isInWishlist ? 'currentColor' : 'none' }}" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>
                    </svg>
                    <span>{{ $isInWishlist ? 'In Wishlist' : 'Add to Wishlist' }}</span>
                </span>
                <span wire:loading wire:target="addToWishlist" class="flex items-center space-x-2">
                    <svg class="animate-spin h-5 w-5" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                    </svg>
                    <span>Adding...</span>
                </span>
            </button>
        </div>
    @else
        <div class="text-center">
            <a href="{{ route('login') }}" 
               class="w-full inline-block bg-gray-800 text-white py-4 px-6 rounded-lg font-semibold hover:bg-gray-900 transition-colors">
                Login to Purchase
            </a>
        </div>
    @endauth
</div>
