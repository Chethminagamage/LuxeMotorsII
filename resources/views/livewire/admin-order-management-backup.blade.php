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
                        <div class="w-8 h-8 bg-blue-500 rounded-md flex items-center justify-center">
                            <i class="fas fa-shopping-cart text-white"></i>
                        </div>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-500">Total Orders</p>
                        <p class="text-2xl font-semibold text-gray-900">{{ number_format($orderStats['total_orders'] ?? 0) }}</p>
                    </div>
                </div>
            </div>

            <div class="luxury-card rounded-lg p-6">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <div class="w-8 h-8 bg-yellow-500 rounded-md flex items-center justify-center">
                            <i class="fas fa-clock text-white"></i>
                        </div>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-500">Pending Orders</p>
                        <p class="text-2xl font-semibold text-gray-900">{{ number_format($orderStats['pending_orders'] ?? 0) }}</p>
                    </div>
                </div>
            </div>

            <div class="luxury-card rounded-lg p-6">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <div class="w-8 h-8 bg-green-500 rounded-md flex items-center justify-center">
                            <i class="fas fa-check-circle text-white"></i>
                        </div>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-500">Delivered</p>
                        <p class="text-2xl font-semibold text-gray-900">{{ number_format($orderStats['delivered_orders'] ?? 0) }}</p>
                    </div>
                </div>
            </div>

            <div class="luxury-card rounded-lg p-6">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <div class="w-8 h-8 bg-purple-500 rounded-md flex items-center justify-center">
                            <i class="fas fa-dollar-sign text-white"></i>
                        </div>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-500">Total Revenue</p>
                        <p class="text-2xl font-semibold text-gray-900">${{ number_format($orderStats['total_revenue'] ?? 0, 2) }}</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Filters and Search -->
        <div class="luxury-card rounded-lg p-6 mb-8">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-4">
                <!-- Search -->
                <div class="lg:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Search Orders</label>
                    <input 
                        type="text" 
                        wire:model.debounce.300ms="search"
                        placeholder="Search by order ID, customer name, or email..."
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-yellow-500 focus:border-yellow-500"
                    >
                </div>

                <!-- Status Filter -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Status</label>
                    <select wire:model="statusFilter" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-yellow-500 focus:border-yellow-500">
                        <option value="all">All Statuses</option>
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
                        wire:model="dateFrom"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-yellow-500 focus:border-yellow-500"
                    >
                </div>

                <!-- Date To -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Date To</label>
                    <input 
                        type="date" 
                        wire:model="dateTo"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-yellow-500 focus:border-yellow-500"
                    >
                </div>
            </div>

            <!-- Bulk Actions -->
            @if(count($selectedOrders) > 0)
            <div class="mt-4 p-4 bg-blue-50 rounded-lg border border-blue-200">
                <div class="flex items-center justify-between">
                    <span class="text-sm font-medium text-blue-900">
                        {{ count($selectedOrders) }} order(s) selected
                    </span>
                    <div class="flex items-center space-x-4">
                        <select wire:model="bulkAction" class="px-3 py-1 border border-blue-300 rounded text-sm">
                            <option value="">Select Action</option>
                            <option value="update_status">Update Status</option>
                            <option value="delete">Delete</option>
                        </select>
                        
                        @if($bulkAction === 'update_status')
                        <select wire:model="bulkStatus" class="px-3 py-1 border border-blue-300 rounded text-sm">
                            <option value="">Select Status</option>
                            <option value="pending">Pending</option>
                            <option value="confirmed">Confirmed</option>
                            <option value="processing">Processing</option>
                            <option value="shipped">Shipped</option>
                            <option value="delivered">Delivered</option>
                            <option value="cancelled">Cancelled</option>
                        </select>
                        @endif
                        
                        <button 
                            wire:click="executeBulkAction"
                            class="px-4 py-1 bg-blue-600 text-white rounded text-sm hover:bg-blue-700"
                        >
                            Execute
                        </button>
                        
                        <button 
                            wire:click="deselectAllOrders"
                            class="px-4 py-1 bg-gray-500 text-white rounded text-sm hover:bg-gray-600"
                        >
                            Deselect All
                        </button>
                    </div>
                </div>
            </div>
            @endif
        </div>

        <!-- Orders Table -->
        <div class="luxury-card rounded-lg overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-200">
                <div class="flex items-center justify-between">
                    <h3 class="text-lg font-semibold text-gray-900">Orders</h3>
                    <div class="flex items-center space-x-4">
                        <span class="text-sm text-gray-500">
                            Showing {{ $meta['from'] ?? 0 }} to {{ $meta['to'] ?? 0 }} of {{ $meta['total'] ?? 0 }} results
                        </span>
                        
                        @if($meta['using_api'] ?? false)
                        <span class="px-2 py-1 bg-blue-100 text-blue-800 text-xs rounded-full">API Mode</span>
                        @else
                        <span class="px-2 py-1 bg-green-100 text-green-800 text-xs rounded-full">Direct DB</span>
                        @endif
                    </div>
                </div>
            </div>

            @if($loading)
            <div class="p-8 text-center">
                <div class="inline-block animate-spin rounded-full h-8 w-8 border-b-2 border-yellow-600"></div>
                <p class="mt-2 text-gray-600">Loading orders...</p>
            </div>
            @elseif(count($orders) > 0)
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left">
                                <input 
                                    type="checkbox" 
                                    @change="$event.target.checked ? $wire.selectAllOrders() : $wire.deselectAllOrders()"
                                    class="rounded border-gray-300 text-yellow-600 focus:ring-yellow-500"
                                >
                            </th>
                            <th 
                                wire:click="sortBy('id')"
                                class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider cursor-pointer hover:bg-gray-100"
                            >
                                Order ID
                                @if($sortField === 'id')
                                    <i class="fas fa-sort-{{ $sortDirection === 'asc' ? 'up' : 'down' }} ml-1"></i>
                                @endif
                            </th>
                            <th 
                                wire:click="sortBy('customer_id')"
                                class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider cursor-pointer hover:bg-gray-100"
                            >
                                Customer
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Status
                            </th>
                            <th 
                                wire:click="sortBy('total_amount')"
                                class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider cursor-pointer hover:bg-gray-100"
                            >
                                Total
                            </th>
                            <th 
                                wire:click="sortBy('created_at')"
                                class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider cursor-pointer hover:bg-gray-100"
                            >
                                Order Date
                            </th>
                            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Actions
                            </th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($orders as $order)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4">
                                <input 
                                    type="checkbox" 
                                    wire:click="toggleOrderSelection({{ $order['id'] }})"
                                    @checked(in_array($order['id'], $selectedOrders))
                                    class="rounded border-gray-300 text-yellow-600 focus:ring-yellow-500"
                                >
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm font-medium text-gray-900">#{{ $order['id'] }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm text-gray-900">{{ $order['customer_name'] ?? 'N/A' }}</div>
                                <div class="text-sm text-gray-500">{{ $order['customer_email'] ?? 'N/A' }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="status-badge status-{{ $order['status'] }}">
                                    {{ ucfirst($order['status']) }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                ${{ number_format($order['total_amount'], 2) }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                {{ \Carbon\Carbon::parse($order['created_at'])->format('M d, Y') }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                <div class="flex justify-end space-x-2">
                                    <button 
                                        wire:click="view({{ $order['id'] }})"
                                        class="text-blue-600 hover:text-blue-900"
                                        title="View Order"
                                    >
                                        <i class="fas fa-eye"></i>
                                    </button>
                                    <button 
                                        wire:click="edit({{ $order['id'] }})"
                                        class="text-yellow-600 hover:text-yellow-900"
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
                                    <div x-data="{ open: false }" class="relative">
                                        <button 
                                            @click="open = !open"
                                            class="text-purple-600 hover:text-purple-900"
                                            title="Quick Status Update"
                                        >
                                            <i class="fas fa-cog"></i>
                                        </button>
                                        <div 
                                            x-show="open" 
                                            @click.away="open = false"
                                            x-transition
                                            class="absolute right-0 mt-2 w-48 bg-white rounded-md shadow-lg z-10 border border-gray-200"
                                        >
                                            <div class="py-1">
                                                <button 
                                                    wire:click="updateStatus({{ $order['id'] }}, 'pending')"
                                                    @click="open = false"
                                                    class="block w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-gray-100"
                                                >
                                                    Mark as Pending
                                                </button>
                                                <button 
                                                    wire:click="updateStatus({{ $order['id'] }}, 'confirmed')"
                                                    @click="open = false"
                                                    class="block w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-gray-100"
                                                >
                                                    Mark as Confirmed
                                                </button>
                                                <button 
                                                    wire:click="updateStatus({{ $order['id'] }}, 'processing')"
                                                    @click="open = false"
                                                    class="block w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-gray-100"
                                                >
                                                    Mark as Processing
                                                </button>
                                                <button 
                                                    wire:click="updateStatus({{ $order['id'] }}, 'shipped')"
                                                    @click="open = false"
                                                    class="block w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-gray-100"
                                                >
                                                    Mark as Shipped
                                                </button>
                                                <button 
                                                    wire:click="updateStatus({{ $order['id'] }}, 'delivered')"
                                                    @click="open = false"
                                                    class="block w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-gray-100"
                                                >
                                                    Mark as Delivered
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            @if($totalPages > 1)
            <div class="px-6 py-4 border-t border-gray-200">
                <div class="flex items-center justify-between">
                    <div class="flex items-center space-x-2">
                        <span class="text-sm text-gray-700">
                            Showing {{ (($currentPage - 1) * $perPage) + 1 }} to {{ min($currentPage * $perPage, $total) }} of {{ $total }} results
                        </span>
                    </div>
                    
                    <div class="flex items-center space-x-2">
                        @if($currentPage > 1)
                            <button 
                                wire:click="previousPage"
                                class="px-3 py-1 text-sm bg-white text-gray-700 hover:bg-gray-50 border rounded"
                            >
                                Previous
                            </button>
                        @endif
                        
                        @for($i = 1; $i <= $totalPages; $i++)
                            <button 
                                wire:click="gotoPage({{ $i }})"
                                class="px-3 py-1 text-sm {{ $currentPage === $i ? 'bg-yellow-600 text-white' : 'bg-white text-gray-700 hover:bg-gray-50' }} border rounded"
                            >
                                {{ $i }}
                            </button>
                        @endfor
                        
                        @if($currentPage < $totalPages)
                            <button 
                                wire:click="nextPage"
                                class="px-3 py-1 text-sm bg-white text-gray-700 hover:bg-gray-50 border rounded"
                            >
                                Next
                            </button>
                        @endif
                    </div>
                </div>
            </div>
            @endif
            @else
            <div class="p-8 text-center">
                <div class="w-16 h-16 mx-auto mb-4 bg-gray-100 rounded-full flex items-center justify-center">
                    <i class="fas fa-shopping-cart text-2xl text-gray-400"></i>
                </div>
                <h3 class="text-lg font-medium text-gray-900 mb-2">No orders found</h3>
                <p class="text-gray-500">Try adjusting your search criteria or create a new order.</p>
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
                            <label class="block text-sm font-medium text-gray-700 mb-2">Customer</label>
                            <select wire:model="customer_id" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-yellow-500" required>
                                <option value="">Select Customer</option>
                                @foreach($customers as $customer)
                                <option value="{{ $customer['id'] }}">{{ $customer['name'] }} ({{ $customer['email'] }})</option>
                                @endforeach
                            </select>
                            @error('customer_id') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Status</label>
                            <select wire:model="status" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-yellow-500">
                                <option value="pending">Pending</option>
                                <option value="confirmed">Confirmed</option>
                                <option value="processing">Processing</option>
                                <option value="shipped">Shipped</option>
                                <option value="delivered">Delivered</option>
                                <option value="cancelled">Cancelled</option>
                            </select>
                            @error('status') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                        </div>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Total Amount</label>
                        <input type="number" step="0.01" wire:model="total_amount" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-yellow-500" required>
                        @error('total_amount') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Notes</label>
                        <textarea wire:model="notes" rows="3" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-yellow-500" placeholder="Order notes..."></textarea>
                        @error('notes') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                    </div>
                    
                    <div class="flex justify-end space-x-3 pt-4">
                        <button type="button" wire:click="closeModals" class="px-4 py-2 bg-gray-300 text-gray-700 rounded-lg hover:bg-gray-400">
                            Cancel
                        </button>
                        <button type="submit" class="px-4 py-2 bg-yellow-600 text-white rounded-lg hover:bg-yellow-700">
                            {{ $editing ? 'Update Order' : 'Create Order' }}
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
                        <div class="bg-gray-50 p-4 rounded-lg">
                            <h4 class="font-semibold text-gray-900 mb-3">Order Information</h4>
                            <div class="space-y-2">
                                <div class="flex justify-between">
                                    <span class="text-gray-600">Order ID:</span>
                                    <span class="font-medium">#{{ $viewingOrder['id'] }}</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-gray-600">Status:</span>
                                    <span class="status-badge status-{{ $viewingOrder['status'] }}">
                                        {{ ucfirst($viewingOrder['status']) }}
                                    </span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-gray-600">Total Amount:</span>
                                    <span class="font-medium text-lg">${{ number_format($viewingOrder['total_amount'], 2) }}</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-gray-600">Order Date:</span>
                                    <span>{{ \Carbon\Carbon::parse($viewingOrder['created_at'])->format('M d, Y H:i A') }}</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-gray-600">Last Updated:</span>
                                    <span>{{ \Carbon\Carbon::parse($viewingOrder['updated_at'])->format('M d, Y H:i A') }}</span>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Customer Information -->
                        <div class="bg-gray-50 p-4 rounded-lg">
                            <h4 class="font-semibold text-gray-900 mb-3">Customer Information</h4>
                            <div class="space-y-2">
                                <div class="flex justify-between">
                                    <span class="text-gray-600">Name:</span>
                                    <span>{{ $viewingOrder['customer_name'] ?? 'N/A' }}</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-gray-600">Email:</span>
                                    <span>{{ $viewingOrder['customer_email'] ?? 'N/A' }}</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-gray-600">Phone:</span>
                                    <span>{{ $viewingOrder['customer_phone'] ?? 'N/A' }}</span>
                                </div>
                            </div>
                        </div>

                        @if(!empty($viewingOrder['notes']))
                        <div class="bg-yellow-50 p-4 rounded-lg">
                            <h4 class="font-semibold text-gray-900 mb-2">Notes</h4>
                            <p class="text-gray-700">{{ $viewingOrder['notes'] }}</p>
                        </div>
                        @endif
                    </div>
                    
                    <!-- Order Items -->
                    <div>
                        <div class="bg-gray-50 p-4 rounded-lg">
                            <h4 class="font-semibold text-gray-900 mb-3">Order Items</h4>
                            @if(!empty($viewingOrder['items']))
                            <div class="space-y-3">
                                @foreach($viewingOrder['items'] as $item)
                                <div class="bg-white p-3 rounded border">
                                    <div class="flex justify-between items-start">
                                        <div>
                                            <h5 class="font-medium">
                                                {{ $item['product_name'] ?? 'Product N/A' }}
                                            </h5>
                                            <p class="text-sm text-gray-600">Quantity: {{ $item['quantity'] ?? 0 }}</p>
                                            <p class="text-sm text-gray-600">Unit Price: ${{ number_format($item['unit_price'] ?? 0, 2) }}</p>
                                        </div>
                                        <div class="text-right">
                                            <p class="font-semibold">${{ number_format($item['total_price'] ?? 0, 2) }}</p>
                                        </div>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                            @else
                            <p class="text-gray-500 text-center py-4">No items found for this order.</p>
                            @endif
                        </div>
                    </div>
                </div>
                
                <div class="flex justify-end space-x-3 pt-6 border-t">
                    <button wire:click="closeModals" class="px-6 py-2 bg-gray-300 text-gray-700 rounded-lg hover:bg-gray-400">
                        Close
                    </button>
                    <button wire:click="edit({{ $viewingOrder['id'] }})" class="px-6 py-2 bg-yellow-600 text-white rounded-lg hover:bg-yellow-700">
                        Edit Order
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
                <h3 class="text-lg font-medium text-gray-900 mt-4">Delete Order</h3>
                <div class="mt-2 px-7 py-3">
                    <p class="text-sm text-gray-500">
                        Are you sure you want to delete order #{{ $editingOrderId }}? This action cannot be undone.
                    </p>
                </div>
                <div class="flex justify-center space-x-3 px-4 py-3">
                    <button wire:click="closeModals" class="px-4 py-2 bg-gray-300 text-gray-700 rounded-lg hover:bg-gray-400">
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
                    
                    // Initialize API token if needed
                    if (this.apiMode && window.adminOrderAPI) {
                        window.adminOrderAPI.initializeToken();
                    }
                    
                    // Listen for API/Livewire mode changes
                    this.$watch('apiMode', (value) => {
                        if (value) {
                            this.enableApiMode();
                        } else {
                            this.disableApiMode();
                        }
                    });

                    // Listen for order events from API
                    this.setupAPIEventListeners();
                },

                enableApiMode() {
                    if (window.adminOrderAPI) {
                        document.dispatchEvent(new CustomEvent('api-mode-enabled'));
                        this.showNotification('Switched to API Mode - Using REST endpoints', 'info');
                    }
                },

                disableApiMode() {
                    if (window.adminOrderAPI) {
                        document.dispatchEvent(new CustomEvent('api-mode-disabled'));
                        this.showNotification('Switched to Livewire Mode - Using direct database', 'info');
                    }
                },

                setupAPIEventListeners() {
                    // Listen for API-triggered events
                    window.addEventListener('orderCreated', (event) => {
                        if (event.detail.source === 'api') {
                            this.$wire.call('loadOrders');
                            this.$wire.call('loadOrderStats');
                        }
                    });

                    window.addEventListener('orderUpdated', (event) => {
                        if (event.detail.source === 'api') {
                            this.$wire.call('loadOrders');
                            this.$wire.call('loadOrderStats');
                        }
                    });

                    window.addEventListener('orderDeleted', (event) => {
                        if (event.detail.source === 'api') {
                            this.$wire.call('loadOrders');
                            this.$wire.call('loadOrderStats');
                        }
                    });
                },

                // Demo functions to showcase both approaches
                async demoCreateOrderAPI() {
                    if (!window.adminOrderAPI) {
                        this.showNotification('API manager not initialized', 'error');
                        return;
                    }

                    const demoOrderData = {
                        customer_id: 1,
                        status: 'pending',
                        total_amount: 75000.00,
                        notes: 'Demo order created via API - ' + new Date().toISOString()
                    };

                    try {
                        await window.adminOrderAPI.createOrder(demoOrderData);
                    } catch (error) {
                        console.error('Demo API create failed:', error);
                    }
                },

                async demoUpdateOrderAPI() {
                    if (!window.adminOrderAPI) {
                        this.showNotification('API manager not initialized', 'error');
                        return;
                    }

                    // Get the first order ID from the table
                    const firstOrderRow = document.querySelector('table tbody tr');
                    if (!firstOrderRow) {
                        this.showNotification('No orders available for demo update', 'warning');
                        return;
                    }

                    const orderIdCell = firstOrderRow.querySelector('td:nth-child(2)');
                    const orderId = orderIdCell.textContent.replace('#', '').trim();

                    const updateData = {
                        status: 'confirmed',
                        notes: 'Order updated via API demo - ' + new Date().toISOString()
                    };

                    try {
                        await window.adminOrderAPI.updateOrder(orderId, updateData);
                    } catch (error) {
                        console.error('Demo API update failed:', error);
                    }
                },

                async demoFetchStatsAPI() {
                    if (!window.adminOrderAPI) {
                        this.showNotification('API manager not initialized', 'error');
                        return;
                    }

                    try {
                        const stats = await window.adminOrderAPI.fetchOrderStats();
                        this.showNotification(`API Stats: ${stats.total_orders} total orders, $${stats.total_revenue} revenue`, 'success');
                    } catch (error) {
                        console.error('Demo API stats fetch failed:', error);
                    }
                },

                showNotification(message, type = 'info') {
                    // Use the API manager's notification system
                    if (window.adminOrderAPI) {
                        window.adminOrderAPI.showNotification(message, type);
                    } else {
                        console.log(`${type.toUpperCase()}: ${message}`);
                    }
                },

                // Quick action methods that can use either Livewire or API
                quickCreateOrder() {
                    if (this.apiMode && window.adminOrderAPI) {
                        window.adminOrderAPI.openCreateModalAPI();
                    } else {
                        this.$wire.call('openCreateModal');
                    }
                },

                quickUpdateStatus(orderId, status) {
                    if (this.apiMode && window.adminOrderAPI) {
                        window.adminOrderAPI.updateOrderStatus(orderId, status);
                    } else {
                        this.$wire.call('updateOrderStatus', orderId, status);
                    }
                },

                quickDeleteOrder(orderId) {
                    if (this.apiMode && window.adminOrderAPI) {
                        if (confirm('Delete this order via API? This action cannot be undone.')) {
                            window.adminOrderAPI.deleteOrder(orderId);
                        }
                    } else {
                        this.$wire.call('confirmDelete', orderId);
                    }
                }
            }
        }

        // Demo functions for testing both approaches
        document.addEventListener('DOMContentLoaded', function() {
            // Add demo buttons for testing
            const headerActions = document.querySelector('.admin-header .flex.items-center.space-x-4');
            if (headerActions) {
                // Demo API Operations button
                const demoButton = document.createElement('button');
                demoButton.className = 'bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg font-semibold transition-colors text-sm';
                demoButton.innerHTML = '<i class="fas fa-code mr-2"></i>API Demo';
                demoButton.onclick = function() {
                    showDemoModal();
                };
                headerActions.appendChild(demoButton);
            }
        });

        function showDemoModal() {
            const modal = document.createElement('div');
            modal.className = 'fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50';
            modal.innerHTML = `
                <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
                    <div class="mt-3">
                        <h3 class="text-lg font-medium text-gray-900 mb-4">API vs Livewire Demo</h3>
                        <p class="text-sm text-gray-600 mb-4">Test both API and Livewire approaches:</p>
                        
                        <div class="space-y-3">
                            <button onclick="demoCreateAPI()" class="w-full px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
                                Create Order (API)
                            </button>
                            <button onclick="demoUpdateAPI()" class="w-full px-4 py-2 bg-green-600 text-white rounded hover:bg-green-700">
                                Update Order (API)
                            </button>
                            <button onclick="demoStatsAPI()" class="w-full px-4 py-2 bg-purple-600 text-white rounded hover:bg-purple-700">
                                Fetch Stats (API)
                            </button>
                            <button onclick="demoLivewireCreate()" class="w-full px-4 py-2 bg-yellow-600 text-white rounded hover:bg-yellow-700">
                                Create Order (Livewire)
                            </button>
                        </div>
                        
                        <div class="flex justify-end mt-4">
                            <button onclick="this.closest('.fixed').remove()" class="px-4 py-2 bg-gray-300 text-gray-700 rounded hover:bg-gray-400">
                                Close
                            </button>
                        </div>
                    </div>
                </div>
            `;
            document.body.appendChild(modal);
        }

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