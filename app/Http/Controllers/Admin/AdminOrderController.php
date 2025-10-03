<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\CreateOrderRequest;
use App\Http\Requests\Admin\UpdateOrderRequest;
use App\Http\Resources\Admin\OrderResource;
use App\Models\Order;
use App\Models\Customer;
use App\Models\Product;
use App\Services\AdminOrderService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class AdminOrderController extends Controller
{
    private AdminOrderService $orderService;

    public function __construct(AdminOrderService $orderService)
    {
        $this->orderService = $orderService;
    }

    /**
     * Display a listing of all orders (Admin view)
     * GET /api/v1/admin/orders
     */
    public function index(Request $request): JsonResponse
    {
        $orders = $this->orderService->getAllOrders(
            search: $request->get('search'),
            statusFilter: $request->get('status'),
            customerFilter: $request->get('customer_id'),
            dateFrom: $request->get('date_from'),
            dateTo: $request->get('date_to'),
            sortField: $request->get('sort_field', 'created_at'),
            sortDirection: $request->get('sort_direction', 'desc'),
            perPage: $request->get('per_page', 15)
        );

        return response()->json([
            'data' => OrderResource::collection($orders->items()),
            'meta' => [
                'current_page' => $orders->currentPage(),
                'last_page' => $orders->lastPage(),
                'per_page' => $orders->perPage(),
                'total' => $orders->total(),
                'from' => $orders->firstItem(),
                'to' => $orders->lastItem(),
            ]
        ]);
    }

    /**
     * Store a newly created order (Admin creates order for customer)
     * POST /api/v1/admin/orders
     */
    public function store(CreateOrderRequest $request): JsonResponse
    {
        $order = $this->orderService->createOrder($request->validated());

        if (!$order) {
            return response()->json([
                'message' => 'Order creation failed'
            ], 422);
        }

        return response()->json([
            'message' => 'Order created successfully',
            'data' => new OrderResource($order)
        ], 201);
    }

    /**
     * Display the specified order
     * GET /api/v1/admin/orders/{order}
     */
    public function show(Order $order): JsonResponse
    {
        $orderDetails = $this->orderService->getOrder($order->id);

        if (!$orderDetails) {
            return response()->json([
                'message' => 'Order not found'
            ], 404);
        }

        return response()->json([
            'data' => new OrderResource($orderDetails)
        ]);
    }

    /**
     * Update the specified order
     * PUT /api/v1/admin/orders/{order}
     */
    public function update(UpdateOrderRequest $request, Order $order): JsonResponse
    {
        $updatedOrder = $this->orderService->updateOrder($order->id, $request->validated());

        if (!$updatedOrder) {
            return response()->json([
                'message' => 'Order update failed'
            ], 422);
        }

        return response()->json([
            'message' => 'Order updated successfully',
            'data' => new OrderResource($updatedOrder)
        ]);
    }

    /**
     * Remove the specified order from storage
     * DELETE /api/v1/admin/orders/{order}
     */
    public function destroy(Order $order): JsonResponse
    {
        $deleted = $this->orderService->deleteOrder($order->id);

        if (!$deleted) {
            return response()->json([
                'message' => 'Order deletion failed'
            ], 422);
        }

        return response()->json([
            'message' => 'Order deleted successfully'
        ]);
    }

    /**
     * Update order status
     * PUT /api/v1/admin/orders/{order}/status
     */
    public function updateStatus(Request $request, Order $order): JsonResponse
    {
        $request->validate([
            'status' => 'required|string|in:pending,confirmed,processing,shipped,delivered,cancelled'
        ]);

        $updatedOrder = $this->orderService->updateOrderStatus($order->id, $request->status);

        if (!$updatedOrder) {
            return response()->json([
                'message' => 'Status update failed'
            ], 422);
        }

        return response()->json([
            'message' => 'Order status updated successfully',
            'data' => new OrderResource($updatedOrder)
        ]);
    }

    /**
     * Get order statistics for admin dashboard
     * GET /api/v1/admin/orders/stats
     */
    public function stats(): JsonResponse
    {
        $stats = $this->orderService->getOrderStats();

        return response()->json($stats);
    }

    /**
     * Bulk operations on orders
     * POST /api/v1/admin/orders/bulk
     */
    public function bulk(Request $request): JsonResponse
    {
        $request->validate([
            'action' => 'required|string|in:delete,update_status',
            'order_ids' => 'required|array|min:1',
            'order_ids.*' => 'required|integer|exists:orders,id',
            'status' => 'required_if:action,update_status|string|in:pending,confirmed,processing,shipped,delivered,cancelled'
        ]);

        $results = [];
        $errors = [];

        foreach ($request->order_ids as $orderId) {
            try {
                if ($request->action === 'delete') {
                    $success = $this->orderService->deleteOrder($orderId);
                    $results[] = ['id' => $orderId, 'action' => 'deleted', 'success' => $success];
                } else if ($request->action === 'update_status') {
                    $order = $this->orderService->updateOrderStatus($orderId, $request->status);
                    $results[] = ['id' => $orderId, 'action' => 'status_updated', 'success' => !!$order];
                }
            } catch (\Exception $e) {
                $errors[] = ['id' => $orderId, 'error' => $e->getMessage()];
            }
        }

        return response()->json([
            'message' => 'Bulk operation completed',
            'results' => $results,
            'errors' => $errors
        ]);
    }

    /**
     * Export orders data
     * GET /api/v1/admin/orders/export
     */
    public function export(Request $request): JsonResponse
    {
        $request->validate([
            'format' => 'required|string|in:csv,excel,pdf',
            'date_from' => 'nullable|date',
            'date_to' => 'nullable|date',
            'status' => 'nullable|string'
        ]);

        // This would typically generate and return a downloadable file
        // For now, we'll return the data in JSON format
        
        $orders = $this->orderService->getAllOrders(
            statusFilter: $request->get('status'),
            dateFrom: $request->get('date_from'),
            dateTo: $request->get('date_to'),
            perPage: 1000 // Large number for export
        );

        return response()->json([
            'message' => 'Export data prepared',
            'format' => $request->format,
            'data' => OrderResource::collection($orders->items()),
            'count' => $orders->total()
        ]);
    }

    /**
     * Get customers for order creation dropdown
     * GET /api/v1/admin/orders/customers
     */
    public function getCustomers(): JsonResponse
    {
        $customers = Customer::with('user')->get()->map(function ($customer) {
            return [
                'id' => $customer->id,
                'name' => $customer->user->name ?? 'N/A',
                'email' => $customer->user->email ?? 'N/A',
            ];
        });

        return response()->json([
            'data' => $customers
        ]);
    }

    /**
     * Get products for order items
     * GET /api/v1/admin/orders/products
     */
    public function getProducts(): JsonResponse
    {
        $products = Product::where('status', 'available')
            ->select('id', 'brand', 'model', 'price', 'year')
            ->get()
            ->map(function ($product) {
                return [
                    'id' => $product->id,
                    'name' => "{$product->brand} {$product->model} ({$product->year})",
                    'price' => $product->price,
                ];
            });

        return response()->json([
            'data' => $products
        ]);
    }
}