@if($compact)
    {{-- Compact version for listings --}}
    <div>
        @if($message)
            <div class="mb-2 p-2 rounded text-xs {{ $messageType === 'success' ? 'bg-green-50 text-green-800' : 'bg-red-50 text-red-800' }}">
                {{ $message }}
            </div>
        @endif
        
        <button 
            wire:click="addToCart"
            class="w-full bg-gray-900 hover:bg-gray-800 text-white py-2 px-4 rounded-lg text-sm font-medium transition-colors"
        >
            Add to Cart
        </button>
    </div>
@else
    {{-- Full version for product detail pages --}}
    <div class="space-y-4">
        @if($message)
            <div class="p-4 rounded-md {{ $messageType === 'success' ? 'bg-green-50 text-green-800 border border-green-200' : 'bg-red-50 text-red-800 border border-red-200' }}">
                {{ $message }}
            </div>
        @endif

        <div class="flex items-center space-x-4">
            <div class="flex items-center border border-gray-300 rounded-md">
                <button 
                    wire:click="$set('quantity', {{ max(1, $quantity - 1) }})"
                    class="px-3 py-2 text-gray-600 hover:text-gray-800 focus:outline-none"
                    {{ $quantity <= 1 ? 'disabled' : '' }}
                >
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4"></path>
                    </svg>
                </button>
                
                <input 
                    wire:model="quantity" 
                    type="number" 
                    min="1" 
                    max="10"
                    class="w-16 px-2 py-2 text-center border-0 focus:ring-0 focus:outline-none"
                >
                
                <button 
                    wire:click="$set('quantity', {{ min(10, $quantity + 1) }})"
                    class="px-3 py-2 text-gray-600 hover:text-gray-800 focus:outline-none"
                    {{ $quantity >= 10 ? 'disabled' : '' }}
                >
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                    </svg>
                </button>
            </div>

            <button 
                wire:click="addToCart"
                class="flex-1 bg-blue-600 text-white px-6 py-3 rounded-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition duration-200 flex items-center justify-center space-x-2"
            >
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4m0 0L7 13m0 0l-2.5 5M7 13l2.5 5m0 0h8"></path>
                </svg>
                <span>Add to Cart</span>
            </button>
        </div>

        @guest
            <p class="text-sm text-gray-600">
                Please <a href="{{ route('login') }}" class="text-blue-600 hover:underline">login</a> to add items to your cart.
            </p>
        @endguest
    </div>
@endif