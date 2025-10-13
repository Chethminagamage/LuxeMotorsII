<div class="relative w-full" x-data="{ searchFocused: false }">
    <div class="relative">
        <input 
            type="text" 
            wire:model.live.debounce.300ms="query"
            wire:keydown.arrow-down="handleKeydown('ArrowDown')"
            wire:keydown.arrow-up="handleKeydown('ArrowUp')"
            wire:keydown.enter.prevent="handleKeydown('Enter')"
            wire:keydown.escape="handleKeydown('Escape')"
            @focus="searchFocused = true" 
            @blur="setTimeout(() => searchFocused = false, 200)"
            placeholder="Search vehicles, brands, models..." 
            class="w-full px-4 py-2.5 pr-12 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-yellow-500 bg-white text-gray-900 transition-all duration-300"
            autocomplete="off"
        >
        
        <!-- Search Icon -->
        <div class="absolute right-3 top-1/2 transform -translate-y-1/2">
            @if($query)
                <button wire:click="clearSearch" class="text-gray-400 hover:text-gray-600 transition-colors p-1">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            @else
                <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
            @endif
        </div>
    </div>

    <!-- Search Results Dropdown -->
    @if($showResults && !empty($searchResults))
        <div class="absolute top-full left-0 right-0 bg-white border border-gray-200 rounded-lg shadow-xl mt-1 z-50 max-h-80 overflow-y-auto">
            @forelse($searchResults as $index => $result)
                <div 
                    wire:click="selectResult({{ $index }})"
                    class="flex items-center justify-between p-4 cursor-pointer transition-all duration-150 border-b border-gray-100 last:border-b-0 {{ $selectedResult === $index ? 'bg-yellow-50 border-l-4 border-yellow-500' : 'hover:bg-gray-50' }}"
                >
                    <!-- Vehicle Info -->
                    <div class="flex-1 min-w-0">
                        <div class="font-semibold text-gray-900 truncate mb-1">
                            {{ $result['display_name'] }}
                        </div>
                        <div class="text-sm text-gray-500">
                            {{ $result['brand'] }} • {{ $result['model'] }}
                        </div>
                    </div>
                    
                    <!-- Price -->
                    <div class="text-lg font-bold text-yellow-600 ml-3 flex-shrink-0">
                        {{ $result['formatted_price'] }}
                    </div>
                </div>
            @empty
                <div class="p-4 text-sm text-gray-500 text-center">
                    No vehicles found matching "{{ $query }}"
                </div>
            @endforelse
            
            <!-- Search All Results Footer -->
            @if(!empty($searchResults))
                <div class="border-t border-gray-200 p-3 bg-gray-50 rounded-b-lg">
                    <button 
                        wire:click="performSearch"
                        class="w-full text-left text-sm text-yellow-600 hover:text-yellow-700 font-medium transition-colors py-1"
                    >
                        View all results for "{{ $query }}" →
                    </button>
                </div>
            @endif
        </div>
    @endif

    <!-- Empty State when searching -->
    @if($showResults && empty($searchResults) && strlen($query) >= 2)
        <div class="absolute top-full left-0 right-0 bg-white border border-gray-200 rounded-lg shadow-xl mt-1 z-50">
            <div class="p-6 text-center">
                <svg class="mx-auto h-8 w-8 text-gray-400 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 12h6m-6-4h6m2 5.291A7.962 7.962 0 0112 15c-2.34 0-4.513-.751-6.281-2.028.031-.137.061-.277.092-.418A8.002 8.002 0 0112 3a8.002 8.002 0 016.281 8.582c-.031.137-.061.277-.092.418A7.962 7.962 0 0115 13.291V16.5a2.25 2.25 0 01-2.25 2.25h-5.5A2.25 2.25 0 015 16.5v-3.209z"/>
                </svg>
                <h3 class="text-sm font-medium text-gray-900 mb-1">No vehicles found</h3>
                <p class="text-xs text-gray-500">
                    Try searching for different brands or models
                </p>
            </div>
        </div>
    @endif
</div>

@script
<script>
    // Handle vehicle selection event
    $wire.on('vehicle-selected', (event) => {
        console.log('Vehicle selected:', event);
        // Redirect to existing product details page
        const result = event.detail || event[0] || event;
        if (result && result.id) {
            window.location.href = `/product/${result.id}`;
        }
    });

    // Handle search performance event
    $wire.on('perform-search', (event) => {
        console.log('Performing search for:', event);
        // Redirect to search results page
        const query = event.detail || event[0] || event;
        if (query) {
            window.location.href = `/search?q=${encodeURIComponent(query)}`;
        }
    });
</script>
@endscript