<?php

namespace App\Livewire;

use App\Models\Order;
use App\Models\Product;
use App\Models\Customer;
use App\Models\OrderItem;
use Carbon\Carbon;
use Livewire\Component;
use Illuminate\Support\Facades\DB;

class DashboardAnalytics extends Component
{
    public $dateRange = '30'; // Default to last 30 days
    public $analytics = [];

    public function mount()
    {
        $this->loadAnalytics();
    }

    public function updatedDateRange()
    {
        $this->loadAnalytics();
    }

    public function loadAnalytics()
    {
        $startDate = Carbon::now()->subDays((int)$this->dateRange);
        $endDate = Carbon::now();

        // Revenue Analytics
        $this->analytics['revenue'] = [
            'total' => Order::whereBetween('created_at', [$startDate, $endDate])->sum('total_amount'),
            'orders_count' => Order::whereBetween('created_at', [$startDate, $endDate])->count(),
            'avg_order_value' => Order::whereBetween('created_at', [$startDate, $endDate])->avg('total_amount') ?? 0,
        ];

        // Previous period comparison
        $prevStartDate = Carbon::now()->subDays((int)$this->dateRange * 2);
        $prevEndDate = Carbon::now()->subDays((int)$this->dateRange);
        
        $prevRevenue = Order::whereBetween('created_at', [$prevStartDate, $prevEndDate])->sum('total_amount');
        $this->analytics['revenue']['growth'] = $prevRevenue > 0 ? 
            (($this->analytics['revenue']['total'] - $prevRevenue) / $prevRevenue) * 100 : 0;

        // Customer Analytics
        $this->analytics['customers'] = [
            'new_customers' => Customer::whereBetween('created_at', [$startDate, $endDate])->count(),
            'total_customers' => Customer::count(),
            'returning_customers' => Order::whereBetween('created_at', [$startDate, $endDate])
                ->whereHas('customer', function($q) use ($startDate) {
                    $q->where('created_at', '<', $startDate);
                })->distinct('customer_id')->count(),
        ];

        // Product Analytics
        $this->analytics['products'] = [
            'total_products' => Product::count(),
            'low_stock_products' => Product::where('stock_quantity', '<=', 5)->count(),
            'out_of_stock_products' => Product::where('stock_quantity', 0)->count(),
        ];

        // Top Selling Products
        $this->analytics['top_products'] = OrderItem::select('product_id', DB::raw('SUM(quantity) as total_sold'))
            ->whereHas('order', function($q) use ($startDate, $endDate) {
                $q->whereBetween('created_at', [$startDate, $endDate]);
            })
            ->with('product')
            ->groupBy('product_id')
            ->orderBy('total_sold', 'desc')
            ->take(5)
            ->get();

        // Recent Orders
        $this->analytics['recent_orders'] = Order::with(['customer', 'orderStatus'])
            ->latest()
            ->take(5)
            ->get();

        // Daily Sales Chart Data
        $this->analytics['daily_sales'] = Order::select(
                DB::raw('DATE(created_at) as date'),
                DB::raw('SUM(total_amount) as total'),
                DB::raw('COUNT(*) as orders')
            )
            ->whereBetween('created_at', [$startDate, $endDate])
            ->groupBy(DB::raw('DATE(created_at)'))
            ->orderBy('date')
            ->get();

        // Order Status Distribution
        $this->analytics['order_status'] = Order::select('order_status_id', DB::raw('count(*) as count'))
            ->whereBetween('created_at', [$startDate, $endDate])
            ->with('orderStatus')
            ->groupBy('order_status_id')
            ->get();
    }

    public function render()
    {
        return view('livewire.dashboard-analytics')->layout('components.layouts.admin');
    }
}
