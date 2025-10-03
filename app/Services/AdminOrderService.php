<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Customer;
use App\Models\OrderStatus;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Collection;

class AdminOrderService
{
    private bool $useApi;

    public function __construct()
    {
        // Toggle between API and direct DB access
        $this->useApi = config('app.use_order_api', false);
    }

    /**
     * Get all orders with advanced filtering for admin panel
     */
    public function getAllOrders(
        ?string $search = null,
        ?string $statusFilter = null,
        ?string $customerFilter = null,
        ?string $dateFrom = null,
        ?string $dateTo = null,
        string $sortField = 'created_at',
        string $sortDirection = 'desc',
        int $perPage = 15
    ): LengthAwarePaginator {
        if ($this->useApi) {
            return $this->getAllOrdersViaApi($search, $statusFilter, $customerFilter, $dateFrom, $dateTo, $sortField, $sortDirection, $perPage);
        }

        return $this->getAllOrdersDirectly($search, $statusFilter, $customerFilter, $dateFrom, $dateTo, $sortField, $sortDirection, $perPage);
    }

    /**
     * Create a new order (admin can create orders for customers)
     */
    public function createOrder(array $orderData): ?Order
    {
        if ($this->useApi) {
            return $this->createOrderViaApi($orderData);
        }

        return $this->createOrderDirectly($orderData);
    }

    /**
     * Update an existing order
     */
    public function updateOrder(int $orderId, array $orderData): ?Order
    {
        if ($this->useApi) {
            return $this->updateOrderViaApi($orderId, $orderData);
        }

        return $this->updateOrderDirectly($orderId, $orderData);
    }

