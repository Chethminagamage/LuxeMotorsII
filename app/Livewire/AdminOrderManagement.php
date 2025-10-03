<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Order;
use App\Models\User;

class AdminOrderManagement extends Component
{
    public $orders = [];
    public $stats = [];
    public $search = '';
    public $statusFilter = '';
    
    // Modal properties
    public $showViewModal = false;
    public $showEditModal = false;
    public $showDeleteModal = false;
    public $selectedOrder = null;
    public $editStatus = '';
    public $orderToDelete = null;

    public function mount()
    {
        $this->loadOrders();
        $this->loadStats();
    }

    public function updatedSearch()
    {
        $this->loadOrders();
    }

    public function updatedStatusFilter()
    {
        $this->loadOrders();
    }

    public function loadOrders()
    {
        $query = Order::with(['customer.user']);

        // Apply search filter
        if (!empty($this->search)) {
            $query->where(function ($q) {
                $q->where('id', 'like', '%' . $this->search . '%')
                  ->orWhereHas('customer.user', function ($userQuery) {
                      $userQuery->where('name', 'like', '%' . $this->search . '%')
                               ->orWhere('email', 'like', '%' . $this->search . '%');
                  });
            });
        }

        // Apply status filter
        if (!empty($this->statusFilter)) {
            $query->where('status', $this->statusFilter);
        }

        $this->orders = $query->orderBy('created_at', 'desc')->get()->toArray();
    }

    public function loadStats()
    {
        $this->stats = [
            'total_orders' => Order::count(),
            'pending_orders' => Order::where('status', 'pending')->count(),
            'completed_orders' => Order::whereIn('status', ['completed', 'delivered'])->count(),
            'total_revenue' => Order::whereIn('status', ['completed', 'delivered'])->sum('total')
        ];
    }

    public function viewOrder($orderId)
    {
        $this->selectedOrder = Order::with('customer.user')->find($orderId);
        if ($this->selectedOrder) {
            $this->selectedOrder = $this->selectedOrder->toArray();
            $this->showViewModal = true;
        }
    }

    public function editOrder($orderId)
    {
        $this->selectedOrder = Order::with('customer.user')->find($orderId);
        if ($this->selectedOrder) {
            $this->selectedOrder = $this->selectedOrder->toArray();
            $this->editStatus = $this->selectedOrder['status'];
            $this->showEditModal = true;
        }
    }

    public function updateOrder()
    {
        if ($this->selectedOrder) {
            $order = Order::find($this->selectedOrder['id']);
            if ($order) {
                $order->update(['status' => $this->editStatus]);
                $this->showEditModal = false;
                $this->selectedOrder = null;
                $this->editStatus = '';
                
                session()->flash('message', 'Order status updated successfully!');
                $this->loadOrders();
                $this->loadStats();
            }
        }
    }

    public function confirmDelete($orderId)
    {
        $this->orderToDelete = $orderId;
        $this->showDeleteModal = true;
    }

    public function deleteOrder()
    {
        if ($this->orderToDelete) {
            Order::find($this->orderToDelete)?->delete();
            $this->showDeleteModal = false;
            $this->orderToDelete = null;
            
            session()->flash('message', 'Order deleted successfully!');
            $this->loadOrders();
            $this->loadStats();
        }
    }

    public function render()
    {
        return view('livewire.admin-order-management')
            ->layout('components.admin.layout', ['title' => 'Order Management']);
    }
}
