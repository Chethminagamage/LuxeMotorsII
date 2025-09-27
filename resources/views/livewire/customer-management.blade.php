<div class="space-y-6">
    <!-- Header -->
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-bold text-gray-900">Customer Management</h1>
        <a href="{{ route('admin.dashboard') }}" class="text-admin-blue hover:underline">
            ← Back to Dashboard
        </a>
    </div>

    <!-- Flash Messages -->
    @if (session()->has('message'))
        <div class="bg-green-50 border border-green-200 rounded-lg p-4">
            <div class="text-green-800">{{ session('message') }}</div>
        </div>
    @endif

    @if (session()->has('error'))
        <div class="bg-red-50 border border-red-200 rounded-lg p-4">
            <div class="text-red-800">{{ session('error') }}</div>
        </div>
    @endif

    <!-- Search and Filters -->
    <div class="bg-white rounded-lg shadow card-shadow p-6">
        <div class="flex items-center space-x-4">
            <div class="flex-1">
                <input wire:model.live="search" 
                       type="text" 
                       placeholder="Search by name, email, or phone..." 
                       class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-admin-blue focus:border-transparent">
            </div>
            <button wire:click="showCreateForm" 
                    class="bg-admin-blue text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition-colors">
                Add New Customer
            </button>
        </div>
    </div>

    <!-- Customer Form Modal -->
    @if($showForm)
        <div class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50" 
             wire:click="cancel">
            <div class="relative top-10 mx-auto p-6 border w-11/12 lg:w-3/4 xl:w-1/2 shadow-lg rounded-lg bg-white"
                 wire:click.stop>
                <div class="flex items-center justify-between mb-6">
                    <h3 class="text-xl font-semibold text-gray-900">
                        {{ $editing ? 'Edit Customer' : 'Add New Customer' }}
                    </h3>
                    <button wire:click="cancel" 
                            class="text-gray-400 hover:text-gray-600 text-2xl">&times;</button>
                </div>

                <form wire:submit.prevent="save" class="space-y-6">
                    <!-- Basic Information -->
                    <div>
                        <h4 class="text-lg font-semibold text-gray-900 mb-4">Customer Information</h4>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Name -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Full Name <span class="text-red-500">*</span></label>
                                <input wire:model="name" 
                                       type="text" 
                                       placeholder="e.g., John Smith"
                                       class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-admin-blue focus:border-transparent">
                                @error('name') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                            </div>

                            <!-- Email -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Email <span class="text-red-500">*</span></label>
                                <input wire:model="email" 
                                       type="email" 
                                       placeholder="e.g., john@example.com"
                                       class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-admin-blue focus:border-transparent">
                                @error('email') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                            </div>

                            <!-- Phone -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Phone</label>
                                <input wire:model="phone" 
                                       type="tel" 
                                       placeholder="e.g., +1 (555) 123-4567"
                                       class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-admin-blue focus:border-transparent">
                                @error('phone') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                            </div>

                            <!-- Date of Birth -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Date of Birth</label>
                                <input wire:model="date_of_birth" 
                                       type="date" 
                                       class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-admin-blue focus:border-transparent">
                                @error('date_of_birth') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Address & Preferences -->
                    <div class="space-y-4">
                        <!-- Address -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Address</label>
                            <textarea wire:model="address" 
                                      rows="3"
                                      placeholder="Enter customer's address..."
                                      class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-admin-blue focus:border-transparent"></textarea>
                            @error('address') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                        </div>

                        <!-- Preferences -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Preferences</label>
                            <textarea wire:model="preferences" 
                                      rows="3"
                                      placeholder="Vehicle preferences, budget range, etc..."
                                      class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-admin-blue focus:border-transparent"></textarea>
                            @error('preferences') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <div class="flex justify-end space-x-3 pt-6 border-t border-gray-200">
                        <button type="button" 
                                wire:click="cancel" 
                                class="px-6 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition-colors">
                            Cancel
                        </button>
                        <button type="submit" 
                                wire:loading.attr="disabled"
                                wire:target="save"
                                class="px-6 py-2 bg-admin-blue text-white rounded-lg hover:bg-blue-700 transition-colors disabled:opacity-50">
                            {{ $editing ? 'Update Customer' : 'Add Customer' }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif

    <!-- Customers Table -->
    <div class="bg-white rounded-lg shadow card-shadow overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200" wire:key="customers-table">
                <thead class="bg-gray-50">
                    <tr>
                        <th wire:click="sortBy('name')" 
                            class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider cursor-pointer hover:bg-gray-100">
                            <div class="flex items-center space-x-1">
                                <span>Customer</span>
                                @if($sortField === 'name')
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                                              d="{{ $sortDirection === 'asc' ? 'M5 15l7-7 7 7' : 'M19 9l-7 7-7-7' }}"/>
                                    </svg>
                                @endif
                            </div>
                        </th>
                        <th wire:click="sortBy('email')" 
                            class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider cursor-pointer hover:bg-gray-100">
                            <div class="flex items-center space-x-1">
                                <span>Contact</span>
                                @if($sortField === 'email')
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                                              d="{{ $sortDirection === 'asc' ? 'M5 15l7-7 7 7' : 'M19 9l-7 7-7-7' }}"/>
                                    </svg>
                                @endif
                            </div>
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Orders
                        </th>
                        <th wire:click="sortBy('created_at')" 
                            class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider cursor-pointer hover:bg-gray-100">
                            <div class="flex items-center space-x-1">
                                <span>Joined</span>
                                @if($sortField === 'created_at')
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                                              d="{{ $sortDirection === 'asc' ? 'M5 15l7-7 7 7' : 'M19 9l-7 7-7-7' }}"/>
                                    </svg>
                                @endif
                            </div>
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Actions
                        </th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @if(is_array($customers) && count($customers) > 0)
                        @foreach($customers as $customer)
                            <tr class="hover:bg-gray-50" wire:key="customer-{{ $customer['id'] }}">
                                <!-- Customer Info -->
                                <td class="px-6 py-4">
                                    <div>
                                        <div class="text-sm font-medium text-gray-900">{{ $customer['name'] }}</div>
                                        @if(isset($customer['preferences']) && $customer['preferences'])
                                            <div class="text-sm text-gray-500 truncate max-w-xs">{{ $customer['preferences'] }}</div>
                                        @endif
                                    </div>
                                </td>

                                <!-- Contact -->
                                <td class="px-6 py-4">
                                    <div>
                                        <div class="text-sm text-gray-900">{{ $customer['email'] }}</div>
                                        @if(isset($customer['phone']) && $customer['phone'])
                                            <div class="text-sm text-gray-500">{{ $customer['phone'] }}</div>
                                        @endif
                                    </div>
                                </td>

                                <!-- Orders -->
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                    <div class="flex flex-col">
                                        <span>{{ $customer['orders_count'] ?? 0 }} orders</span>
                                        @if(isset($customer['orders_sum_total_amount']) && $customer['orders_sum_total_amount'])
                                            <span class="text-xs text-gray-500">${{ number_format($customer['orders_sum_total_amount']) }} total</span>
                                        @endif
                                    </div>
                                </td>

                                <!-- Joined Date -->
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    {{ \Carbon\Carbon::parse($customer['created_at'])->format('M d, Y') }}
                                </td>

                                <!-- Actions -->
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                    <div class="flex space-x-2" wire:key="actions-{{ $customer['id'] }}">
                                        <button wire:click.prevent="view({{ $customer['id'] }})" 
                                                wire:key="view-btn-{{ $customer['id'] }}"
                                                wire:loading.attr="disabled"
                                                wire:target="view"
                                                class="inline-flex items-center px-3 py-1 border border-gray-300 rounded-md text-xs font-medium text-gray-700 bg-white hover:bg-gray-50 transition-colors disabled:opacity-50 disabled:cursor-not-allowed">
                                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                            </svg>
                                            View
                                        </button>
                                        <button wire:click.prevent="edit({{ $customer['id'] }})" 
                                                wire:key="edit-btn-{{ $customer['id'] }}"
                                                wire:loading.attr="disabled"
                                                wire:target="edit"
                                                class="inline-flex items-center px-3 py-1 border border-admin-blue rounded-md text-xs font-medium text-admin-blue bg-white hover:bg-blue-50 transition-colors disabled:opacity-50 disabled:cursor-not-allowed">
                                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                            </svg>
                                            Edit
                                        </button>
                                        <button wire:click.prevent="delete({{ $customer['id'] }})" 
                                                wire:key="delete-btn-{{ $customer['id'] }}"
                                                wire:confirm="Are you sure you want to delete this customer?"
                                                wire:loading.attr="disabled"
                                                wire:target="delete"
                                                class="inline-flex items-center px-3 py-1 border border-red-300 rounded-md text-xs font-medium text-red-600 bg-white hover:bg-red-50 transition-colors disabled:opacity-50 disabled:cursor-not-allowed">
                                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                            </svg>
                                            Delete
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    @else
                        <tr>
                            <td colspan="5" class="px-6 py-8 text-center">
                                <div class="text-gray-500">
                                    <svg class="w-12 h-12 mx-auto mb-4 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                                    </svg>
                                    <p class="text-lg font-medium">No customers found</p>
                                    <p class="text-sm">Start by adding customer information to your system.</p>
                                </div>
                            </td>
                        </tr>
                    @endif
                </tbody>
            </table>
        </div>
        
        <!-- Custom Pagination -->
        @if($totalPages > 1)
            <div class="px-6 py-3 bg-gray-50 border-t border-gray-200 flex items-center justify-between">
                <div class="text-sm text-gray-700">
                    Showing {{ count($customers) }} of {{ $total }} results
                </div>
                <div class="flex space-x-2">
                    <button wire:click="previousPage" 
                            @if($currentPage <= 1) disabled @endif
                            class="px-3 py-2 border border-gray-300 rounded text-sm hover:bg-gray-50 disabled:opacity-50 disabled:cursor-not-allowed">
                        Previous
                    </button>
                    
                    @for($i = 1; $i <= $totalPages; $i++)
                        <button wire:click="gotoPage({{ $i }})"
                                class="px-3 py-2 border rounded text-sm {{ $currentPage == $i ? 'bg-admin-blue text-white border-admin-blue' : 'border-gray-300 hover:bg-gray-50' }}">
                            {{ $i }}
                        </button>
                    @endfor
                    
                    <button wire:click="nextPage" 
                            @if($currentPage >= $totalPages) disabled @endif
                            class="px-3 py-2 border border-gray-300 rounded text-sm hover:bg-gray-50 disabled:opacity-50 disabled:cursor-not-allowed">
                        Next
                    </button>
                </div>
            </div>
        @endif
    </div>

    <!-- Customer View Modal -->
    @if($showView && $viewingCustomer)
        <div class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50" 
             wire:click="closeView">
            <div class="relative top-10 mx-auto p-6 border w-11/12 lg:w-4/5 xl:w-3/4 shadow-lg rounded-lg bg-white"
                 wire:click.stop>
                <div class="flex items-center justify-between mb-6">
                    <h3 class="text-2xl font-bold text-gray-900">
                        Customer Details: {{ $viewingCustomer['name'] }}
                    </h3>
                    <button wire:click="closeView" 
                            class="text-gray-400 hover:text-gray-600 text-2xl">&times;</button>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                    <!-- Left Column - Basic Information -->
                    <div class="space-y-6">
                        <!-- Contact Information -->
                        <div class="bg-gray-50 p-4 rounded-lg">
                            <h4 class="text-lg font-semibold text-gray-900 mb-3">Contact Information</h4>
                            <div class="space-y-2 text-sm">
                                <div class="flex items-center">
                                    <span class="w-6 text-center mr-2">📧</span>
                                    <span class="font-medium text-gray-600 mr-2">Email:</span>
                                    <span class="text-gray-900">{{ $viewingCustomer['email'] }}</span>
                                </div>
                                @if($viewingCustomer['phone'])
                                    <div class="flex items-center">
                                        <span class="w-6 text-center mr-2">📞</span>
                                        <span class="font-medium text-gray-600 mr-2">Phone:</span>
                                        <span class="text-gray-900">{{ $viewingCustomer['phone'] }}</span>
                                    </div>
                                @endif
                                @if($viewingCustomer['address'])
                                    <div class="flex items-start">
                                        <span class="w-6 text-center mr-2 mt-0.5">📍</span>
                                        <span class="font-medium text-gray-600 mr-2">Address:</span>
                                        <span class="text-gray-900">{{ $viewingCustomer['address'] }}</span>
                                    </div>
                                @endif
                            </div>
                        </div>

                        <!-- Personal Information -->
                        <div>
                            <h5 class="text-lg font-semibold text-gray-900 mb-3">Personal Information</h5>
                            <div class="grid grid-cols-1 gap-4 text-sm">
                                @if($viewingCustomer['date_of_birth'])
                                    <div>
                                        <span class="font-medium text-gray-600">Date of Birth:</span>
                                        <span class="text-gray-900 ml-2">{{ \Carbon\Carbon::parse($viewingCustomer['date_of_birth'])->format('F d, Y') }}</span>
                                    </div>
                                @endif
                                <div>
                                    <span class="font-medium text-gray-600">Member Since:</span>
                                    <span class="text-gray-900 ml-2">{{ \Carbon\Carbon::parse($viewingCustomer['created_at'])->format('F d, Y') }}</span>
                                </div>
                            </div>
                        </div>

                        <!-- Preferences -->
                        @if($viewingCustomer['preferences'])
                            <div>
                                <h5 class="text-lg font-semibold text-gray-900 mb-3">Preferences</h5>
                                <p class="text-gray-700 leading-relaxed">{{ $viewingCustomer['preferences'] }}</p>
                            </div>
                        @endif
                    </div>

                    <!-- Right Column - Order History -->
                    <div class="space-y-6">
                        <!-- Order Summary -->
                        <div class="bg-gray-50 p-4 rounded-lg">
                            <h4 class="text-lg font-semibold text-gray-900 mb-3">Order Summary</h4>
                            <div class="grid grid-cols-2 gap-4 text-center">
                                <div>
                                    <div class="text-2xl font-bold text-admin-blue">{{ $viewingCustomer['orders_count'] ?? 0 }}</div>
                                    <div class="text-sm text-gray-600">Total Orders</div>
                                </div>
                                <div>
                                    <div class="text-2xl font-bold text-green-600">${{ number_format($viewingCustomer['orders_sum_total_amount'] ?? 0) }}</div>
                                    <div class="text-sm text-gray-600">Total Spent</div>
                                </div>
                            </div>
                        </div>

                        <!-- Recent Orders -->
                        @if(isset($viewingCustomer['orders']) && count($viewingCustomer['orders']) > 0)
                            <div>
                                <h5 class="text-lg font-semibold text-gray-900 mb-3">Recent Orders</h5>
                                <div class="space-y-3">
                                    @foreach(array_slice($viewingCustomer['orders'], 0, 5) as $order)
                                        <div class="border border-gray-200 rounded-lg p-3">
                                            <div class="flex items-center justify-between">
                                                <div>
                                                    <div class="text-sm font-medium">Order #{{ $order['id'] }}</div>
                                                    <div class="text-xs text-gray-500">{{ \Carbon\Carbon::parse($order['created_at'])->format('M d, Y') }}</div>
                                                </div>
                                                <div class="text-right">
                                                    <div class="text-sm font-medium">${{ number_format($order['total_amount']) }}</div>
                                                    <div class="text-xs">
                                                        <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium 
                                                            {{ $order['status'] === 'completed' ? 'bg-green-100 text-green-800' : 
                                                               ($order['status'] === 'pending' ? 'bg-yellow-100 text-yellow-800' : 'bg-gray-100 text-gray-800') }}">
                                                            {{ ucfirst($order['status']) }}
                                                        </span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @else
                            <div class="text-center py-8">
                                <svg class="w-12 h-12 mx-auto mb-4 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                                </svg>
                                <p class="text-gray-500">No orders yet</p>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="flex justify-end space-x-3 pt-6 mt-8 border-t border-gray-200">
                    <button wire:click="edit({{ $viewingCustomer['id'] }})" 
                            class="px-6 py-2 bg-admin-blue text-white rounded-lg hover:bg-blue-700 transition-colors">
                        Edit Customer
                    </button>
                    <button wire:click="closeView" 
                            class="px-6 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition-colors">
                        Close
                    </button>
                </div>
            </div>
        </div>
    @endif
</div>
