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
    public $loading = false;
    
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
        try {
            $this->loading = true;
            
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
        } catch (\Exception $e) {
            session()->flash('error', 'Failed to load orders: ' . $e->getMessage());
            $this->orders = [];
        } finally {
            $this->loading = false;
        }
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
        // Close any open modals first
        $this->resetModals();
        
        $order = Order::with('customer.user')->find($orderId);
        if ($order) {
            $this->selectedOrder = $order->toArray();
            $this->showViewModal = true;
        }
    }

    public function editOrder($orderId)
    {
        // Close any open modals first
        $this->resetModals();
        
        $order = Order::with('customer.user')->find($orderId);
        if ($order) {
            $this->selectedOrder = $order->toArray();
            $this->editStatus = $this->selectedOrder['status'];
            $this->showEditModal = true;
        }
    }

    public function resetModals()
    {
        $this->showViewModal = false;
        $this->showEditModal = false;
        $this->showDeleteModal = false;
        $this->selectedOrder = null;
        $this->editStatus = '';
        $this->orderToDelete = null;
    }

    public function updateOrder()
    {
        if ($this->selectedOrder && $this->editStatus) {
            $order = Order::find($this->selectedOrder['id']);
            if ($order) {
                $oldStatus = $order->status;
                $order->update(['status' => $this->editStatus]);
                
                $this->resetModals();
                
                session()->flash('message', "Order #{$order->id} status updated from {$oldStatus} to {$this->editStatus}");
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
            $order = Order::find($this->orderToDelete);
            if ($order) {
                $orderId = $order->id;
                $order->delete();
                
                $this->resetModals();
                
                session()->flash('message', "Order #{$orderId} has been deleted successfully.");
                $this->loadOrders();
                $this->loadStats();
            }
        }
    }

    public function render()
    {
        return view('livewire.admin-order-management')
            ->layout('components.admin.layout', ['title' => 'Order Management']);
    }
}
