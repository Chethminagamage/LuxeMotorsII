<div class="min-h-screen bg-gray-100 py-6">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="bg-white shadow rounded-lg mb-6">
            <div class="px-6 py-4 border-b border-gray-200">
                <div class="flex items-center justify-between">
                    <h1 class="text-2xl font-semibold text-gray-900">Analytics Dashboard</h1>
                    <div class="flex items-center space-x-4">
                        <select wire:model.live="dateRange" class="border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <option value="7">Last 7 days</option>
                            <option value="30">Last 30 days</option>
                            <option value="90">Last 90 days</option>
                            <option value="365">Last year</option>
                        </select>
                        <a href="{{ route('admin.dashboard') }}" class="text-gray-600 hover:text-gray-900">
                            ← Back to Dashboard
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Key Metrics Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-6">
            <!-- Total Revenue -->
            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex items-center">
                    <div class="flex-1">
                        <p class="text-sm font-medium text-gray-600">Total Revenue</p>
                        <p class="text-2xl font-bold text-gray-900">${{ number_format($analytics['revenue']['total'], 2) }}</p>
                        @if(isset($analytics['revenue']['growth']))
                            <div class="flex items-center mt-1">
                                @if($analytics['revenue']['growth'] >= 0)
                                    <svg class="w-4 h-4 text-green-500 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M5.293 7.707a1 1 0 010-1.414l4-4a1 1 0 011.414 0l4 4a1 1 0 01-1.414 1.414L11 5.414V17a1 1 0 11-2 0V5.414L6.707 7.707a1 1 0 01-1.414 0z" clip-rule="evenodd"></path>
                                    </svg>
                                    <span class="text-sm text-green-600">{{ number_format($analytics['revenue']['growth'], 1) }}%</span>
                                @else
                                    <svg class="w-4 h-4 text-red-500 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M14.707 12.293a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 111.414-1.414L9 14.586V3a1 1 0 112 0v11.586l2.293-2.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                    </svg>
                                    <span class="text-sm text-red-600">{{ number_format(abs($analytics['revenue']['growth']), 1) }}%</span>
                                @endif
                            </div>
                        @endif
                    </div>
                    <div class="p-3 bg-blue-100 rounded-full">
                        <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"></path>
                        </svg>
                    </div>
                </div>
            </div>

            <!-- Total Orders -->
            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex items-center">
                    <div class="flex-1">
                        <p class="text-sm font-medium text-gray-600">Total Orders</p>
                        <p class="text-2xl font-bold text-gray-900">{{ number_format($analytics['revenue']['orders_count']) }}</p>
                        <p class="text-sm text-gray-500 mt-1">Avg: ${{ number_format($analytics['revenue']['avg_order_value'], 2) }}</p>
                    </div>
                    <div class="p-3 bg-green-100 rounded-full">
                        <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
                        </svg>
                    </div>
                </div>
            </div>

            <!-- New Customers -->
            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex items-center">
                    <div class="flex-1">
                        <p class="text-sm font-medium text-gray-600">New Customers</p>
                        <p class="text-2xl font-bold text-gray-900">{{ number_format($analytics['customers']['new_customers']) }}</p>
                        <p class="text-sm text-gray-500 mt-1">{{ number_format($analytics['customers']['returning_customers']) }} returning</p>
                    </div>
                    <div class="p-3 bg-yellow-100 rounded-full">
                        <svg class="w-6 h-6 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.25 2.25 0 11-4.5 0 2.25 2.25 0 014.5 0z"></path>
                        </svg>
                    </div>
                </div>
            </div>

            <!-- Products -->
            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex items-center">
                    <div class="flex-1">
                        <p class="text-sm font-medium text-gray-600">Total Products</p>
                        <p class="text-2xl font-bold text-gray-900">{{ number_format($analytics['products']['total_products']) }}</p>
                        @if($analytics['products']['low_stock_products'] > 0)
                            <p class="text-sm text-red-500 mt-1">{{ $analytics['products']['low_stock_products'] }} low stock</p>
                        @else
                            <p class="text-sm text-green-500 mt-1">All well stocked</p>
                        @endif
                    </div>
                    <div class="p-3 bg-purple-100 rounded-full">
                        <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                        </svg>
                    </div>
                </div>
            </div>
        </div>

        <!-- Charts and Lists -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
            <!-- Daily Sales Chart -->
            <div class="bg-white rounded-lg shadow">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h3 class="text-lg font-medium text-gray-900">Daily Sales</h3>
                </div>
                <div class="p-6">
                    @if($analytics['daily_sales']->count() > 0)
                        <div class="space-y-2">
                            @foreach($analytics['daily_sales'] as $day)
                                <div class="flex items-center justify-between">
                                    <span class="text-sm text-gray-600">{{ Carbon\Carbon::parse($day->date)->format('M d') }}</span>
                                    <div class="flex items-center space-x-4">
                                        <span class="text-sm font-medium">${{ number_format($day->total, 2) }}</span>
                                        <span class="text-xs text-gray-500">{{ $day->orders }} orders</span>
                                    </div>
                                </div>
                                <div class="w-full bg-gray-200 rounded-full h-2">
                                    <div class="bg-blue-600 h-2 rounded-full" style="width: {{ $analytics['daily_sales']->max('total') > 0 ? ($day->total / $analytics['daily_sales']->max('total')) * 100 : 0 }}%"></div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p class="text-gray-500 text-center py-8">No sales data available for this period</p>
                    @endif
                </div>
            </div>

            <!-- Top Products -->
            <div class="bg-white rounded-lg shadow">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h3 class="text-lg font-medium text-gray-900">Top Selling Products</h3>
                </div>
                <div class="p-6">
                    @if($analytics['top_products']->count() > 0)
                        <div class="space-y-4">
                            @foreach($analytics['top_products'] as $item)
                                <div class="flex items-center justify-between">
                                    <div class="flex-1">
                                        <p class="text-sm font-medium text-gray-900">{{ $item->product->name }}</p>
                                        <p class="text-xs text-gray-500">{{ $item->product->brand }} {{ $item->product->model }}</p>
                                    </div>
                                    <div class="text-right">
                                        <p class="text-sm font-medium text-gray-900">{{ $item->total_sold }} sold</p>
                                        <p class="text-xs text-gray-500">${{ number_format($item->product->price, 2) }} each</p>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p class="text-gray-500 text-center py-8">No product sales data available</p>
                    @endif
                </div>
            </div>
        </div>

        <!-- Additional Analytics -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <!-- Order Status Distribution -->
            <div class="bg-white rounded-lg shadow">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h3 class="text-lg font-medium text-gray-900">Order Status Distribution</h3>
                </div>
                <div class="p-6">
                    @if($analytics['order_status']->count() > 0)
                        <div class="space-y-3">
                            @foreach($analytics['order_status'] as $status)
                                <div class="flex items-center justify-between">
                                    <span class="text-sm text-gray-600">{{ $status->orderStatus->status_name }}</span>
                                    <div class="flex items-center space-x-2">
                                        <span class="text-sm font-medium">{{ $status->count }}</span>
                                        <div class="w-16 bg-gray-200 rounded-full h-2">
                                            <div class="bg-blue-600 h-2 rounded-full" style="width: {{ $analytics['order_status']->max('count') > 0 ? ($status->count / $analytics['order_status']->max('count')) * 100 : 0 }}%"></div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p class="text-gray-500 text-center py-8">No order status data available</p>
                    @endif
                </div>
            </div>

            <!-- Recent Orders -->
            <div class="bg-white rounded-lg shadow">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h3 class="text-lg font-medium text-gray-900">Recent Orders</h3>
                </div>
                <div class="p-6">
                    @if($analytics['recent_orders']->count() > 0)
                        <div class="space-y-4">
                            @foreach($analytics['recent_orders'] as $order)
                                <div class="flex items-center justify-between">
                                    <div class="flex-1">
                                        <p class="text-sm font-medium text-gray-900">#{{ $order->order_number }}</p>
                                        <p class="text-xs text-gray-500">{{ $order->customer->name }} • {{ $order->created_at->diffForHumans() }}</p>
                                    </div>
                                    <div class="text-right">
                                        <p class="text-sm font-medium text-gray-900">${{ number_format($order->total_amount, 2) }}</p>
                                        <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-blue-100 text-blue-800">
                                            {{ $order->orderStatus->status_name }}
                                        </span>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p class="text-gray-500 text-center py-8">No recent orders</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
