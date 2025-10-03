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

    @if($cartItems->count() > 0)
        <div class="grid grid-cols-1 xl:grid-cols-3 gap-12">
            {{-- Cart Items --}}
            <div class="xl:col-span-2">
                <div class="bg-white rounded-lg shadow-sm border border-gray-200">
                    <div class="p-6 border-b border-gray-200">
                        <h2 class="text-2xl font-bold text-gray-900">Cart Items ({{ $cartItems->count() }})</h2>
                    </div>
                    
                    <div>
                        @foreach($cartItems as $item)
                            <div class="p-6 flex items-center space-x-6 border-b border-gray-100 hover:bg-gray-50 transition-colors">
                                {{-- Vehicle Image --}}
                                <div class="flex-shrink-0 w-32 h-24 bg-gray-100 rounded-lg overflow-hidden">
                                    @if(isset($item->product_details['images']) && count($item->product_details['images']) > 0)
                                        <img src="{{ $item->product_details['images'][0] }}" 
                                             alt="{{ $item->product_details['make'] }} {{ $item->product_details['model'] }}" 
                                             class="w-full h-full object-cover">
                                    @else
                                        <div class="w-full h-full flex items-center justify-center text-gray-400">
                                            <svg class="w-10 h-10" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M4 3a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V5a2 2 0 00-2-2H4zm12 12H4l4-8 3 6 2-4 3 6z" clip-rule="evenodd"></path>
                                            </svg>
                                        </div>
                                    @endif
                                </div>

                                {{-- Vehicle Details --}}
                                <div class="flex-1">
                                    <h3 class="text-lg font-semibold text-gray-900">
                                        {{ $item->product_details['make'] ?? 'Unknown' }} 
                                        {{ $item->product_details['model'] ?? 'Model' }}
                                    </h3>
                                    <div class="flex items-center space-x-4 text-sm text-gray-600 mt-1">
                                        <span>{{ $item->product_details['year'] ?? 'N/A' }}</span>
                                        <span>{{ $item->product_details['body_type'] ?? 'Coupe' }}</span>
                                        <span>{{ $item->product_details['fuel_type'] ?? 'Petrol' }}</span>
                                    </div>
                                    <p class="text-sm text-gray-500 mt-1">{{ $item->product_details['location'] ?? 'Location' }}</p>
                                    <div class="text-2xl font-bold text-red-600 mt-2">
                                        ${{ number_format($item->product_details['price_numeric'] ?? 0, 0) }}
                                    </div>
                                </div>

                                {{-- Quantity Controls --}}
                                <div class="flex items-center space-x-3">
                                    <button 
                                        wire:click="updateQuantity({{ $item->id }}, {{ $item->quantity - 1 }})"
                                        class="w-8 h-8 rounded-full border border-gray-300 flex items-center justify-center hover:border-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-500"
                                        {{ $item->quantity <= 1 ? 'disabled' : '' }}
                                    >
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4"></path>
                                        </svg>
                                    </button>
                                    
                                    <span class="text-lg font-semibold w-8 text-center">{{ $item->quantity }}</span>
                                    
                                    <button 
                                        wire:click="updateQuantity({{ $item->id }}, {{ $item->quantity + 1 }})"
                                        class="w-8 h-8 rounded-full border border-gray-300 flex items-center justify-center hover:border-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-500"
                                        {{ $item->quantity >= 10 ? 'disabled' : '' }}
                                    >
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                                        </svg>
                                    </button>
                                </div>

                                {{-- Remove Button --}}
                                <button 
                                    wire:click="removeItem({{ $item->id }})" 
                                    class="p-2 text-red-500 hover:text-red-700 hover:bg-red-50 rounded-lg transition-colors focus:outline-none focus:ring-2 focus:ring-red-500"
                                    wire:confirm="Are you sure you want to remove this item from your cart?"
                                >
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                    </svg>
                                </button>
                            </div>
                        @endforeach
                    </div>

                    {{-- Clear Cart Button --}}
                    <div class="p-6 border-t border-gray-200">
                        <button 
                            wire:click="clearCart" 
                            class="text-red-600 hover:text-red-700 px-6 py-3 border border-red-300 hover:border-red-400 rounded-lg transition-colors flex items-center"
                            wire:confirm="Are you sure you want to clear all items from your cart?"
                        >
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                            </svg>
                            Clear Cart
                        </button>
                    </div>
                </div>
            </div>

            {{-- Order Summary --}}
            <div class="xl:col-span-1">
                <div class="bg-white rounded-lg shadow-sm border border-gray-200 sticky top-6">
                    <div class="p-6">
                        <h3 class="text-xl font-bold text-gray-900 mb-6">Order Summary</h3>
                        
                        <div class="space-y-4">
                            <div class="flex justify-between items-center">
                                <span class="text-gray-700 font-medium">Subtotal ({{ $itemCount }} items)</span>
                                <span class="font-bold text-lg">${{ number_format($totalAmount, 0) }}</span>
                            </div>
                            
                            <div class="flex justify-between items-center">
                                <span class="text-gray-600">Shipping</span>
                                <span class="text-green-600 font-semibold">Free</span>
                            </div>
                            
                            <div class="flex justify-between items-center">
                                <span class="text-gray-600">Tax</span>
                                <span class="text-gray-600">Calculated at checkout</span>
                            </div>
                            
                            <hr class="border-gray-200">
                            
                            <div class="flex justify-between items-center text-xl font-bold">
                                <span class="text-gray-900">Total</span>
                                <span class="text-yellow-600">${{ number_format($totalAmount, 0) }}</span>
                            </div>
                        </div>
                        
                        <div class="mt-8 space-y-4">
                            <a href="{{ route('checkout.index') }}" class="block w-full bg-black text-white py-4 px-6 rounded-lg hover:bg-gray-800 transition-colors font-semibold text-lg text-center">
                                Proceed to Checkout
                            </a>
                            
                            <a href="{{ route('brands.index') }}" class="block w-full bg-gray-100 text-gray-800 py-3 px-6 rounded-lg hover:bg-gray-200 transition-colors text-center font-medium">
                                Continue Shopping
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @else
        {{-- Empty Cart --}}
        <div class="text-center py-16">
            <div class="max-w-md mx-auto">
                <div class="w-24 h-24 mx-auto bg-gray-100 rounded-full flex items-center justify-center mb-6">
                    <svg class="w-12 h-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                    </svg>
                </div>
                <h2 class="text-2xl font-bold text-gray-900 mb-4">Your cart is empty</h2>
                <p class="text-gray-600 mb-8">Start browsing our luxury vehicles to add your favorites to the cart.</p>
                <a href="{{ route('brands.index') }}" class="inline-block bg-black text-white px-8 py-3 rounded-lg hover:bg-gray-800 transition-colors font-semibold">
                    Explore Vehicles
                </a>
            </div>
        </div>
    @endif
</div>
