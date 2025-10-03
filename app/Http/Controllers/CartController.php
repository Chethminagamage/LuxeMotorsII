<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Product;
use App\Http\Resources\CartResource;

class CartController extends Controller
{
    /**
     * Get user's cart.
     * GET /api/v1/cart
     */
    public function show(Request $request)
    {
        $user = $request->user();
        
        // Get customer record
        $customer = \App\Models\Customer::where('user_id', $user->id)->first();
        
        if (!$customer) {
            return response()->json([
                'success' => false,
                'message' => 'Customer profile not found. Please contact support.'
            ], 404);
        }
        
        $cart = Cart::with(['items.product.primaryImage'])
            ->firstOrCreate(['customer_id' => $customer->id]);
            
        return new CartResource($cart);
    }

    /**
     * Add item to cart.
     * POST /api/v1/cart/items
     */
    public function addItem(Request $request)
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1|max:10'
        ]);

        $user = $request->user();
        
        // Get or create customer record
        $customer = \App\Models\Customer::firstOrCreate(['user_id' => $user->id]);
        
        if (!$customer) {
            return response()->json([
                'success' => false,
                'message' => 'Customer profile not found. Please contact support.'
            ], 404);
        }
        
        $cart = Cart::firstOrCreate(['customer_id' => $customer->id]);

        // Check if item already exists in cart
        $existingItem = $cart->items()->where('product_id', $validated['product_id'])->first();

        if ($existingItem) {
            // Update quantity
            $existingItem->update([
                'quantity' => $existingItem->quantity + $validated['quantity']
            ]);
            $cartItem = $existingItem;
        } else {
            // Create new cart item
            $cartItem = $cart->items()->create($validated);
        }

        // Reload cart with all items
        $cart->load(['items.product.primaryImage']);
        
        return new CartResource($cart);
    }

    /**
     * Update cart item quantity.
     * PUT /api/v1/cart/items/{cartItem}
     */
    public function updateItem(Request $request, CartItem $cartItem)
    {
        $user = $request->user();
        $customer = \App\Models\Customer::where('user_id', $user->id)->first();
        
        if (!$customer) {
            return response()->json([
                'success' => false,
                'message' => 'Customer profile not found. Please contact support.'
            ], 404);
        }
        
        // Ensure the cart item belongs to the authenticated user
        if ($cartItem->cart->customer_id !== $customer->id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $validated = $request->validate([
            'quantity' => 'required|integer|min:1|max:10'
        ]);

        $cartItem->update($validated);
        
        // Reload cart with all items
        $cart = $cartItem->cart->load(['items.product.primaryImage']);
        
        return new CartResource($cart);
    }

    /**
     * Remove item from cart.
     * DELETE /api/v1/cart/items/{cartItem}
     */
    public function removeItem(Request $request, CartItem $cartItem)
    {
        $user = $request->user();
        $customer = \App\Models\Customer::where('user_id', $user->id)->first();
        
        if (!$customer) {
            return response()->json([
                'success' => false,
                'message' => 'Customer profile not found. Please contact support.'
            ], 404);
        }
        
        // Ensure the cart item belongs to the authenticated user
        if ($cartItem->cart->customer_id !== $customer->id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $cart = $cartItem->cart;
        $cartItem->delete();
        
        // Reload cart with remaining items
        $cart->load(['items.product.primaryImage']);
        
        return new CartResource($cart);
    }

    /**
     * Clear entire cart.
     * DELETE /api/v1/cart
     */
    public function clear(Request $request)
    {
        $user = $request->user();
        $customer = \App\Models\Customer::where('user_id', $user->id)->first();
        
        if (!$customer) {
            return response()->json([
                'success' => false,
                'message' => 'Customer profile not found. Please contact support.'
            ], 404);
        }
        
        $cart = Cart::where('customer_id', $customer->id)->first();
        
        if ($cart) {
            $cart->items()->delete();
            $cart->load(['items.product.primaryImage']);
        }
        
        return new CartResource($cart);
    }

    /**
     * Get cart summary (total items, total price).
     * GET /api/v1/cart/summary
     */
    public function summary(Request $request)
    {
        $user = $request->user();
        $customer = \App\Models\Customer::where('user_id', $user->id)->first();
        
        if (!$customer) {
            return response()->json([
                'total_items' => 0,
                'total_price' => 0,
                'items_count' => 0
            ]);
        }
        
        $cart = Cart::with(['items.product'])
            ->where('customer_id', $customer->id)
            ->first();

        if (!$cart) {
            return response()->json([
                'total_items' => 0,
                'total_price' => 0,
                'items_count' => 0
            ]);
        }

        $totalItems = $cart->items->sum('quantity');
        $totalPrice = $cart->items->sum(function ($item) {
            return $item->quantity * $item->product->price;
        });

        return response()->json([
            'total_items' => $totalItems,
            'total_price' => $totalPrice,
            'items_count' => $cart->items->count()
        ]);
    }

    /**
     * Display the cart page.
     */
    public function index()
    {
        return view('cart.index');
    }

    /**
     * Update quantity of a cart item.
     */
    public function updateQuantity(Request $request, CartItem $item)
    {
        $request->validate([
            'quantity' => 'required|integer|min:1|max:10'
        ]);
        
        $item->update(['quantity' => $request->quantity]);
        
        return response()->json([
            'success' => true,
            'message' => 'Cart updated successfully'
        ]);
    }

    /**
     * Remove an item from the cart (web version).
     */
    public function removeItemWeb(CartItem $item)
    {
        $item->delete();
        
        return redirect()->route('cart.index')->with('success', 'Item removed from cart');
    }

    /**
     * Clear the entire cart (web version).
     */
    public function clearWeb()
    {
        $user = auth()->user();
        $customer = \App\Models\Customer::where('user_id', $user->id)->first();
        
        if (!$customer) {
            return redirect()->route('cart.index')->with('error', 'Customer profile not found. Please contact support.');
        }
        
        $cart = Cart::where('customer_id', $customer->id)->first();
        
        if ($cart) {
            $cart->items()->delete();
        }
        
        return redirect()->route('cart.index')->with('success', 'Cart cleared successfully');
    }
}