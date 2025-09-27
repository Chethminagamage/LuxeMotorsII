<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\Cart;
use App\Models\OrderStatus;
use App\Http\Resources\OrderResource;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    /**
     * Display a listing of orders.
     * GET /api/v1/orders
     */
    public function index(Request $request)
    {
        $query = Order::with(['customer', 'items.product', 'status']);

        // Filter by customer (for admin viewing all orders)
        if ($request->has('customer_id')) {
            $query->where('customer_id', $request->get('customer_id'));
        } else {
            // Regular users can only see their own orders
            if (!$request->user()->hasRole('admin')) {
                $query->where('customer_id', $request->user()->id);
            }
        }

        // Filter by status
        if ($request->has('status')) {
            $query->whereHas('status', function ($q) use ($request) {
                $q->where('name', $request->get('status'));
            });
        }

        // Date range filter
        if ($request->has('date_from')) {
            $query->whereDate('created_at', '>=', $request->get('date_from'));
        }
        if ($request->has('date_to')) {
            $query->whereDate('created_at', '<=', $request->get('date_to'));
        }

        $orders = $query->latest()->paginate(15);
        
        return OrderResource::collection($orders);
    }

    /**
     * Store a newly created order (checkout).
     * POST /api/v1/orders
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'shipping_address_id' => 'required|exists:addresses,id',
            'payment_method' => 'required|string|in:credit_card,debit_card,paypal,bank_transfer',
            'notes' => 'nullable|string|max:500'
        ]);

        $user = $request->user();
        $cart = Cart::with(['items.product'])->where('customer_id', $user->id)->first();

        if (!$cart || $cart->items->isEmpty()) {
            return response()->json(['message' => 'Cart is empty'], 422);
        }

        // Check product availability
        foreach ($cart->items as $item) {
            if ($item->product->status !== 'available') {
                return response()->json([
                    'message' => "Product {$item->product->brand} {$item->product->model} is no longer available"
                ], 422);
            }
        }

        DB::beginTransaction();
        
        try {
            // Calculate total
            $totalAmount = $cart->items->sum(function ($item) {
                return $item->quantity * $item->product->price;
            });

            // Get pending status
            $pendingStatus = OrderStatus::where('name', 'pending')->first();

            // Create order
            $order = Order::create([
                'customer_id' => $user->id,
                'order_number' => $this->generateOrderNumber(),
                'total_amount' => $totalAmount,
                'status_id' => $pendingStatus->id,
                'shipping_address_id' => $validated['shipping_address_id'],
                'notes' => $validated['notes'] ?? null,
            ]);

            // Create order items
            foreach ($cart->items as $cartItem) {
                $order->items()->create([
                    'product_id' => $cartItem->product_id,
                    'quantity' => $cartItem->quantity,
                    'unit_price' => $cartItem->product->price,
                    'total_price' => $cartItem->quantity * $cartItem->product->price,
                ]);
            }

            // Create payment record
            $order->payment()->create([
                'amount' => $totalAmount,
                'method' => $validated['payment_method'],
                'status' => 'pending'
            ]);

            // Clear cart
            $cart->items()->delete();

            DB::commit();

            // Load relationships for response
            $order->load(['customer', 'items.product', 'status', 'payment']);
            
            return new OrderResource($order);

        } catch (\Exception $e) {
            DB::rollback();
            return response()->json(['message' => 'Order creation failed'], 500);
        }
    }

    /**
     * Display the specified order.
     * GET /api/v1/orders/{order}
     */
    public function show(Request $request, Order $order)
    {
        // Check if user can view this order
        if (!$request->user()->hasRole('admin') && $order->customer_id !== $request->user()->id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $order->load(['customer', 'items.product.primaryImage', 'status', 'payment', 'shippingAddress']);
        
        return new OrderResource($order);
    }

    /**
     * Update order status (admin only).
     * PUT /api/v1/orders/{order}/status
     */
    public function updateStatus(Request $request, Order $order)
    {
        $validated = $request->validate([
            'status' => 'required|string|exists:order_statuses,name'
        ]);

        $newStatus = OrderStatus::where('name', $validated['status'])->first();
        $order->update(['status_id' => $newStatus->id]);

        $order->load(['customer', 'items.product', 'status']);
        
        return new OrderResource($order);
    }

    /**
     * Cancel an order.
     * DELETE /api/v1/orders/{order}
     */
    public function cancel(Request $request, Order $order)
    {
        // Check if user can cancel this order
        if (!$request->user()->hasRole('admin') && $order->customer_id !== $request->user()->id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        // Check if order can be cancelled
        $currentStatus = $order->status->name;
        if (!in_array($currentStatus, ['pending', 'confirmed'])) {
            return response()->json([
                'message' => 'Order cannot be cancelled in current status'
            ], 422);
        }

        $cancelledStatus = OrderStatus::where('name', 'cancelled')->first();
        $order->update(['status_id' => $cancelledStatus->id]);

        $order->load(['customer', 'items.product', 'status']);
        
        return new OrderResource($order);
    }

    /**
     * Generate unique order number.
     */
    private function generateOrderNumber(): string
    {
        do {
            $orderNumber = 'LM' . date('Y') . str_pad(mt_rand(1, 999999), 6, '0', STR_PAD_LEFT);
        } while (Order::where('order_number', $orderNumber)->exists());

        return $orderNumber;
    }

    /**
     * Get order statistics (admin only).
     * GET /api/v1/orders/stats
     */
    public function stats()
    {
        $stats = [
            'total_orders' => Order::count(),
            'pending_orders' => Order::whereHas('status', fn($q) => $q->where('name', 'pending'))->count(),
            'completed_orders' => Order::whereHas('status', fn($q) => $q->where('name', 'delivered'))->count(),
            'total_revenue' => Order::whereHas('status', fn($q) => $q->where('name', 'delivered'))->sum('total_amount'),
            'orders_this_month' => Order::whereMonth('created_at', now()->month)->count(),
        ];

        return response()->json($stats);
    }
}