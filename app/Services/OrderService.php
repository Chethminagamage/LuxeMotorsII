<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Customer;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Auth;

class OrderService
{
    private bool $useApi;

    public function __construct()
    {
        // Toggle between API and direct DB access
        // Set in config or environment variable
        $this->useApi = config('app.use_order_api', false);
    }

    /**
     * Get orders for a customer with filtering and pagination
     */
    public function getCustomerOrders(
        Customer $customer,
        ?string $search = null,
        ?string $statusFilter = null,
        int $perPage = 10
    ): LengthAwarePaginator {
        if ($this->useApi) {
            return $this->getOrdersViaApi($customer, $search, $statusFilter, $perPage);
        }

        return $this->getOrdersDirectly($customer, $search, $statusFilter, $perPage);
    }

    /**
     * Get single order details
     */
    public function getOrder(int $orderId): ?Order
    {
        if ($this->useApi) {
            return $this->getOrderViaApi($orderId);
        }

        return $this->getOrderDirectly($orderId);
    }

    /**
     * Cancel an order
     */
    public function cancelOrder(int $orderId): bool
    {
        if ($this->useApi) {
            return $this->cancelOrderViaApi($orderId);
        }

        return $this->cancelOrderDirectly($orderId);
    }

    /**
     * Direct database access (current implementation)
     */
    private function getOrdersDirectly(
        Customer $customer,
        ?string $search = null,
        ?string $statusFilter = null,
        int $perPage = 10
    ): LengthAwarePaginator {
        $query = Order::with(['customer.user', 'shippingAddress', 'items.product'])
            ->where('customer_id', $customer->id);

        if ($search) {
            $query->where('id', 'like', '%' . $search . '%');
        }

        if ($statusFilter && $statusFilter !== 'all') {
            $query->where('status', $statusFilter);
        }

        return $query->orderBy('created_at', 'desc')->paginate($perPage);
    }

    /**
     * API-based access
     */
    private function getOrdersViaApi(
        Customer $customer,
        ?string $search = null,
        ?string $statusFilter = null,
        int $perPage = 10
    ): LengthAwarePaginator {
        $token = Auth::user()->createToken('order-access')->plainTextToken;
        
        $params = [
            'customer_id' => $customer->id,
            'per_page' => $perPage,
        ];

        if ($search) {
            $params['search'] = $search;
        }

        if ($statusFilter && $statusFilter !== 'all') {
            $params['status'] = $statusFilter;
        }

        $response = Http::withToken($token)
            ->get(url('/api/v1/orders'), $params);

        if ($response->successful()) {
            $data = $response->json();
            
            // Convert API response back to Eloquent-like paginated collection
            return new LengthAwarePaginator(
                collect($data['data'])->map(function ($item) {
                    return (object) $item;
                }),
                $data['total'],
                $data['per_page'],
                $data['current_page'],
                ['path' => request()->url()]
            );
        }

        // Fallback to direct access on API failure
        return $this->getOrdersDirectly($customer, $search, $statusFilter, $perPage);
    }

    /**
     * Get single order directly
     */
    private function getOrderDirectly(int $orderId): ?Order
    {
        return Order::with([
            'customer.user',
            'shippingAddress',
            'items.product'
        ])->find($orderId);
    }

    /**
     * Get single order via API
     */
    private function getOrderViaApi(int $orderId): ?Order
    {
        $token = Auth::user()->createToken('order-access')->plainTextToken;
        
        $response = Http::withToken($token)
            ->get(url("/api/v1/orders/{$orderId}"));

        if ($response->successful()) {
            $data = $response->json();
            // Convert API response to Order model-like object
            return Order::hydrate([$data])->first();
        }

        // Fallback to direct access
        return $this->getOrderDirectly($orderId);
    }

    /**
     * Cancel order directly
     */
    private function cancelOrderDirectly(int $orderId): bool
    {
        $order = Order::find($orderId);
        
        if (!$order || !in_array($order->status, ['pending', 'confirmed'])) {
            return false;
        }

        return $order->update(['status' => 'cancelled']);
    }

    /**
     * Cancel order via API
     */
    private function cancelOrderViaApi(int $orderId): bool
    {
        $token = Auth::user()->createToken('order-access')->plainTextToken;
        
        $response = Http::withToken($token)
            ->delete(url("/api/v1/orders/{$orderId}"));

        if ($response->successful()) {
            return true;
        }

        // Fallback to direct access
        return $this->cancelOrderDirectly($orderId);
    }

    /**
     * Switch to API mode
     */
    public function useApi(bool $use = true): self
    {
        $this->useApi = $use;
        return $this;
    }

    /**
     * Check if using API mode
     */
    public function isUsingApi(): bool
    {
        return $this->useApi;
    }
}