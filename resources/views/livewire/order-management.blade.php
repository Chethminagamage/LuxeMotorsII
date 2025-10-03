<div class="container mx-auto px-4 py-8">
    <div class="flex justify-between items-center mb-8">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">Order Management</h1>
            <p class="mt-2 text-sm text-gray-600">Manage and track customer orders</p>
        </div>
        <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center px-4 py-2 bg-gray-600 hover:bg-gray-700 text-white text-sm font-medium rounded-md transition duration-150 ease-in-out">
            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
            </svg>
            Back to Dashboard
        </a>
    </div>

    <!-- Flash Messages -->
    @if (session()->has('message'))
        <div class="mb-6 bg-green-50 border border-green-200 rounded-lg p-4">
            <div class="text-green-800">{{ session('message') }}</div>
        </div>
    @endif

    @if (session()->has('error'))
        <div class="mb-6 bg-red-50 border border-red-200 rounded-lg p-4">
            <div class="text-red-800">{{ session('error') }}</div>
        </div>
    @endif

    <!-- Search and Filter Bar -->
    <div class="mb-6 bg-white rounded-lg shadow-sm p-6">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <div class="col-span-2">
                <label for="search" class="block text-sm font-medium text-gray-700 mb-2">Search Orders</label>
                <div class="relative">
                    <input 
                        type="text" 
                        wire:model.live.debounce.500ms="search"
                        placeholder="Search by order ID or customer name..."
                        class="w-full px-4 py-2 pl-10 pr-4 text-gray-700 bg-white border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                    >
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                        </svg>
                    </div>
                </div>
            </div>

            <div>
                <label for="statusFilter" class="block text-sm font-medium text-gray-700 mb-2">Status</label>
                <select 
                    wire:model.live="statusFilter"
                    class="w-full px-3 py-2 text-gray-700 bg-white border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                >
                    <option value="all">All Statuses</option>
                    <option value="pending">Pending</option>
                    <option value="processing">Processing</option>
                    <option value="shipped">Shipped</option>
                    <option value="delivered">Delivered</option>
                    <option value="cancelled">Cancelled</option>
                </select>
            </div>

            <div class="flex items-end">
                <button 
                    wire:click="resetFilters"
                    class="w-full px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 text-sm font-medium rounded-lg transition duration-150 ease-in-out"
                >
                    Reset Filters
                </button>
            </div>
        </div>
    </div>    <!-- Loading Spinner -->
    <div id="loading-spinner" class="hidden">
        <div class="fixed inset-0 bg-gray-600 bg-opacity-50 flex items-center justify-center z-50">
            <div class="bg-white p-6 rounded-lg shadow-lg">
                <div class="flex items-center">
                    <svg class="animate-spin -ml-1 mr-3 h-5 w-5 text-blue-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                    </svg>
                    Loading orders...
                </div>
            </div>
        </div>
    </div>

    <!-- Orders Table -->
    <div class="bg-white shadow-sm rounded-lg overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Order ID
                        </th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Customer
                        </th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Order Date
                        </th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Total
                        </th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Status
                        </th>
                        <th scope="col" class="relative px-6 py-3">
                            <span class="sr-only">Actions</span>
                        </th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($orders as $order)
                        <tr class="hover:bg-gray-50 transition-colors duration-200">
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                #{{ $order->id }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm font-medium text-gray-900">{{ $order->customer->user->name ?? 'N/A' }}</div>
                                <div class="text-sm text-gray-500">{{ $order->customer->user->email ?? 'N/A' }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                {{ $order->created_at->format('M d, Y') }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                ${{ number_format($order->total, 2) }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full
                                    @if($order->status === 'pending') bg-yellow-100 text-yellow-800
                                    @elseif($order->status === 'processing') bg-blue-100 text-blue-800
                                    @elseif($order->status === 'shipped') bg-purple-100 text-purple-800
                                    @elseif($order->status === 'delivered') bg-green-100 text-green-800
                                    @elseif($order->status === 'cancelled') bg-red-100 text-red-800
                                    @else bg-gray-100 text-gray-800
                                    @endif">
                                    {{ ucfirst($order->status) }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium space-x-2">
                                <button 
                                    wire:click="viewOrder({{ $order->id }})"
                                    class="text-blue-600 hover:text-blue-900 transition-colors duration-200"
                                >
                                    View Details
                                </button>
                                
                                <!-- Status Update Dropdown -->
                                <div class="relative inline-block">
                                    <select 
                                        wire:change="updateOrderStatus({{ $order->id }}, $event.target.value)"
                                        class="text-sm border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500"
                                    >
                                        <option value="">Change Status</option>
                                        <option value="pending" @if($order->status === 'pending') disabled @endif>Pending</option>
                                        <option value="processing" @if($order->status === 'processing') disabled @endif>Processing</option>
                                        <option value="shipped" @if($order->status === 'shipped') disabled @endif>Shipped</option>
                                        <option value="delivered" @if($order->status === 'delivered') disabled @endif>Delivered</option>
                                        <option value="cancelled" @if($order->status === 'cancelled') disabled @endif>Cancelled</option>
                                    </select>
                                </div>

                                <button 
                                    wire:click="deleteOrder({{ $order->id }})"
                                    wire:confirm="Are you sure you want to delete this order?"
                                    class="text-red-600 hover:text-red-900 transition-colors duration-200"
                                >
                                    Delete
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-8 text-center text-gray-500">
                                <div class="flex flex-col items-center">
                                    <svg class="w-12 h-12 mb-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2M4 13h2m13-8l-4 4-4-4m-6 0L9 9l4-4"></path>
                                    </svg>
                                    <p class="text-lg font-medium">No orders found</p>
                                    <p class="text-sm">Try adjusting your search criteria</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Order Details Modal -->
    @if($showOrderDetails && $selectedOrder)
        <div class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50">
            <div class="relative top-20 mx-auto p-5 border w-11/12 md:w-3/4 lg:w-1/2 shadow-lg rounded-md bg-white">
                <div class="mt-3">
                    <!-- Modal Header -->
                    <div class="flex justify-between items-center pb-4 mb-4 border-b">
                        <h3 class="text-lg font-medium text-gray-900">Order Details - #{{ $selectedOrder->id }}</h3>
                        <button wire:click="closeOrderDetails" class="text-gray-400 hover:text-gray-600">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                            </svg>
                        </button>
                    </div>
                    
                    <!-- Modal Content -->
                    <div class="space-y-6">
                        <!-- Order Header -->
                        <div class="border-b border-gray-200 pb-4">
                            <div class="flex justify-between items-start">
                                <div>
                                    <h4 class="text-md font-medium text-gray-900">Order #{{ $selectedOrder->id }}</h4>
                                    <p class="text-sm text-gray-500">Placed on {{ $selectedOrder->created_at->format('M d, Y') }}</p>
                                </div>
                                <span class="inline-flex px-3 py-1 text-sm font-semibold rounded-full
                                    @if($selectedOrder->status === 'pending') bg-yellow-100 text-yellow-800
                                    @elseif($selectedOrder->status === 'processing') bg-blue-100 text-blue-800
                                    @elseif($selectedOrder->status === 'shipped') bg-purple-100 text-purple-800
                                    @elseif($selectedOrder->status === 'delivered') bg-green-100 text-green-800
                                    @elseif($selectedOrder->status === 'cancelled') bg-red-100 text-red-800
                                    @else bg-gray-100 text-gray-800
                                    @endif">
                                    {{ ucfirst($selectedOrder->status) }}
                                </span>
                            </div>
                        </div>

                        <!-- Customer Information -->
                        <div>
                            <h4 class="text-md font-medium text-gray-900 mb-2">Customer Information</h4>
                            <div class="bg-gray-50 p-4 rounded-lg">
                                <p><span class="font-medium">Name:</span> {{ $selectedOrder->customer->user->name ?? 'N/A' }}</p>
                                <p><span class="font-medium">Email:</span> {{ $selectedOrder->customer->user->email ?? 'N/A' }}</p>
                            </div>
                        </div>

                        <!-- Addresses -->
                        @if($selectedOrder->shippingAddress)
                            <div>
                                <h4 class="text-md font-medium text-gray-900 mb-2">Shipping Address</h4>
                                <div class="bg-gray-50 p-4 rounded-lg">
                                    <p>{{ $selectedOrder->shippingAddress->address_line_1 ?? '' }}</p>
                                    @if($selectedOrder->shippingAddress->address_line_2)
                                        <p>{{ $selectedOrder->shippingAddress->address_line_2 }}</p>
                                    @endif
                                    <p>{{ $selectedOrder->shippingAddress->city ?? '' }}, {{ $selectedOrder->shippingAddress->country ?? '' }}</p>
                                </div>
                            </div>
                        @endif

                        <!-- Order Items -->
                        <div>
                            <h4 class="text-md font-medium text-gray-900 mb-2">Order Items ({{ $selectedOrder->items->count() }})</h4>
                            <div class="space-y-3">
                                @foreach($selectedOrder->items as $item)
                                    @php 
                                        $productSnapshot = is_string($item->product_snapshot) 
                                            ? json_decode($item->product_snapshot ?? '{}', true) 
                                            : ($item->product_snapshot ?? []); 
                                    @endphp
                                    <div class="flex justify-between items-center p-4 bg-gray-50 rounded-lg">
                                        <div class="flex-1">
                                            <p class="font-medium">{{ $productSnapshot['name'] ?? 'Unknown Product' }}</p>
                                            <p class="text-sm text-gray-600">{{ $productSnapshot['brand'] ?? '' }} {{ $productSnapshot['model'] ?? '' }}</p>
                                            <p class="text-sm text-gray-500">Qty: {{ $item->qty }} × ${{ number_format($item->unit_price, 2) }}</p>
                                        </div>
                                        <div class="text-right">
                                            <p class="font-medium">${{ number_format($item->subtotal, 2) }}</p>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        <!-- Order Total -->
                        <div class="border-t border-gray-200 pt-4">
                            <div class="flex justify-between items-center">
                                <span class="text-lg font-medium text-gray-900">Total</span>
                                <span class="text-lg font-bold text-gray-900">${{ number_format($selectedOrder->total, 2) }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <!-- Loading State -->
    @if($loading)
        <div class="fixed inset-0 bg-gray-600 bg-opacity-50 flex items-center justify-center z-40">
            <div class="bg-white p-6 rounded-lg shadow-lg">
                <div class="flex items-center">
                    <svg class="animate-spin -ml-1 mr-3 h-5 w-5 text-blue-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                    </svg>
                    Loading orders...
                </div>
            </div>
        </div>
    @endif
</div>
