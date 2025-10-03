<div>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600;700;800;900&display=swap');
        
        * {
            font-family: 'Montserrat', sans-serif;
        }
        
        .elegant-card {
            background: white;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
            border: 1px solid rgba(0, 0, 0, 0.05);
            transition: all 0.3s ease;
        }
        
        .elegant-card:hover {
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
            transform: translateY(-2px);
        }
        
        .luxury-header {
            background: linear-gradient(135deg, #1a1a1a 0%, #2a2a2a 50%, #1a1a1a 100%);
            position: relative;
        }
        
        .luxury-header::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: radial-gradient(circle at 30% 20%, rgba(212, 175, 55, 0.1) 0%, transparent 50%);
            pointer-events: none;
        }
        
        .status-pending {
            background: linear-gradient(135deg, #F59E0B 0%, #FBBF24 100%);
            color: white;
        }
        
        .status-shipped {
            background: linear-gradient(135deg, #10B981 0%, #34D399 100%);
            color: white;
        }
        
        .status-processing {
            background: linear-gradient(135deg, #3B82F6 0%, #60A5FA 100%);
            color: white;
        }
        
        .status-delivered {
            background: linear-gradient(135deg, #059669 0%, #10B981 100%);
            color: white;
        }
        
        .status-cancelled {
            background: linear-gradient(135deg, #DC2626 0%, #F87171 100%);
            color: white;
        }
        
        .luxury-input {
            border: 2px solid #e5e7eb;
            transition: all 0.3s ease;
        }
        
        .luxury-input:focus {
            border-color: #D4AF37;
            box-shadow: 0 0 0 3px rgba(212, 175, 55, 0.1);
        }
    </style>

    @if (session()->has('success'))
        <div class="bg-green-50 border border-green-200 text-green-700 px-6 py-4 rounded-lg mb-8 elegant-card">
            <div class="flex items-center">
                <svg class="w-5 h-5 mr-3" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                </svg>
                {{ session('success') }}
            </div>
        </div>
    @endif

    @if (session()->has('error'))
        <div class="bg-red-50 border border-red-200 text-red-700 px-6 py-4 rounded-lg mb-8 elegant-card">
            <div class="flex items-center">
                <svg class="w-5 h-5 mr-3" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                </svg>
                {{ session('error') }}
            </div>
        </div>
    @endif

    <!-- Luxury Header Section -->
    <section class="luxury-header relative py-12 mb-8 rounded-lg">
        <div class="max-w-7xl mx-auto px-6 text-center relative z-10">
            <h1 class="text-3xl md:text-4xl font-bold text-white mb-3">My Orders</h1>
            <p class="text-lg text-gray-300 max-w-2xl mx-auto">Track and manage your luxury vehicle orders</p>
            
            @if(count($orders) > 0)
                <div class="mt-4">
                    <span class="inline-flex items-center px-5 py-2 rounded-full text-base font-semibold bg-yellow-500 text-black">
                        <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        {{ count($orders) }} {{ Str::plural('Order', count($orders)) }}
                    </span>
                </div>
            @endif
        </div>
    </section>

    <div class="elegant-card rounded-lg overflow-hidden mb-8">

        <!-- Filters -->
                <!-- Elegant Search & Filter Section -->
        <div class="bg-gradient-to-r from-gray-50 to-white border-b border-gray-200">
            <div class="max-w-7xl mx-auto px-6 py-6">
                <div class="flex flex-col lg:flex-row lg:items-end space-y-4 lg:space-y-0 lg:space-x-6">
                    <!-- Search -->
                    <div class="flex-1 min-w-0">
                        <label class="block text-sm font-semibold text-gray-900 mb-2">Search Orders</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                                          d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                                </svg>
                            </div>
                            <input wire:model.live.debounce.300ms="search" 
                                   type="text" 
                                   class="luxury-input block w-full pl-12 pr-4 py-3 border-2 border-gray-300 rounded-xl leading-5 bg-white placeholder-gray-500 focus:outline-none focus:placeholder-gray-400 text-base font-medium" 
                                   placeholder="Search by order number, product name...">
                        </div>
                    </div>

                    <div class="flex flex-col sm:flex-row sm:items-end space-y-4 sm:space-y-0 sm:space-x-4">
                        <!-- Status Filter -->
                        <div class="w-full sm:w-48">
                            <label class="block text-sm font-semibold text-gray-900 mb-2">Filter Status</label>
                            <select wire:model.live="statusFilter" 
                                    class="luxury-input block w-full px-4 py-3 border-2 border-gray-300 rounded-xl bg-white text-base font-medium focus:outline-none">
                                <option value="">All Statuses</option>
                                <option value="pending">Pending</option>
                                <option value="processing">Processing</option>
                                <option value="shipped">Shipped</option>
                                <option value="delivered">Delivered</option>
                                <option value="cancelled">Cancelled</option>
                            </select>
                        </div>

                        <!-- Sort By -->
                        <div class="w-full sm:w-48">
                            <label class="block text-sm font-semibold text-gray-900 mb-2">Sort By</label>
                            <select wire:model.live="sortBy" 
                                    class="luxury-input block w-full px-4 py-3 border-2 border-gray-300 rounded-xl bg-white text-base font-medium focus:outline-none">
                                <option value="created_at">Order Date</option>
                                <option value="id">Order Number</option>
                                <option value="total">Amount</option>
                                <option value="status">Status</option>
                            </select>
                        </div>

                        <!-- Sort Direction -->
                        <div class="w-full sm:w-16">
                            <label class="block text-sm font-semibold text-gray-900 mb-2">Order</label>
                            <button wire:click="toggleSortDirection" 
                                    class="luxury-input inline-flex items-center justify-center w-full px-3 py-3 border-2 border-gray-300 rounded-xl bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none transition-all duration-300">
                                @if($sortDirection === 'desc')
                                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"></path>
                                    </svg>
                                @else
                                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 10l7-7m0 0l7 7m-7-7v18"></path>
                                    </svg>
                                @endif
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Loading State -->
        @if($loading)
            <div class="px-6 py-12 text-center">
                <svg class="animate-spin mx-auto h-8 w-8 text-blue-600" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
                <p class="mt-2 text-gray-600">Loading orders...</p>
            </div>
        @else
            <!-- Elegant Orders Grid -->
            @if(count($orders) > 0)
                <div class="max-w-7xl mx-auto px-6 py-6">
                    <div class="space-y-6">
                        @foreach($orders as $order)
                            <div class="elegant-card rounded-xl overflow-hidden border border-gray-200 bg-gradient-to-r from-white to-gray-50">
                                <div class="p-6">
                                    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between space-y-4 lg:space-y-0">
                                        <!-- Order Header -->
                                        <div class="flex-1 min-w-0">
                                            <div class="flex flex-col sm:flex-row sm:items-start sm:space-x-6 space-y-3 sm:space-y-0">
                                                <div class="flex-shrink-0">
                                                    <h3 class="text-xl font-bold text-gray-900 mb-1">Order #{{ $order->id }}</h3>
                                                    <p class="text-sm text-gray-600 font-medium">{{ $order->created_at->format('M j, Y \a\t g:i A') }}</p>
                                                </div>
                                                
                                                <div class="flex-shrink-0">
                                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold
                                                            status-{{ $order->status }}">
                                                        @if($order->status === 'pending')
                                                            <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"></path>
                                                            </svg>
                                                        @elseif($order->status === 'shipped')
                                                            <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                                                <path d="M8 16.5a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0zM15 16.5a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0z"></path>
                                                                <path d="M3 4a1 1 0 00-1 1v10a1 1 0 001 1h1.05a2.5 2.5 0 014.9 0H10a1 1 0 001-1V5a1 1 0 00-1-1H3zM14 7a1 1 0 00-1 1v6.05A2.5 2.5 0 0115.95 16H17a1 1 0 001-1v-5a1 1 0 00-.293-.707L16 7.586V7h-2z"></path>
                                                            </svg>
                                                        @elseif($order->status === 'delivered')
                                                            <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                                                            </svg>
                                                        @else
                                                            <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"></path>
                                                            </svg>
                                                        @endif
                                                        {{ ucfirst($order->status) }}
                                                    </span>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Order Value & Actions -->
                                        <div class="flex flex-col sm:flex-row sm:items-center sm:space-x-6 space-y-4 sm:space-y-0">
                                            <div class="text-center sm:text-right">
                                                <p class="text-2xl font-bold text-gray-900 mb-1">${{ number_format($order->total, 0) }}</p>
                                                <p class="text-sm text-gray-600 font-medium">{{ $order->items->count() }} {{ Str::plural('Item', $order->items->count()) }}</p>
                                            </div>

                                            <!-- Action Buttons -->
                                            <div class="flex flex-col space-y-2 min-w-[140px]">
                                                <button wire:click="viewOrder({{ $order->id }})" 
                                                        class="inline-flex items-center justify-center px-4 py-2 border-2 border-gray-900 text-sm font-semibold rounded-lg text-gray-900 bg-white hover:bg-gray-900 hover:text-white focus:outline-none focus:ring-2 focus:ring-gray-300 transition-all duration-300">
                                                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                                    </svg>
                                                    View Details
                                                </button>
                                                
                                                @if($order->status === 'pending')
                                                    <button wire:click="cancelOrder({{ $order->id }})" 
                                                            wire:confirm="Are you sure you want to cancel this order?"
                                                            class="inline-flex items-center justify-center px-4 py-2 border-2 border-red-500 text-sm font-semibold rounded-lg text-red-600 bg-white hover:bg-red-500 hover:text-white focus:outline-none focus:ring-2 focus:ring-red-300 transition-all duration-300">
                                                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                                        </svg>
                                                        Cancel Order
                                                    </button>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <!-- Elegant Pagination -->
                @if(!empty($meta['last_page']) && $meta['last_page'] > 1)
                    <div class="max-w-7xl mx-auto px-6 py-4">
                        <div class="elegant-card rounded-lg px-6 py-4">
                            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between space-y-3 sm:space-y-0">
                                <!-- Mobile Pagination -->
                                <div class="flex justify-between sm:hidden">
                                    <button 
                                        wire:click="previousPage"
                                        @if(!$this->hasPreviousPage()) disabled @endif
                                        class="inline-flex items-center px-4 py-2 border-2 border-gray-300 text-sm font-medium rounded-lg text-gray-700 bg-white hover:bg-gray-50 disabled:opacity-50 disabled:cursor-not-allowed transition-all duration-300">
                                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                                        </svg>
                                        Previous
                                    </button>
                                    <button 
                                        wire:click="nextPage"
                                        @if(!$this->hasMorePages()) disabled @endif
                                        class="inline-flex items-center px-4 py-2 border-2 border-gray-300 text-sm font-medium rounded-lg text-gray-700 bg-white hover:bg-gray-50 disabled:opacity-50 disabled:cursor-not-allowed transition-all duration-300">
                                        Next
                                        <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                        </svg>
                                    </button>
                                </div>

                                <!-- Desktop Pagination -->
                                <div class="hidden sm:flex sm:flex-1 sm:items-center sm:justify-between">
                                    <div>
                                        <p class="text-sm text-gray-600">
                                            Showing <span class="font-semibold text-gray-900">{{ $meta['from'] ?? 0 }}</span> to <span class="font-semibold text-gray-900">{{ $meta['to'] ?? 0 }}</span> of <span class="font-semibold text-gray-900">{{ $meta['total'] ?? 0 }}</span> orders
                                        </p>
                                    </div>
                                    <div class="flex items-center space-x-2">
                                        <button 
                                            wire:click="previousPage"
                                            @if(!$this->hasPreviousPage()) disabled @endif
                                            class="inline-flex items-center px-3 py-1 border-2 border-gray-300 text-sm font-medium rounded-lg text-gray-700 bg-white hover:bg-gray-50 disabled:opacity-50 disabled:cursor-not-allowed transition-all duration-300">
                                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                                            </svg>
                                            Previous
                                        </button>
                                        
                                        <span class="text-sm text-gray-600 px-3">
                                            Page {{ $meta['current_page'] ?? 1 }} of {{ $meta['last_page'] ?? 1 }}
                                        </span>
                                        
                                        <button 
                                            wire:click="nextPage"
                                            @if(!$this->hasMorePages()) disabled @endif
                                            class="inline-flex items-center px-3 py-1 border-2 border-gray-300 text-sm font-medium rounded-lg text-gray-700 bg-white hover:bg-gray-50 disabled:opacity-50 disabled:cursor-not-allowed transition-all duration-300">
                                            Next
                                            <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                            </svg>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endif
            @else
                <!-- Elegant Empty State -->
                <div class="max-w-7xl mx-auto px-6 py-12">
                    <div class="elegant-card rounded-xl p-12 max-w-md mx-auto text-center">
                        <div class="mb-6">
                            <svg class="mx-auto h-16 w-16 text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
                            </svg>
                            <h3 class="text-xl font-bold text-gray-900 mb-3">No Orders Found</h3>
                            <p class="text-base text-gray-600 leading-relaxed">
                                @if($search || $statusFilter !== 'all')
                                    We couldn't find any orders matching your search criteria. Try adjusting your filters or search terms.
                                @else
                                    You haven't placed any orders yet. Start exploring our luxury vehicle collection to see your orders here.
                                @endif
                            </p>
                        </div>
                        
                        @if($search || $statusFilter !== 'all')
                            <button 
                                wire:click="$set('search', '')"
                                onclick="@this.set('statusFilter', 'all')"
                                class="inline-flex items-center px-6 py-3 border-2 border-gray-900 text-base font-semibold rounded-lg text-gray-900 bg-white hover:bg-gray-900 hover:text-white focus:outline-none focus:ring-2 focus:ring-gray-200 transition-all duration-300 mb-3">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                                </svg>
                                Clear All Filters
                            </button>
                        @else
                            <a href="{{ route('products.index') }}" 
                               class="inline-flex items-center px-6 py-3 border-2 border-gray-900 text-base font-semibold rounded-lg text-gray-900 bg-white hover:bg-gray-900 hover:text-white focus:outline-none focus:ring-2 focus:ring-gray-200 transition-all duration-300">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
                                </svg>
                                Start Shopping
                            </a>
                        @endif
                    </div>
                </div>
            @endif
        @endif
    </div>

    <!-- Elegant Order Details Modal -->
    @if($showOrderDetails && $selectedOrder)
        <div class="fixed inset-0 bg-gray-900 bg-opacity-75 backdrop-blur-sm overflow-y-auto h-full w-full z-50 flex items-start justify-center p-4" id="order-modal">
            <div class="elegant-card w-full max-w-5xl my-8 overflow-hidden rounded-2xl shadow-2xl">
                <!-- Modal Header -->
                <div class="luxury-header px-6 py-6 text-white relative">
                    <div class="flex items-center justify-between relative z-10">
                        <div>
                            <h3 class="text-2xl font-bold mb-2">Order Details</h3>
                            <p class="text-lg opacity-90 font-medium">#{{ $selectedOrder->id }}</p>
                        </div>
                        <button 
                            wire:click="closeOrderDetails"
                            class="p-2 hover:bg-white hover:bg-opacity-20 rounded-lg transition-all duration-300 group">
                            <svg class="w-6 h-6 group-hover:rotate-90 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                            </svg>
                        </button>
                    </div>
                </div>

                <!-- Modal Content -->
                <div class="max-h-[70vh] overflow-y-auto bg-white">
                    <div class="px-6 py-6">
                        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                            <!-- Order Information Card -->
                            <div class="elegant-card p-4 rounded-lg border border-gray-200 bg-gradient-to-br from-white to-gray-50">
                                <h4 class="text-base font-bold text-gray-900 mb-4 flex items-center">
                                    <div class="p-1.5 bg-gray-100 rounded-md mr-2">
                                        <svg class="w-4 h-4 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                        </svg>
                                    </div>
                                    Order Information
                                </h4>
                                <div class="space-y-3">
                                    <div class="flex justify-between items-center py-1.5 border-b border-gray-200">
                                        <span class="text-gray-600 font-medium text-xs">Order ID:</span>
                                        <span class="font-semibold text-sm text-gray-900">#{{ $selectedOrder->id }}</span>
                                    </div>
                                    <div class="flex justify-between items-center py-1.5 border-b border-gray-200">
                                        <span class="text-gray-600 font-medium text-xs">Date:</span>
                                        <span class="font-medium text-sm text-gray-900">{{ $selectedOrder->created_at->format('M j, Y \a\t g:i A') }}</span>
                                    </div>
                                    <div class="flex justify-between items-center py-1.5 border-b border-gray-200">
                                        <span class="text-gray-600 font-medium text-xs">Status:</span>
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium
                                                status-{{ $selectedOrder->status }}">
                                            {{ ucfirst($selectedOrder->status) }}
                                        </span>
                                    </div>
                                    <div class="flex justify-between items-center py-2 bg-gray-100 px-3 rounded-md">
                                        <span class="text-gray-900 font-semibold text-sm">Total Amount:</span>
                                        <span class="font-bold text-lg text-gray-900">${{ number_format($selectedOrder->total, 0) }}</span>
                                    </div>
                                    @if($selectedOrder->email)
                                        <div class="flex justify-between items-center py-1.5 border-b border-gray-200">
                                            <span class="text-gray-600 font-medium text-xs">Email:</span>
                                            <span class="font-medium text-sm text-gray-900">{{ $selectedOrder->email }}</span>
                                        </div>
                                    @endif
                                    @if($selectedOrder->phone)
                                        <div class="flex justify-between items-center py-1.5">
                                            <span class="text-gray-600 font-medium text-xs">Phone:</span>
                                            <span class="font-medium text-sm text-gray-900">{{ $selectedOrder->phone }}</span>
                                        </div>
                                    @endif
                                </div>
                            </div>

                            <!-- Shipping Address Card -->
                            @if($selectedOrder->shippingAddress)
                                <div class="elegant-card p-4 rounded-lg border border-gray-200 bg-gradient-to-br from-white to-gray-50">
                                    <h4 class="text-base font-bold text-gray-900 mb-4 flex items-center">
                                        <div class="p-1.5 bg-gray-100 rounded-md mr-2">
                                            <svg class="w-4 h-4 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                            </svg>
                                        </div>
                                        Delivery Address
                                    </h4>
                                    <div class="bg-gradient-to-br from-gray-100 to-gray-200 p-4 rounded-lg shadow-inner">
                                        <div class="space-y-2 text-gray-900">
                                            <p class="font-semibold text-sm leading-relaxed">{{ $selectedOrder->shippingAddress->address_line_1 ?? '' }}</p>
                                            @if($selectedOrder->shippingAddress->address_line_2)
                                                <p class="font-medium text-sm text-gray-700">{{ $selectedOrder->shippingAddress->address_line_2 }}</p>
                                            @endif
                                            <p class="font-medium text-sm text-gray-700 pt-1 border-t border-gray-300">
                                                {{ $selectedOrder->shippingAddress->city ?? '' }}, {{ $selectedOrder->shippingAddress->country ?? '' }}
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            @endif
                        </div>

                        <!-- Order Items Section -->
                        <div class="mt-6 col-span-full">
                            <div class="elegant-card p-4 rounded-lg border border-gray-200 bg-gradient-to-br from-white to-gray-50">
                                <h4 class="text-base font-bold text-gray-900 mb-4 flex items-center">
                                    <div class="p-1.5 bg-gray-100 rounded-md mr-2">
                                        <svg class="w-4 h-4 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
                                        </svg>
                                    </div>
                                    Order Items ({{ $selectedOrder->items->count() }})
                                </h4>
                                <div class="space-y-4">
                                    @foreach($selectedOrder->items as $item)
                                        @php 
                                            $productSnapshot = is_string($item->product_snapshot) 
                                                ? json_decode($item->product_snapshot ?? '{}', true) 
                                                : ($item->product_snapshot ?? []); 
                                        @endphp
                                        <div class="elegant-card p-4 rounded-lg border border-gray-200 bg-gradient-to-r from-white to-gray-50 hover:shadow-md transition-all duration-300">
                                            <div class="flex flex-col lg:flex-row lg:justify-between lg:items-start space-y-3 lg:space-y-0">
                                                <div class="flex-1 min-w-0">
                                                    <h5 class="text-base font-bold text-gray-900 mb-3">
                                                        {{ $productSnapshot['name'] ?? 'Luxury Vehicle #' . $item->product_id }}
                                                    </h5>
                                                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                                                        <div class="bg-white px-3 py-2 rounded-lg border border-gray-200">
                                                            <span class="block text-xs text-gray-500 font-medium">Quantity</span>
                                                            <span class="text-sm font-semibold text-gray-900">{{ $item->quantity }}</span>
                                                        </div>
                                                        <div class="bg-white px-3 py-2 rounded-lg border border-gray-200">
                                                            <span class="block text-xs text-gray-500 font-medium">Unit Price</span>
                                                            <span class="text-sm font-semibold text-gray-900">${{ number_format($item->price, 0) }}</span>
                                                        </div>
                                                        @if(!empty($productSnapshot['model']))
                                                            <div class="bg-white px-3 py-2 rounded-lg border border-gray-200">
                                                                <span class="block text-xs text-gray-500 font-medium">Model</span>
                                                                <span class="text-sm font-semibold text-gray-900">{{ $productSnapshot['model'] }}</span>
                                                            </div>
                                                        @endif
                                                    </div>
                                                </div>
                                                <div class="text-center lg:text-right lg:ml-6">
                                                    <span class="block text-xs text-gray-500 font-medium mb-1">Total</span>
                                                    <p class="text-xl font-bold text-gray-900">
                                                        ${{ number_format($item->quantity * $item->price, 0) }}
                                                    </p>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Modal Footer -->
                <div class="px-6 py-4 bg-gradient-to-r from-gray-50 to-gray-100 border-t border-gray-200">
                    <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center space-y-4 sm:space-y-0">
                        <div class="text-center sm:text-left">
                            <p class="text-xs text-gray-500 font-medium">Order #{{ $selectedOrder->id }}</p>
                            <p class="text-base font-bold text-gray-900">Total: ${{ number_format($selectedOrder->total, 0) }}</p>
                        </div>

                        <div class="flex flex-col sm:flex-row space-y-3 sm:space-y-0 sm:space-x-3">
                            <button 
                                wire:click="closeOrderDetails"
                                class="inline-flex items-center justify-center px-4 py-2 border-2 border-gray-400 text-sm font-medium rounded-lg text-gray-700 bg-white hover:bg-gray-50 hover:border-gray-500 focus:outline-none focus:ring-2 focus:ring-gray-200 transition-all duration-300">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                                </svg>
                                Close Details
                            </button>

                            @if($selectedOrder->status === 'pending')
                                <button 
                                    wire:click="cancelOrder({{ $selectedOrder->id }})"
                                    wire:confirm="Are you sure you want to cancel this order? This action cannot be undone."
                                    class="inline-flex items-center justify-center px-4 py-2 border-2 border-red-500 text-sm font-medium rounded-lg text-red-600 bg-white hover:bg-red-500 hover:text-white focus:outline-none focus:ring-2 focus:ring-red-200 transition-all duration-300">
                                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                    </svg>
                                    Cancel Order
                                </button>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>