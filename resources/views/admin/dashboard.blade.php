<x-admin.layout title="Dashboard">
    <div class="space-y-6">
        <!-- Welcome Section -->
        <div class="bg-gradient-to-r from-admin-blue to-blue-700 rounded-xl p-6 text-white">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-2xl font-bold mb-2">Welcome back, {{ Auth::user()->name }}!</h2>
                    <p class="text-blue-100">Here's what's happening at LuxeMotors today</p>
                </div>
                <div class="hidden md:block">
                    <svg class="w-16 h-16 text-blue-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 01-2 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                    </svg>
                </div>
            </div>
        </div>

        <!-- Main Statistics Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            <!-- Orders Today -->
            <x-admin.stat-card 
                title="Orders Today" 
                :value="$stats['ordersToday']" 
                icon="shopping-bag" 
                color="blue"
                :change="null"
            />

            <!-- Total Customers -->
            <x-admin.stat-card 
                title="Total Customers" 
                :value="$stats['totalCustomers']" 
                icon="users" 
                color="green"
                :change="null"
            />

            <!-- Products Available -->
            <x-admin.stat-card 
                title="Products Available" 
                :value="$stats['productsAvailable']" 
                icon="cube" 
                color="purple"
                :change="null"
            />

            <!-- Revenue This Month -->
            <x-admin.stat-card 
                title="Revenue This Month" 
                :value="'$' . number_format($stats['revenueThisMonth'], 2)" 
                icon="currency-dollar" 
                color="yellow"
                :change="$stats['revenueGrowth']"
            />
        </div>

        <!-- Secondary Statistics -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <!-- Pending Orders -->
            <div class="bg-white rounded-lg shadow card-shadow p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-600 mb-1">Pending Orders</p>
                        <p class="text-2xl font-bold text-orange-600">{{ $stats['pendingOrders'] }}</p>
                    </div>
                    <div class="w-12 h-12 bg-orange-100 rounded-lg flex items-center justify-center">
                        <svg class="w-6 h-6 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                </div>
            </div>

            <!-- Total Orders -->
            <div class="bg-white rounded-lg shadow card-shadow p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-600 mb-1">Total Orders</p>
                        <p class="text-2xl font-bold text-blue-600">{{ number_format($stats['totalOrders']) }}</p>
                    </div>
                    <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center">
                        <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l-1 12H6L5 9z"/>
                        </svg>
                    </div>
                </div>
            </div>

            <!-- Average Order Value -->
            <div class="bg-white rounded-lg shadow card-shadow p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-600 mb-1">Avg. Order Value</p>
                        <p class="text-2xl font-bold text-green-600">${{ number_format($stats['avgOrderValue'], 2) }}</p>
                    </div>
                    <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center">
                        <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"/>
                        </svg>
                    </div>
                </div>
            </div>
        </div>

        <!-- Charts and Activity Section -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <!-- Recent Activity -->
            <div class="bg-white rounded-lg shadow card-shadow">
                <div class="p-6 border-b border-gray-200">
                    <h3 class="text-lg font-semibold text-gray-900">Recent Activity</h3>
                </div>
                <div class="p-0">
                    @if(empty($recentActivity))
                        <div class="p-6 text-center text-gray-500">
                            <svg class="w-12 h-12 mx-auto mb-4 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"/>
                            </svg>
                            <p>No recent activity</p>
                        </div>
                    @else
                        <div class="max-h-96 overflow-y-auto">
                            @foreach($recentActivity as $activity)
                                <div class="flex items-start p-4 border-b border-gray-100 last:border-b-0 hover:bg-gray-50">
                                    <div class="flex-shrink-0 w-8 h-8 rounded-full flex items-center justify-center 
                                        {{ $activity['color'] === 'green' ? 'bg-green-100 text-green-600' : 
                                           ($activity['color'] === 'blue' ? 'bg-blue-100 text-blue-600' : 
                                           ($activity['color'] === 'yellow' ? 'bg-yellow-100 text-yellow-600' : 'bg-gray-100 text-gray-600')) }}">
                                        <x-admin.activity-icon :type="$activity['icon']" />
                                    </div>
                                    <div class="ml-3 flex-1 min-w-0">
                                        <p class="text-sm text-gray-900">{{ $activity['title'] }}</p>
                                        <p class="text-xs text-gray-500 mt-1">{{ $activity['time'] }}</p>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        
                        <!-- Pagination for activity -->
                        <div class="px-6 py-3 bg-gray-50 border-t border-gray-200 text-center">
                            <button class="text-sm text-admin-blue hover:underline">View All Activity</button>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Order Trends Chart -->
            <div class="bg-white rounded-lg shadow card-shadow">
                <div class="p-6 border-b border-gray-200">
                    <h3 class="text-lg font-semibold text-gray-900">Order Trends (Last 7 Days)</h3>
                </div>
                <div class="p-6">
                    <canvas id="orderTrendsChart" width="400" height="200"></canvas>
                </div>
            </div>
        </div>

        <!-- Recent Orders & Top Products -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <!-- Recent Orders -->
            <div class="bg-white rounded-lg shadow card-shadow">
                <div class="p-6 border-b border-gray-200 flex items-center justify-between">
                    <h3 class="text-lg font-semibold text-gray-900">Recent Orders</h3>
                    <a href="{{ route('admin.order-management') }}" class="text-sm text-admin-blue hover:underline">View All</a>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Order</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Customer</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Amount</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse($recentOrders as $order)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                        #{{ $order['id'] }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                        {{ $order['customer_name'] }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                        ${{ number_format($order['total_amount'], 2) }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <x-admin.status-badge :status="$order['status']" />
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-6 py-4 text-center text-gray-500">No orders yet</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Top Products -->
            <div class="bg-white rounded-lg shadow card-shadow">
                <div class="p-6 border-b border-gray-200 flex items-center justify-between">
                    <h3 class="text-lg font-semibold text-gray-900">Top Products</h3>
                    <a href="{{ route('admin.product-management') }}" class="text-sm text-admin-blue hover:underline">View All</a>
                </div>
                <div class="p-6">
                    @forelse($topProducts as $product)
                        <div class="flex items-center justify-between py-3 {{ !$loop->last ? 'border-b border-gray-200' : '' }}">
                            <div class="flex-1 min-w-0">
                                <p class="text-sm font-medium text-gray-900 truncate">{{ $product['name'] }}</p>
                                <p class="text-xs text-gray-500">${{ number_format($product['price'], 2) }}</p>
                            </div>
                            <div class="flex items-center space-x-4">
                                <div class="text-right">
                                    <p class="text-sm font-medium text-gray-900">{{ $product['total_sold'] }} sold</p>
                                    <p class="text-xs text-gray-500">${{ number_format($product['total_revenue'], 2) }}</p>
                                </div>
                                <div class="w-2 h-8 bg-admin-blue rounded-full"></div>
                            </div>
                        </div>
                    @empty
                        <p class="text-center text-gray-500 py-8">No sales data available</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        // Initialize Order Trends Chart
        document.addEventListener('DOMContentLoaded', function() {
            const ctx = document.getElementById('orderTrendsChart').getContext('2d');
            const orderData = @json($chartData['orderTrends']);
            
            new Chart(ctx, {
                type: 'line',
                data: {
                    labels: orderData.map(item => item.date),
                    datasets: [{
                        label: 'Orders',
                        data: orderData.map(item => item.orders),
                        borderColor: '#1e40af',
                        backgroundColor: 'rgba(30, 64, 175, 0.1)',
                        borderWidth: 2,
                        fill: true,
                        tension: 0.4
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: false
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                stepSize: 1
                            }
                        }
                    }
                }
            });

            // Auto-refresh stats every 5 minutes
            setInterval(refreshStats, 300000);
        });

        function refreshStats() {
            fetch('{{ route("admin.dashboard.stats") }}')
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        // Update stat values (implement based on your needs)
                        console.log('Stats refreshed:', data);
                        AdminDashboard.showToast('Dashboard updated', 'info');
                    }
                })
                .catch(error => {
                    console.error('Error refreshing stats:', error);
                });
        }
    </script>
    @endpush
</x-admin.layout>