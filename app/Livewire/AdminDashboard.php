<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Product;
use App\Models\MongoDB\Product as MongoProduct;
use App\Models\Order;
use App\Models\Customer;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class AdminDashboard extends Component
{
    public function mount()
    {
        // Ensure only admin users can access this component
        if (!Auth::guard('admin')->check() || Auth::guard('admin')->user()->user_type !== 'admin') {
            abort(403, 'Unauthorized');
        }
    }

    public function render()
    {
        // Load products from MongoDB, others from MySQL
        $totalProducts = MongoProduct::count();
        $totalOrders = Order::count();
        $totalCustomers = Customer::count();
        $recentOrders = Order::with('customer')->latest()->take(5)->get();

        return view('livewire.admin-dashboard', [
            'totalProducts' => $totalProducts,
            'totalOrders' => $totalOrders,
            'totalCustomers' => $totalCustomers,
            'recentOrders' => $recentOrders
        ])->layout('components.layouts.app');
    }
}
