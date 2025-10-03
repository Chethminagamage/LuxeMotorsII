<?php

namespace App\Livewire;

use App\Models\Order;
use App\Models\OrderStatus;
use Livewire\Component;
use Livewire\WithPagination;

class OrderManagement extends Component
{
    use WithPagination;

    public $search = '';
    public $statusFilter = 'all';
    public $sortField = 'created_at';
    public $sortDirection = 'desc';
    
    public $selectedOrder = null;
    public $showOrderDetails = false;
    public $newStatus = '';
    
    public $orders = [];
    public $meta = [];
    public $loading = false;

    protected $paginationTheme = 'tailwind';

    public function mount()
    {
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
            
            $query = Order::with(['customer.user', 'items', 'shippingAddress']);

            // Apply search filter
            if (!empty($this->search)) {
                $query->where(function ($q) {
                    $q->where('id', 'like', "%{$this->search}%")
                      ->orWhereHas('customer.user', function ($userQuery) {
                          $userQuery->where('name', 'like', "%{$this->search}%")
                                  ->orWhere('email', 'like', "%{$this->search}%");
                      });
                });
            }

            // Apply status filter
            if ($this->statusFilter !== 'all' && !empty($this->statusFilter)) {
                $query->where('status', $this->statusFilter);
            }

            // Apply sorting
            $query->orderBy($this->sortField, $this->sortDirection);

            // Get paginated results
            $paginatedOrders = $query->paginate(15);
            
            $this->orders = $paginatedOrders->items();
            $this->meta = [
                'current_page' => $paginatedOrders->currentPage(),
                'last_page' => $paginatedOrders->lastPage(),
                'per_page' => $paginatedOrders->perPage(),
                'total' => $paginatedOrders->total(),
            ];

        } catch (\Exception $e) {
            session()->flash('error', 'Failed to load orders: ' . $e->getMessage());
            $this->orders = [];
            \Log::error('Order loading error: ' . $e->getMessage());
        } finally {
            $this->loading = false;
        }
    }

    public function sortBy($field)
    {
        if ($this->sortField === $field) {
            $this->sortDirection = $this->sortDirection === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sortField = $field;
            $this->sortDirection = 'asc';
        }
        $this->resetPage();
        $this->loadOrders();
    }

    public function viewOrder($orderId)
    {
        try {
            $this->selectedOrder = Order::with(['customer.user', 'items', 'shippingAddress'])->findOrFail($orderId);
            $this->showOrderDetails = true;
        } catch (\Exception $e) {
            session()->flash('error', 'Order not found');
        }
    }

    public function closeOrderDetails()
    {
        $this->selectedOrder = null;
        $this->showOrderDetails = false;
        $this->newStatus = '';
    }

    public function updateOrderStatus($orderId, $newStatus)
    {
        try {
            $order = Order::findOrFail($orderId);
            $order->update(['status' => $newStatus]);
            
            session()->flash('message', 'Order status updated successfully');
            $this->loadOrders();
            
            // Update selected order if it's being viewed
            if ($this->selectedOrder && $this->selectedOrder->id == $orderId) {
                $this->selectedOrder = $order->fresh(['customer.user', 'items', 'shippingAddress']);
            }
            
        } catch (\Exception $e) {
            session()->flash('error', 'Failed to update order status');
        }
    }

    public function deleteOrder($orderId)
    {
        try {
            $order = Order::findOrFail($orderId);
            
            // Delete associated order items first
            $order->items()->delete();
            
            // Delete the order
            $order->delete();
            
            session()->flash('message', 'Order deleted successfully');
            $this->loadOrders();
            
            // Close modal if deleted order was being viewed
            if ($this->selectedOrder && $this->selectedOrder->id == $orderId) {
                $this->closeOrderDetails();
            }
            
        } catch (\Exception $e) {
            session()->flash('error', 'Failed to delete order');
        }
    }

    public function resetFilters()
    {
        $this->search = '';
        $this->statusFilter = 'all';
        $this->resetPage();
        $this->loadOrders();
    }

    public function getOrderStatusesProperty()
    {
        return collect([
            (object)['id' => 'pending', 'name' => 'Pending', 'color' => 'yellow'],
            (object)['id' => 'processing', 'name' => 'Processing', 'color' => 'blue'],
            (object)['id' => 'shipped', 'name' => 'Shipped', 'color' => 'indigo'],
            (object)['id' => 'delivered', 'name' => 'Delivered', 'color' => 'green'],
            (object)['id' => 'cancelled', 'name' => 'Cancelled', 'color' => 'red'],
        ]);
    }

    public function render()
    {
        // Load orders for display
        $this->loadOrders();
        
        return view('livewire.order-management', [
            'orders' => $this->orders,
            'orderStatuses' => $this->orderStatuses
        ])->layout('components.admin.layout');
    }
}
