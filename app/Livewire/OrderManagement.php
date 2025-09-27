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

    protected $paginationTheme = 'tailwind';

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingStatusFilter()
    {
        $this->resetPage();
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
    }

    public function viewOrder($orderId)
    {
        $this->selectedOrder = Order::with(['customer.user', 'items'])
            ->findOrFail($orderId);
        $this->newStatus = 'pending'; // Default status
        $this->showOrderDetails = true;
    }

    public function closeOrderDetails()
    {
        $this->selectedOrder = null;
        $this->showOrderDetails = false;
        $this->newStatus = '';
    }

    public function updateOrderStatus()
    {
        if (!$this->selectedOrder || !$this->newStatus) {
            return;
        }

        // For now, we'll store status in a simple way since we don't have order_status_id field
        // This would need to be updated when you add a proper status system
        
        session()->flash('message', 'Order status update functionality will be implemented when status system is added!');
    }

    public function getOrdersProperty()
    {
        $query = Order::with(['customer.user'])
            ->when($this->search, function ($q) {
                $q->where('id', 'like', '%' . $this->search . '%')
                  ->orWhereHas('customer.user', function ($userQuery) {
                      $userQuery->where('name', 'like', '%' . $this->search . '%')
                                ->orWhere('email', 'like', '%' . $this->search . '%');
                  });
            })
            ->orderBy($this->sortField, $this->sortDirection);

        return $query->paginate(15);
    }

    public function getOrderStatusesProperty()
    {
        // Return simple status array since OrderStatus model might not have data
        return collect([
            (object)['id' => 'pending', 'name' => 'Pending'],
            (object)['id' => 'processing', 'name' => 'Processing'],
            (object)['id' => 'shipped', 'name' => 'Shipped'],
            (object)['id' => 'delivered', 'name' => 'Delivered'],
            (object)['id' => 'cancelled', 'name' => 'Cancelled'],
        ]);
    }

    public function render()
    {
        return view('livewire.order-management', [
            'orders' => $this->orders,
            'orderStatuses' => $this->orderStatuses
        ])->layout('components.admin.layout');
    }
}
