<?php

namespace App\Livewire;

use App\Models\Order;
use App\Models\Customer;
use App\Services\OrderService;
use Livewire\Component;
use Livewire\WithPagination;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CustomerOrders extends Component
{
    use WithPagination;

    public $search = '';
    public $statusFilter = 'all';
    public $sortField = 'created_at';
    public $sortDirection = 'desc';
    
    public $selectedOrder = null;
    public $showOrderDetails = false;
    
    public $orders = [];
    public $meta = [];
    public $loading = false;
    public $useApiMode = false;  // Toggle for API vs Direct DB

    private OrderService $orderService;

    protected $paginationTheme = 'tailwind';

    public function boot(OrderService $orderService)
    {
        $this->orderService = $orderService;
    }

    public function mount()
    {
        $this->useApiMode = config('app.use_order_api', false);
        $this->loadOrders();
    }

    public function updatingSearch()
    {
        $this->resetPage();
        $this->loadOrders();
    }

    public function updatingStatusFilter()
    {
        $this->resetPage();
        $this->loadOrders();
    }

    public function loadOrders()
    {
        try {
            $this->loading = true;
            
            // Get the customer record for the authenticated user
            $user = Auth::user();
            $customer = $user ? $user->customer : null;
            
            if (!$customer) {
                $this->orders = collect();
                $this->meta = [];
                return;
            }
            
            // Use OrderService with configurable API/Direct DB access
            $this->orderService->useApi($this->useApiMode);
            
            $paginatedOrders = $this->orderService->getCustomerOrders(
                $customer,
                $this->search,
                $this->statusFilter,
                10
            );
            
            $this->orders = $paginatedOrders->items();
            $this->meta = [
                'current_page' => $paginatedOrders->currentPage(),
                'last_page' => $paginatedOrders->lastPage(),
                'per_page' => $paginatedOrders->perPage(),
                'total' => $paginatedOrders->total(),
                'from' => $paginatedOrders->firstItem(),
                'to' => $paginatedOrders->lastItem(),
                'using_api' => $this->orderService->isUsingApi(),
            ];
            
        } catch (\Exception $e) {
            session()->flash('error', 'Failed to load orders: ' . $e->getMessage());
            $this->orders = collect();
            $this->meta = [];
        } finally {
            $this->loading = false;
        }
    }

    public function viewOrder($orderId)
    {
        try {
            // Use OrderService for consistent data access
            $this->orderService->useApi($this->useApiMode);
            
            $order = $this->orderService->getOrder($orderId);
            
            if (!$order) {
                session()->flash('error', 'Order not found or access denied');
                return;
            }
            
            // Verify customer ownership
            $user = Auth::user();
            $customer = $user ? $user->customer : null;
            
            if (!$customer || $order->customer_id !== $customer->id) {
                session()->flash('error', 'Access denied');
                return;
            }
            
            $this->selectedOrder = $order;
            $this->showOrderDetails = true;
            
        } catch (\Exception $e) {
            session()->flash('error', 'Order not found or access denied');
        }
    }

    public function closeOrderDetails()
    {
        $this->selectedOrder = null;
        $this->showOrderDetails = false;
    }

    public function cancelOrder($orderId)
    {
        try {
            // Use OrderService for consistent data access
            $this->orderService->useApi($this->useApiMode);
            
            $success = $this->orderService->cancelOrder($orderId);
            
            if ($success) {
                session()->flash('success', 'Order has been cancelled successfully.');
                
                // Refresh the orders list
                $this->loadOrders();
                
                // If this was the selected order, close the details
                if ($this->selectedOrder && $this->selectedOrder->id === $orderId) {
                    $this->closeOrderDetails();
                }
            } else {
                session()->flash('error', 'Order cannot be cancelled. It may have already been processed.');
            }
            
        } catch (\Exception $e) {
            session()->flash('error', 'Failed to cancel order: ' . $e->getMessage());
        }
    }

    public function setSortField($field)
    {
        if ($this->sortField === $field) {
            $this->sortDirection = $this->sortDirection === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sortField = $field;
            $this->sortDirection = 'asc';
        }
        
        $this->loadOrders();
    }

    public function toggleApiMode()
    {
        $this->useApiMode = !$this->useApiMode;
        $this->loadOrders();
        
        session()->flash('success', 
            'Switched to ' . ($this->useApiMode ? 'API' : 'Direct Database') . ' mode'
        );
    }

    public function render()
    {
        return view('livewire.customer-orders')
            ->layout('layouts.customer');
    }
}