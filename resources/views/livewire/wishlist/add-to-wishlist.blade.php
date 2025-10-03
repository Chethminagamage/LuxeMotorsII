<button 
    wire:click="toggleWishlist"
    class="bg-gray-200 hover:bg-gray-300 text-gray-700 p-2 rounded-lg transition-colors {{ $isInWishlist ? 'bg-red-100 text-red-600 hover:bg-red-200' : '' }}"
    title="{{ $isInWishlist ? 'Remove from Wishlist' : 'Add to Wishlist' }}"
>
    <svg class="w-5 h-5" fill="{{ $isInWishlist ? 'currentColor' : 'none' }}" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
    </svg>
</button>

@if($message)
    <div class="mt-2 p-2 rounded-md text-sm {{ $messageType === 'success' ? 'bg-green-50 text-green-800 border border-green-200' : 'bg-red-50 text-red-800 border border-red-200' }}">
        {{ $message }}
    </div>
@endif