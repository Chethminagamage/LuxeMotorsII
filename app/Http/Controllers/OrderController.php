<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\Cart;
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
                $user = $request->user();
                $customer = \App\Models\Customer::where('user_id', $user->id)->first();
                
                if ($customer) {
                    $query->where('customer_id', $customer->id);
                } else {
                    // If no customer record, return empty result
                    $query->where('customer_id', -1);
                }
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
        
        // Get customer record
        $customer = \App\Models\Customer::where('user_id', $user->id)->first();
        
        if (!$customer) {
            return response()->json([
                'success' => false,
                'message' => 'Customer profile not found. Please contact support.'
            ], 404);
        }
        
        $cart = Cart::with(['items.product'])->where('customer_id', $customer->id)->first();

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

            // Create order
            $order = Order::create([
                'customer_id' => $customer->id,
                'order_date' => now(),
                'total' => $totalAmount,
                'subtotal' => $totalAmount, // For now, same as total (no tax/shipping)
                'tax_amount' => 0,
                'shipping_amount' => 0,
                'status' => 'pending',
                'shipping_address_id' => $validated['shipping_address_id'],
                'special_instructions' => $validated['notes'] ?? null,
            ]);

            // Create order items
            foreach ($cart->items as $cartItem) {
                $order->items()->create([
                    'product_id' => $cartItem->product_id,
                    'qty' => $cartItem->quantity,
                    'unit_price' => $cartItem->product->price,
                    'subtotal' => $cartItem->quantity * $cartItem->product->price,
                ]);
            }

            // Create payment record
            $order->payment()->create([
                'amount' => $totalAmount,
                'method' => $validated['payment_method']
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
        if (!$request->user()->hasRole('admin')) {
            $user = $request->user();
            $customer = \App\Models\Customer::where('user_id', $user->id)->first();
            
            if (!$customer || $order->customer_id !== $customer->id) {
                return response()->json(['message' => 'Unauthorized'], 403);
            }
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
            'status' => 'required|string|in:pending,confirmed,processing,shipped,delivered,cancelled'
        ]);

        $order->update(['status' => $validated['status']]);

        $order->load(['customer', 'items.product']);
        
        return new OrderResource($order);
    }

    /**
     * Cancel an order.
     * DELETE /api/v1/orders/{order}
     */
    public function cancel(Request $request, Order $order)
    {
        // Check if user can cancel this order
        if (!$request->user()->hasRole('admin')) {
            $user = $request->user();
            $customer = \App\Models\Customer::where('user_id', $user->id)->first();
            
            if (!$customer || $order->customer_id !== $customer->id) {
                return response()->json(['message' => 'Unauthorized'], 403);
            }
        }

        // Check if order can be cancelled
        $currentStatus = $order->status;
        if (!in_array($currentStatus, ['pending', 'confirmed'])) {
            return response()->json([
                'message' => 'Order cannot be cancelled in current status'
            ], 422);
        }

        $order->update(['status' => 'cancelled']);

        $order->load(['customer', 'items.product']);
        
        return new OrderResource($order);
    }

    /**
     * Get order statistics (admin only).
     * GET /api/v1/orders/stats
     */
    public function stats()
    {
        $stats = [
            'total_orders' => Order::count(),
            'pending_orders' => Order::where('status', 'pending')->count(),
            'completed_orders' => Order::where('status', 'delivered')->count(),
            'total_revenue' => Order::where('status', 'delivered')->sum('total'),
            'orders_this_month' => Order::whereMonth('created_at', now()->month)->count(),
        ];

        return response()->json($stats);
    }
}