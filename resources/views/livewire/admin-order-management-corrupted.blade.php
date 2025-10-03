<div x-data="adminOrderManager()" class="min-h-screen bg-gray-50">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600;700;800;900&display=swap');
        
        * {
            font-family: 'Montserrat', sans-serif;
        }
        
        .luxury-card {
            background: white;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
            border: 1px solid rgba(0, 0, 0, 0.05);
            transition: all 0.3s ease;
        }
        
        .luxury-card:hover {
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
        }
        
        .admin-header {
            background: linear-gradient(135deg, #1a1a1a 0%, #2a2a2a 50%, #1a1a1a 100%);
        }
        
        .status-badge {
            @apply px-3 py-1 text-xs font-medium rounded-full;
        }
        
        .status-pending { @apply bg-yellow-100 text-yellow-800; }
        .status-confirmed { @apply bg-blue-100 text-blue-800; }
        .status-processing { @apply bg-purple-100 text-purple-800; }
        .status-shipped { @apply bg-indigo-100 text-indigo-800; }
        .status-delivered { @apply bg-green-100 text-green-800; }
        .status-cancelled { @apply bg-red-100 text-red-800; }

        .api-indicator {
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 1000;
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.7; }
        }
    </style>

    <!-- API Mode Indicator -->
    <div class="api-indicator">
        <div class="bg-white rounded-lg shadow-lg p-3 border-l-4 border-blue-500">
            <div class="flex items-center">
                <div class="w-3 h-3 rounded-full bg-blue-500 mr-2"></div>
                <span class="text-sm font-medium">API Mode</span>
            </div>
        </div>
    </div>

    <!-- Header -->
    <div class="admin-header text-white py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold text-white">Order Management</h1>
                    <p class="mt-2 text-gray-300">Manage customer orders with hybrid API/Livewire architecture</p>
                </div>
                <div class="flex items-center space-x-4">
                    <button 
                        wire:click="showCreateForm" 
                        class="bg-yellow-600 hover:bg-yellow-700 text-white px-6 py-3 rounded-lg font-semibold transition-colors"
                    >
                        <i class="fas fa-plus mr-2"></i>
                        Create Order
                    </button>
                </div>
            </div>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        
        <!-- Statistics Dashboard -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            <div class="luxury-card rounded-lg p-6">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <i class="fas fa-shopping-cart text-3xl text-blue-600"></i>
                    </div>
                    <div class="ml-5 w-0 flex-1">
                        <dl>
                            <dt class="text-sm font-medium text-gray-500 truncate">Total Orders</dt>
                            <dd class="text-lg font-medium text-gray-900">{{ $total ?? 0 }}</dd>
                        </dl>
                    </div>
                </div>
            </div>

            <div class="luxury-card rounded-lg p-6">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <i class="fas fa-clock text-3xl text-yellow-600"></i>
                    </div>
                    <div class="ml-5 w-0 flex-1">
                        <dl>
                            <dt class="text-sm font-medium text-gray-500 truncate">Pending Orders</dt>
                            <dd class="text-lg font-medium text-gray-900">{{ $stats['pending'] ?? 0 }}</dd>
                        </dl>
                    </div>
                </div>
            </div>

            <div class="luxury-card rounded-lg p-6">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <i class="fas fa-check-circle text-3xl text-green-600"></i>
                    </div>
                    <div class="ml-5 w-0 flex-1">
                        <dl>
                            <dt class="text-sm font-medium text-gray-500 truncate">Completed Orders</dt>
                            <dd class="text-lg font-medium text-gray-900">{{ $stats['delivered'] ?? 0 }}</dd>
                        </dl>
                    </div>
                </div>
            </div>

            <div class="luxury-card rounded-lg p-6">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <i class="fas fa-dollar-sign text-3xl text-purple-600"></i>
                    </div>
                    <div class="ml-5 w-0 flex-1">
                        <dl>
                            <dt class="text-sm font-medium text-gray-500 truncate">Total Revenue</dt>
                            <dd class="text-lg font-medium text-gray-900">${{ number_format($stats['total_revenue'] ?? 0, 2) }}</dd>
                        </dl>
                    </div>
                </div>
            </div>
        </div>

        <!-- Filters and Search -->
        <div class="luxury-card rounded-lg p-6 mb-6">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mb-4">
                <!-- Search -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Search Orders</label>
                    <input 
                        type="text" 
                        wire:model.live="search" 
                        placeholder="Search by order ID, customer name, email..."
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500"
                    >
                </div>

                <!-- Status Filter -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Status</label>
                    <select wire:model.live="statusFilter" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
                        <option value="">All Statuses</option>
                        <option value="pending">Pending</option>
                        <option value="confirmed">Confirmed</option>
                        <option value="processing">Processing</option>
                        <option value="shipped">Shipped</option>
                        <option value="delivered">Delivered</option>
                        <option value="cancelled">Cancelled</option>
                    </select>
                </div>

                <!-- Date From -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Date From</label>
                    <input 
                        type="date" 
                        wire:model.live="dateFrom" 
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500"
                    >
                </div>

                <!-- Date To -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Date To</label>
                    <input 
                        type="date" 
                        wire:model.live="dateTo" 
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500"
                    >
                </div>
            </div>

            <!-- Bulk Actions -->
            @if(count($selectedOrders) > 0)
            <div class="flex items-center space-x-4 p-4 bg-blue-50 rounded-lg">
                <span class="text-sm font-medium text-blue-800">{{ count($selectedOrders) }} orders selected</span>
                <div class="flex items-center space-x-2">
                    <select wire:model="bulkAction" class="px-3 py-2 border border-blue-300 rounded-lg text-sm">
                        <option value="">Select Action</option>
                        <option value="update_status">Update Status</option>
                        <option value="delete">Delete Orders</option>
                    </select>
                    @if($bulkAction === 'update_status')
                    <select wire:model="bulkStatus" class="px-3 py-2 border border-blue-300 rounded-lg text-sm">
                        <option value="">Select Status</option>
                        <option value="confirmed">Confirmed</option>
                        <option value="processing">Processing</option>
                        <option value="shipped">Shipped</option>
                        <option value="delivered">Delivered</option>
                        <option value="cancelled">Cancelled</option>
                    </select>
                    @endif
                    <button 
                        wire:click="executeBulkAction" 
                        class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 text-sm"
                        @if(!$bulkAction || ($bulkAction === 'update_status' && !$bulkStatus)) disabled @endif
                    >
                        Execute
                    </button>
                </div>
            </div>
            @endif
        </div>

        <!-- Orders Table -->
        <div class="luxury-card rounded-lg overflow-hidden">
            <div class="p-6 border-b border-gray-200">
                <div class="flex items-center justify-between">
                    <h3 class="text-lg font-medium text-gray-900">Orders List</h3>
                    @if($meta['using_api'] ?? false)
                    <div class="flex items-center text-sm text-green-600">
                        <i class="fas fa-plug mr-2"></i>
                        <span>API Connected</span>
                    </div>
                    @endif
                </div>
            </div>

            @if($loading)
            <div class="p-8 text-center">
                <i class="fas fa-spinner fa-spin text-2xl text-gray-400 mb-2"></i>
                <p class="text-gray-500">Loading orders...</p>
            </div>
            @else
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left">
                                <input type="checkbox" wire:model="selectAll" class="rounded border-gray-300">
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider cursor-pointer" wire:click="sortBy('id')">
                                Order ID
                                @if($sortField === 'id')
                                <i class="fas fa-sort-{{ $sortDirection === 'asc' ? 'up' : 'down' }} ml-1"></i>
                                @endif
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Customer
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Products
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Total
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Status
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Date
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Actions
                            </th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse($orders as $order)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4">
                                <input type="checkbox" wire:model="selectedOrders" value="{{ $order['id'] }}" class="rounded border-gray-300">
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                #{{ $order['id'] }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm font-medium text-gray-900">{{ $order['customer_name'] ?? 'N/A' }}</div>
                                <div class="text-sm text-gray-500">{{ $order['customer_email'] ?? 'N/A' }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                {{ count($order['items'] ?? []) }} items
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                ${{ number_format($order['total_amount'] ?? 0, 2) }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="status-badge status-{{ $order['status'] }}">
                                    {{ ucfirst($order['status']) }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                {{ date('M j, Y', strtotime($order['created_at'])) }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                <div class="flex items-center space-x-2">
                                    <button 
                                        wire:click="view({{ $order['id'] }})" 
                                        class="text-blue-600 hover:text-blue-900"
                                        title="View Order"
                                    >
                                        <i class="fas fa-eye"></i>
                                    </button>
                                    <button 
                                        wire:click="edit({{ $order['id'] }})" 
                                        class="text-indigo-600 hover:text-indigo-900"
                                        title="Edit Order"
                                    >
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <button 
                                        wire:click="confirmDelete({{ $order['id'] }})" 
                                        class="text-red-600 hover:text-red-900"
                                        title="Delete Order"
                                    >
                                        <i class="fas fa-trash"></i>
                                    </button>

                                    <!-- Quick Status Update Dropdown -->
                                    <div class="relative" x-data="{ open: false }">
                                        <button @click="open = !open" class="text-gray-600 hover:text-gray-900" title="Quick Status Update">
                                            <i class="fas fa-cog"></i>
                                        </button>
                                        <div x-show="open" @click.away="open = false" class="absolute right-0 mt-2 w-48 bg-white rounded-md shadow-lg z-10 border">
                                            <div class="py-1">
                                                <button wire:click="quickStatusUpdate({{ $order['id'] }}, 'confirmed')" class="w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Mark Confirmed</button>
                                                <button wire:click="quickStatusUpdate({{ $order['id'] }}, 'processing')" class="w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Mark Processing</button>
                                                <button wire:click="quickStatusUpdate({{ $order['id'] }}, 'shipped')" class="w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Mark Shipped</button>
                                                <button wire:click="quickStatusUpdate({{ $order['id'] }}, 'delivered')" class="w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Mark Delivered</button>
                                                <button wire:click="quickStatusUpdate({{ $order['id'] }}, 'cancelled')" class="w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-gray-100">Cancel Order</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="8" class="px-6 py-12 text-center">
                                <div class="w-16 h-16 mx-auto mb-4 bg-gray-100 rounded-full flex items-center justify-center">
                                    <i class="fas fa-shopping-cart text-2xl text-gray-400"></i>
                                </div>
                                <h3 class="text-lg font-medium text-gray-900 mb-2">No orders found</h3>
                                <p class="text-gray-500">Try adjusting your search criteria or create a new order.</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @endif

            <!-- Pagination -->
            @if($totalPages > 1)
            <div class="px-6 py-4 bg-gray-50 border-t border-gray-200">
                <div class="flex items-center justify-between">
                    <div class="flex items-center space-x-2">
                        <span class="text-sm text-gray-700">
                            Showing {{ (($currentPage - 1) * $perPage) + 1 }} to {{ min($currentPage * $perPage, $total) }} of {{ $total }} results
                        </span>
                        @if($currentPage > 1)
                        <button 
                            wire:click="gotoPage({{ $currentPage - 1 }})" 
                            class="px-3 py-2 text-sm font-medium text-gray-500 bg-white border border-gray-300 rounded-lg hover:bg-gray-50"
                        >
                            Previous
                        </button>
                        @endif
                        
                        @for($i = max(1, $currentPage - 2); $i <= min($totalPages, $currentPage + 2); $i++)
                        <button 
                            wire:click="gotoPage({{ $i }})" 
                            class="px-3 py-2 text-sm font-medium {{ $i === $currentPage ? 'text-blue-600 bg-blue-50 border-blue-300' : 'text-gray-500 bg-white border-gray-300' }} border rounded-lg hover:bg-gray-50"
                        >
                            {{ $i }}
                        </button>
                        @endfor
                        
                        @if($currentPage < $totalPages)
                        <button 
                            wire:click="gotoPage({{ $currentPage + 1 }})" 
                            class="px-3 py-2 text-sm font-medium text-gray-500 bg-white border border-gray-300 rounded-lg hover:bg-gray-50"
                        >
                            Next
                        </button>
                        @endif
                    </div>
                </div>
            </div>
            @endif
        </div>
    </div>

    <!-- Create/Edit Order Modal -->
    @if($showForm)
    <div class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50" wire:click="closeModals">
        <div class="relative top-20 mx-auto p-5 border w-11/12 md:w-3/4 lg:w-1/2 shadow-lg rounded-md bg-white" wire:click.stop>
            <div class="mt-3">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-medium text-gray-900">
                        {{ $editing ? 'Edit Order' : 'Create New Order' }}
                    </h3>
                    <button wire:click="closeModals" class="text-gray-400 hover:text-gray-600">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
                
                <form wire:submit.prevent="save" class="space-y-4">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Customer Email</label>
                            <input type="email" wire:model="form.customer_email" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                            @error('form.customer_email') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Customer Name</label>
                            <input type="text" wire:model="form.customer_name" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                            @error('form.customer_name') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Status</label>
                            <select wire:model="form.status" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                <option value="pending">Pending</option>
                                <option value="confirmed">Confirmed</option>
                                <option value="processing">Processing</option>
                                <option value="shipped">Shipped</option>
                                <option value="delivered">Delivered</option>
                                <option value="cancelled">Cancelled</option>
                            </select>
                            @error('form.status') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Total Amount</label>
                            <input type="number" step="0.01" wire:model="form.total_amount" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                            @error('form.total_amount') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                        </div>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Notes</label>
                        <textarea wire:model="form.notes" rows="3" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"></textarea>
                        @error('form.notes') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                    </div>
                    
                    <div class="flex justify-end space-x-3 pt-4">
                        <button type="button" wire:click="closeModals" class="px-4 py-2 text-sm font-medium text-gray-700 bg-gray-100 border border-gray-300 rounded-md hover:bg-gray-200">
                            Cancel
                        </button>
                        <button type="submit" class="px-4 py-2 text-sm font-medium text-white bg-blue-600 border border-transparent rounded-md hover:bg-blue-700">
                            {{ $editing ? 'Update' : 'Create' }} Order
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    @endif

    <!-- View Order Modal -->
    @if($showView && $viewingOrder)
    <div class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50">
        <div class="relative top-10 mx-auto p-5 border w-11/12 md:w-4/5 lg:w-3/4 shadow-lg rounded-md bg-white">
            <div class="mt-3">
                <div class="flex items-center justify-between mb-6">
                    <h3 class="text-xl font-medium text-gray-900">Order Details #{{ $viewingOrder['id'] }}</h3>
                    <button wire:click="closeModals" class="text-gray-400 hover:text-gray-600">
                        <i class="fas fa-times text-xl"></i>
                    </button>
                </div>
                
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                    <!-- Order Information -->
                    <div class="space-y-4">
                        <div>
                            <h4 class="text-lg font-medium text-gray-900 mb-3">Order Information</h4>
                            <div class="bg-gray-50 p-4 rounded-lg space-y-2">
                                <div class="flex justify-between">
                                    <span class="text-sm font-medium text-gray-700">Order ID:</span>
                                    <span class="text-sm text-gray-900">#{{ $viewingOrder['id'] }}</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-sm font-medium text-gray-700">Status:</span>
                                    <span class="status-badge status-{{ $viewingOrder['status'] }}">
                                        {{ ucfirst($viewingOrder['status']) }}
                                    </span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-sm font-medium text-gray-700">Total Amount:</span>
                                    <span class="text-sm font-bold text-gray-900">${{ number_format($viewingOrder['total_amount'] ?? 0, 2) }}</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-sm font-medium text-gray-700">Created:</span>
                                    <span class="text-sm text-gray-900">{{ date('M j, Y g:i A', strtotime($viewingOrder['created_at'])) }}</span>
                                </div>
                            </div>
                        </div>

                        <!-- Customer Information -->
                        <div>
                            <h4 class="text-lg font-medium text-gray-900 mb-3">Customer Information</h4>
                            <div class="bg-gray-50 p-4 rounded-lg space-y-2">
                                <div class="flex justify-between">
                                    <span class="text-sm font-medium text-gray-700">Name:</span>
                                    <span class="text-sm text-gray-900">{{ $viewingOrder['customer_name'] ?? 'N/A' }}</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-sm font-medium text-gray-700">Email:</span>
                                    <span class="text-sm text-gray-900">{{ $viewingOrder['customer_email'] ?? 'N/A' }}</span>
                                </div>
                            </div>
                        </div>
                        
                        @if(!empty($viewingOrder['notes']))
                        <div>
                            <h4 class="text-lg font-medium text-gray-900 mb-3">Notes</h4>
                            <div class="bg-gray-50 p-4 rounded-lg">
                                <p class="text-sm text-gray-700">{{ $viewingOrder['notes'] }}</p>
                            </div>
                        </div>
                        @endif
                    </div>

                    <!-- Order Items -->
                    <div>
                        <h4 class="text-lg font-medium text-gray-900 mb-3">Order Items</h4>
                        @if(!empty($viewingOrder['items']))
                        <div class="space-y-3">
                            @foreach($viewingOrder['items'] as $item)
                            <div class="bg-gray-50 p-4 rounded-lg">
                                <div class="flex justify-between items-start">
                                    <div>
                                        <h5 class="text-sm font-medium text-gray-900">{{ $item['product_name'] ?? 'Product' }}</h5>
                                        <p class="text-xs text-gray-500">Quantity: {{ $item['quantity'] ?? 1 }}</p>
                                    </div>
                                    <div class="text-right">
                                        <p class="text-sm font-medium text-gray-900">${{ number_format($item['price'] ?? 0, 2) }}</p>
                                        <p class="text-xs text-gray-500">Each</p>
                                    </div>
                                </div>
                                <div class="mt-2 pt-2 border-t border-gray-200">
                                    <div class="flex justify-between">
                                        <span class="text-sm font-medium text-gray-700">Subtotal:</span>
                                        <span class="text-sm font-bold text-gray-900">${{ number_format(($item['price'] ?? 0) * ($item['quantity'] ?? 1), 2) }}</span>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                        @else
                        <div class="bg-gray-50 p-4 rounded-lg text-center">
                            <p class="text-sm text-gray-500">No items found for this order</p>
                        </div>
                        @endif
                    </div>
                </div>
                
                <div class="flex justify-end space-x-3 mt-6 pt-6 border-t border-gray-200">
                    <button wire:click="edit({{ $viewingOrder['id'] }})" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                        Edit Order
                    </button>
                    <button wire:click="closeModals" class="px-4 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50">
                        Close
                    </button>
                </div>
            </div>
        </div>
    </div>
    @endif

    <!-- Delete Confirmation Modal -->
    @if($showDeleteConfirm)
    <div class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50">
        <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
            <div class="mt-3 text-center">
                <div class="mx-auto flex items-center justify-center h-12 w-12 rounded-full bg-red-100">
                    <i class="fas fa-exclamation-triangle text-red-600"></i>
                </div>
                <h3 class="text-lg font-medium text-gray-900 mt-2">Delete Order</h3>
                <div class="mt-2 px-7 py-3">
                    <p class="text-sm text-gray-500">
                        Are you sure you want to delete this order? This action cannot be undone.
                    </p>
                </div>
                <div class="flex justify-center space-x-3 px-4 py-3">
                    <button wire:click="closeModals" class="px-4 py-2 bg-gray-300 text-gray-800 rounded-lg hover:bg-gray-400">
                        Cancel
                    </button>
                    <button wire:click="delete" class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700">
                        Delete Order
                    </button>
                </div>
            </div>
        </div>
    </div>
    @endif

    <!-- API Integration Scripts -->
    <script src="{{ asset('js/admin-order-api.js') }}"></script>
    
    <script>
        function adminOrderManager() {
            return {
                apiMode: @json($useApiMode),
                
                init() {
                    console.log('Admin Order Manager initialized');
                    
                    // Setup API mode if available
                    if (window.adminOrderAPI && this.apiMode) {
                        console.log('API mode enabled');
                    }
                },
                
                demoCreateOrderAPI() {
                    if (window.adminOrderAPI) {
                        window.adminOrderAPI.createOrder({
                            customer_email: 'demo@example.com',
                            customer_name: 'Demo Customer',
                            total_amount: 299.99,
                            status: 'pending',
                            notes: 'Demo order created via API'
                        });
                    }
                },
                
                demoUpdateOrderAPI() {
                    if (window.adminOrderAPI && this.orders && this.orders.length > 0) {
                        const firstOrder = this.orders[0];
                        window.adminOrderAPI.updateOrder(firstOrder.id, {
                            status: 'confirmed',
                            notes: 'Updated via API demo'
                        });
                    }
                },
                
                demoFetchStatsAPI() {
                    if (window.adminOrderAPI) {
                        window.adminOrderAPI.fetchStats();
                    }
                }
            }
        }

        // Global demo functions for testing
        function demoCreateAPI() {
            if (window.adminOrderAPI) {
                const manager = Alpine.$data(document.querySelector('[x-data]'));
                manager.demoCreateOrderAPI();
            }
        }

        function demoUpdateAPI() {
            if (window.adminOrderAPI) {
                const manager = Alpine.$data(document.querySelector('[x-data]'));
                manager.demoUpdateOrderAPI();
            }
        }

        function demoStatsAPI() {
            if (window.adminOrderAPI) {
                const manager = Alpine.$data(document.querySelector('[x-data]'));
                manager.demoFetchStatsAPI();
            }
        }

        function demoLivewireCreate() {
            window.Livewire.find('{{ $_instance->getId() }}').call('openCreateModal');
        }
    </script>
</div>