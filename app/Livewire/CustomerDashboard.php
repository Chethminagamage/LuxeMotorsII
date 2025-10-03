<?php

namespace App\Livewire;

use App\Models\Order;
use App\Models\Customer;
use App\Models\Cart;
use App\Models\Wishlist;
use Livewire\Component;
use Illuminate\Support\Facades\Auth;

class CustomerDashboard extends Component
{
    public $totalOrders = 0;
    public $pendingOrders = 0;
    public $favoriteItems = 0;
    public $cartItems = 0;
    public $recentOrders = [];
    public $customer = null;

    public function mount()
    {
        $this->loadDashboardData();
    }

    public function loadDashboardData()
    {
        try {
            // Get current user with customer guard
            $user = Auth::guard('customer')->user();
            
            if (!$user) {
                // Fallback to default guard
                $user = Auth::user();
            }
            
            if (!$user) {
                return;
            }

            // Get customer record
            $this->customer = $user->customer;
            
            if (!$this->customer) {
                return;
            }

            // Get order statistics
            $this->totalOrders = Order::where('customer_id', $this->customer->id)->count();
            $this->pendingOrders = Order::where('customer_id', $this->customer->id)
                ->where('status', 'pending')
                ->count();

            // Get cart items count using User relationship
            $this->cartItems = $user->cart ? $user->cart->items()->sum('quantity') : 0;

            // Get wishlist items count using User relationship
            $this->favoriteItems = $user->wishlist ? $user->wishlist->items()->count() : 0;

            // Get recent orders (last 5)
            $this->recentOrders = Order::where('customer_id', $this->customer->id)
                ->with(['items'])
                ->orderBy('created_at', 'desc')
                ->limit(5)
                ->get();

        } catch (\Exception $e) {
            logger()->error('Dashboard data loading error: ' . $e->getMessage());
        }
    }

    public function render()
    {
        return view('livewire.customer-dashboard')
            ->layout('layouts.customer');
    }
}