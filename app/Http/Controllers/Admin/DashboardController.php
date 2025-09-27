<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Customer;
use App\Models\Product;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;

class DashboardController extends Controller
{
    /**
     * Display the admin dashboard with comprehensive statistics.
     */
    public function index()
    {
        // Cache dashboard data for 5 minutes to improve performance
        $dashboardData = Cache::remember('admin_dashboard_data', 300, function () {
            return $this->getDashboardStatistics();
        });

        return view('admin.dashboard', $dashboardData);
    }

    /**
     * Get comprehensive dashboard statistics.
     */
    private function getDashboardStatistics(): array
    {
        $today = Carbon::today();
        $thisMonth = Carbon::now()->startOfMonth();
        $lastMonth = Carbon::now()->subMonth()->startOfMonth();

        return [
            'stats' => $this->getMainStatistics($today, $thisMonth),
            'recentActivity' => $this->getRecentActivity(),
            'chartData' => $this->getChartData(),
            'topProducts' => $this->getTopProducts(),
            'recentOrders' => $this->getRecentOrders(),
        ];
    }

    /**
     * Get main dashboard statistics.
     */
    private function getMainStatistics(Carbon $today, Carbon $thisMonth): array
    {
        // Orders today
        $ordersToday = Order::whereDate('created_at', $today)->count();
        
        // Total customers (using Customer model)
        $totalCustomers = Customer::count();
        
        // Products available (assuming active products)
        $productsAvailable = Product::count();
        
        // Revenue this month (using 'total' column)
        $revenueThisMonth = Order::where('created_at', '>=', $thisMonth)
            ->sum('total');

        // Previous month revenue for comparison
        $lastMonthStart = $thisMonth->copy()->subMonth();
        $lastMonthEnd = $thisMonth->copy()->subSecond();
        $revenueLastMonth = Order::whereBetween('created_at', [$lastMonthStart, $lastMonthEnd])
            ->sum('total');

        // Calculate growth percentages
        $revenueGrowth = $this->calculateGrowthPercentage($revenueThisMonth, $revenueLastMonth);

        // Additional statistics
        $pendingOrders = Order::count(); // For now, count all orders as we don't have status filtering
        $totalOrders = Order::count();
        $avgOrderValue = $totalOrders > 0 
            ? Order::avg('total') 
            : 0;

        return [
            'ordersToday' => $ordersToday,
            'totalCustomers' => $totalCustomers,
            'productsAvailable' => $productsAvailable,
            'revenueThisMonth' => $revenueThisMonth,
            'revenueGrowth' => $revenueGrowth,
            'pendingOrders' => $pendingOrders,
            'totalOrders' => $totalOrders,
            'avgOrderValue' => $avgOrderValue,
        ];
    }

    /**
     * Get recent activity for the dashboard.
     */
    private function getRecentActivity(): array
    {
        $activities = collect();

        // Recent customer registrations
        $recentCustomers = Customer::with('user')
            ->latest()
            ->take(3)
            ->get()
            ->map(function ($customer) {
                return [
                    'type' => 'customer_registered',
                    'title' => "{$customer->user->name} registered to the system",
                    'time' => $customer->created_at->diffForHumans(),
                    'icon' => 'user-plus',
                    'color' => 'green'
                ];
            });

        // Recent orders
        $recentOrders = Order::with('customer.user')
            ->latest()
            ->take(3)
            ->get()
            ->map(function ($order) {
                return [
                    'type' => 'order_placed',
                    'title' => "{$order->customer->user->name} placed an order (Total: $" . number_format($order->total, 2) . ")",
                    'time' => $order->created_at->diffForHumans(),
                    'icon' => 'shopping-bag',
                    'color' => 'blue'
                ];
            });

        // Recent product updates (if you have updated_at tracking)
        $recentProducts = Product::latest('updated_at')
            ->take(2)
            ->get()
            ->map(function ($product) {
                return [
                    'type' => 'product_updated',
                    'title' => "Product '{$product->name}' was updated",
                    'time' => $product->updated_at->diffForHumans(),
                    'icon' => 'cube',
                    'color' => 'yellow'
                ];
            });

        return $activities
            ->concat($recentCustomers)
            ->concat($recentOrders)
            ->concat($recentProducts)
            ->sortByDesc('time')
            ->take(10)
            ->values()
            ->toArray();
    }

    /**
     * Get chart data for dashboard visualizations.
     */
    private function getChartData(): array
    {
        // Orders over the last 7 days
        $orderTrends = collect();
        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::now()->subDays($i);
            $orderCount = Order::whereDate('created_at', $date)->count();
            $orderTrends->push([
                'date' => $date->format('M d'),
                'orders' => $orderCount
            ]);
        }

        // Revenue over the last 12 months
        $revenueTrends = collect();
        for ($i = 11; $i >= 0; $i--) {
            $date = Carbon::now()->subMonths($i)->startOfMonth();
            $revenue = Order::whereYear('created_at', $date->year)
                ->whereMonth('created_at', $date->month)
                ->sum('total');
            
            $revenueTrends->push([
                'month' => $date->format('M Y'),
                'revenue' => (float) $revenue
            ]);
        }

        return [
            'orderTrends' => $orderTrends->toArray(),
            'revenueTrends' => $revenueTrends->toArray(),
        ];
    }

    /**
     * Get top-selling products.
     */
    private function getTopProducts(): array
    {
        // Check if order_items table exists, if not return sample data
        try {
            return DB::table('order_items')
                ->join('products', 'order_items.product_id', '=', 'products.id')
                ->join('orders', 'order_items.order_id', '=', 'orders.id')
                ->select(
                    'products.id',
                    'products.name',
                    'products.price',
                    DB::raw('SUM(order_items.quantity) as total_sold'),
                    DB::raw('SUM(order_items.quantity * order_items.price) as total_revenue')
                )
                ->groupBy('products.id', 'products.name', 'products.price')
                ->orderBy('total_sold', 'desc')
                ->take(5)
                ->get()
                ->toArray();
        } catch (\Exception $e) {
            // Return empty array if tables don't exist or have no data
            return [];
        }
    }

    /**
     * Get recent orders with customer information.
     */
    private function getRecentOrders(): array
    {
        try {
            return Order::with(['customer.user', 'items'])
                ->latest()
                ->take(5)
                ->get()
                ->map(function ($order) {
                    return [
                        'id' => $order->id,
                        'customer_name' => $order->customer->user->name,
                        'total_amount' => $order->total,
                        'status' => 'pending', // Default status since we don't have status field yet
                        'created_at' => $order->created_at,
                        'items_count' => $order->items->count(),
                    ];
                })
                ->toArray();
        } catch (\Exception $e) {
            // Return empty array if no orders exist
            return [];
        }
    }

    /**
     * Calculate growth percentage between two values.
     */
    private function calculateGrowthPercentage($current, $previous): float
    {
        if ($previous == 0) {
            return $current > 0 ? 100 : 0;
        }

        return round((($current - $previous) / $previous) * 100, 2);
    }

    /**
     * Get real-time statistics via AJAX.
     */
    public function getRealTimeStats()
    {
        $stats = $this->getMainStatistics(Carbon::today(), Carbon::now()->startOfMonth());
        
        return response()->json([
            'success' => true,
            'data' => $stats
        ]);
    }

    /**
     * Export dashboard data to CSV.
     */
    public function exportData(Request $request)
    {
        $type = $request->get('type', 'all');
        
        // Implement CSV export logic based on type
        // This is a placeholder for the export functionality
        
        return response()->json([
            'success' => true,
            'message' => 'Export functionality will be implemented based on requirements'
        ]);
    }
}