    /**
     * Delete an order
     */
    public function deleteOrder(int $orderId): bool
    {
        if ($this->useApi) {
            return $this->deleteOrderViaApi($orderId);
        }

        return $this->deleteOrderDirectly($orderId);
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
     * Update order status
     */
    public function updateOrderStatus(int $orderId, string $status): ?Order
    {
        if ($this->useApi) {
            return $this->updateOrderStatusViaApi($orderId, $status);
        }

        return $this->updateOrderStatusDirectly($orderId, $status);
    }

    /**
     * Get order statistics for admin dashboard
     */
    public function getOrderStats(): array
    {
        if ($this->useApi) {
            return $this->getOrderStatsViaApi();
        }

        return $this->getOrderStatsDirectly();
    }

    /**
     * Direct database access methods
     */
    private function getAllOrdersDirectly(
        ?string $search,
        ?string $statusFilter,
        ?string $customerFilter,
        ?string $dateFrom,
        ?string $dateTo,
        string $sortField,
        string $sortDirection,
        int $perPage
    ): LengthAwarePaginator {
        $query = Order::with(['customer.user', 'shippingAddress', 'items.product', 'status']);

        // Search across multiple fields
        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('id', 'like', "%{$search}%")
                  ->orWhereHas('customer.user', function ($customerQuery) use ($search) {
                      $customerQuery->where('name', 'like', "%{$search}%")
                                   ->orWhere('email', 'like', "%{$search}%");
                  });
            });
        }

        // Filter by status
        if ($statusFilter && $statusFilter !== 'all') {
            $query->where('status', $statusFilter);
        }

        // Filter by customer
        if ($customerFilter) {
            $query->where('customer_id', $customerFilter);
        }

        // Date range filtering
        if ($dateFrom) {
            $query->whereDate('created_at', '>=', $dateFrom);
        }

        if ($dateTo) {
            $query->whereDate('created_at', '<=', $dateTo);
        }

        return $query->orderBy($sortField, $sortDirection)->paginate($perPage);
    }

    private function createOrderDirectly(array $orderData): ?Order
    {
        try {
            $order = Order::create([
                'customer_id' => $orderData['customer_id'],
                'order_number' => $this->generateOrderNumber(),
                'status' => $orderData['status'] ?? 'pending',
                'total_amount' => $orderData['total_amount'],
                'shipping_address_id' => $orderData['shipping_address_id'] ?? null,
                'notes' => $orderData['notes'] ?? null,
            ]);

            // Add order items if provided
            if (isset($orderData['items'])) {
                foreach ($orderData['items'] as $item) {
                    $order->items()->create([
                        'product_id' => $item['product_id'],
                        'quantity' => $item['quantity'],
                        'unit_price' => $item['unit_price'],
                        'total_price' => $item['quantity'] * $item['unit_price'],
                    ]);
                }
            }

            return $order->load(['customer.user', 'items.product', 'shippingAddress']);
        } catch (\Exception $e) {
            \Log::error('Order creation failed: ' . $e->getMessage());
            return null;
        }
    }

    private function updateOrderDirectly(int $orderId, array $orderData): ?Order
    {
        try {
            $order = Order::findOrFail($orderId);
            
            $order->update([
                'customer_id' => $orderData['customer_id'] ?? $order->customer_id,
                'status' => $orderData['status'] ?? $order->status,
                'total_amount' => $orderData['total_amount'] ?? $order->total_amount,
                'shipping_address_id' => $orderData['shipping_address_id'] ?? $order->shipping_address_id,
                'notes' => $orderData['notes'] ?? $order->notes,
            ]);

            return $order->load(['customer.user', 'items.product', 'shippingAddress']);
        } catch (\Exception $e) {
            \Log::error('Order update failed: ' . $e->getMessage());
            return null;
        }
    }

    private function deleteOrderDirectly(int $orderId): bool
    {
        try {
            $order = Order::findOrFail($orderId);
            
            // Delete related items first
            $order->items()->delete();
            
            // Delete the order
            return $order->delete();
        } catch (\Exception $e) {
            \Log::error('Order deletion failed: ' . $e->getMessage());
            return false;
        }
    }

    private function getOrderDirectly(int $orderId): ?Order
    {
        return Order::with([
            'customer.user',
            'shippingAddress',
            'items.product',
            'status'
        ])->find($orderId);
    }

    private function updateOrderStatusDirectly(int $orderId, string $status): ?Order
    {
        try {
            $order = Order::findOrFail($orderId);
            $order->update(['status' => $status]);
            
            return $order->load(['customer.user', 'items.product', 'shippingAddress']);
        } catch (\Exception $e) {
            \Log::error('Order status update failed: ' . $e->getMessage());
            return null;
        }
    }

    private function getOrderStatsDirectly(): array
    {
        return [
            'total_orders' => Order::count(),
            'pending_orders' => Order::where('status', 'pending')->count(),
            'processing_orders' => Order::where('status', 'processing')->count(),
            'shipped_orders' => Order::where('status', 'shipped')->count(),
            'delivered_orders' => Order::where('status', 'delivered')->count(),
            'cancelled_orders' => Order::where('status', 'cancelled')->count(),
            'total_revenue' => Order::whereIn('status', ['delivered', 'shipped'])->sum('total'),
            'orders_today' => Order::whereDate('created_at', today())->count(),
            'orders_this_week' => Order::whereBetween('created_at', [now()->startOfWeek(), now()->endOfWeek()])->count(),
            'orders_this_month' => Order::whereMonth('created_at', now()->month)->count(),
            'avg_order_value' => Order::avg('total'),
        ];
    }

    /**
     * API-based methods
     */
    private function getAllOrdersViaApi(
        ?string $search,
        ?string $statusFilter,
        ?string $customerFilter,
        ?string $dateFrom,
        ?string $dateTo,
        string $sortField,
        string $sortDirection,
        int $perPage
    ): LengthAwarePaginator {
        $token = Auth::user()->createToken('admin-order-access')->plainTextToken;
        
        $params = [
            'per_page' => $perPage,
            'sort_field' => $sortField,
            'sort_direction' => $sortDirection,
        ];

        if ($search) $params['search'] = $search;
        if ($statusFilter && $statusFilter !== 'all') $params['status'] = $statusFilter;
        if ($customerFilter) $params['customer_id'] = $customerFilter;
        if ($dateFrom) $params['date_from'] = $dateFrom;
        if ($dateTo) $params['date_to'] = $dateTo;

        $response = Http::withToken($token)->get(url('/api/v1/admin/orders'), $params);

        if ($response->successful()) {
            $data = $response->json();
            
            return new LengthAwarePaginator(
                collect($data['data'])->map(fn($item) => (object) $item),
                $data['total'],
                $data['per_page'],
                $data['current_page'],
                ['path' => request()->url()]
            );
        }

        // Fallback to direct access
        return $this->getAllOrdersDirectly($search, $statusFilter, $customerFilter, $dateFrom, $dateTo, $sortField, $sortDirection, $perPage);
    }

    private function createOrderViaApi(array $orderData): ?Order
    {
        $token = Auth::user()->createToken('admin-order-access')->plainTextToken;
        
        $response = Http::withToken($token)->post(url('/api/v1/admin/orders'), $orderData);

        if ($response->successful()) {
            $data = $response->json();
            return Order::hydrate([$data])->first();
        }

        // Fallback to direct access
        return $this->createOrderDirectly($orderData);
    }

    private function updateOrderViaApi(int $orderId, array $orderData): ?Order
    {
        $token = Auth::user()->createToken('admin-order-access')->plainTextToken;
        
        $response = Http::withToken($token)->put(url("/api/v1/admin/orders/{$orderId}"), $orderData);

        if ($response->successful()) {
            $data = $response->json();
            return Order::hydrate([$data])->first();
        }

        // Fallback to direct access
        return $this->updateOrderDirectly($orderId, $orderData);
    }

    private function deleteOrderViaApi(int $orderId): bool
    {
        $token = Auth::user()->createToken('admin-order-access')->plainTextToken;
        
        $response = Http::withToken($token)->delete(url("/api/v1/admin/orders/{$orderId}"));

        if ($response->successful()) {
            return true;
        }

        // Fallback to direct access
        return $this->deleteOrderDirectly($orderId);
    }

    private function getOrderViaApi(int $orderId): ?Order
    {
        $token = Auth::user()->createToken('admin-order-access')->plainTextToken;
        
        $response = Http::withToken($token)->get(url("/api/v1/admin/orders/{$orderId}"));

        if ($response->successful()) {
            $data = $response->json();
            return Order::hydrate([$data])->first();
        }

        // Fallback to direct access
        return $this->getOrderDirectly($orderId);
    }

    private function updateOrderStatusViaApi(int $orderId, string $status): ?Order
    {
        $token = Auth::user()->createToken('admin-order-access')->plainTextToken;
        
        $response = Http::withToken($token)->put(url("/api/v1/admin/orders/{$orderId}/status"), [
            'status' => $status
        ]);

        if ($response->successful()) {
            $data = $response->json();
            return Order::hydrate([$data])->first();
        }

        // Fallback to direct access
        return $this->updateOrderStatusDirectly($orderId, $status);
    }

    private function getOrderStatsViaApi(): array
    {
        $token = Auth::user()->createToken('admin-order-access')->plainTextToken;
        
        $response = Http::withToken($token)->get(url('/api/v1/admin/orders/stats'));

        if ($response->successful()) {
            return $response->json();
        }

        // Fallback to direct access
        return $this->getOrderStatsDirectly();
    }

    /**
     * Utility methods
     */
    private function generateOrderNumber(): string
    {
        do {
            $orderNumber = 'LM' . date('Y') . str_pad(mt_rand(1, 999999), 6, '0', STR_PAD_LEFT);
        } while (Order::where('order_number', $orderNumber)->exists());

        return $orderNumber;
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