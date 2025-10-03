<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Wishlist;
use App\Models\WishlistItem;
use App\Models\Product;
use App\Http\Resources\WishlistResource;

class WishlistController extends Controller
{
    /**
     * Get user's wishlist.
     * GET /api/v1/wishlist
     */
    public function show(Request $request)
    {
        $user = $request->user();
        $wishlist = Wishlist::with(['items.product.primaryImage'])
            ->firstOrCreate(['customer_id' => $user->id]);
            
        return new WishlistResource($wishlist);
    }

    /**
     * Add item to wishlist.
     * POST /api/v1/wishlist/items
     */
    public function addItem(Request $request)
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
        ]);

        $user = $request->user();
        $wishlist = Wishlist::firstOrCreate(['customer_id' => $user->id]);

        // Check if item already exists in wishlist
        $existingItem = $wishlist->items()->where('product_id', $validated['product_id'])->first();

        if ($existingItem) {
            return response()->json([
                'message' => 'Product already in wishlist'
            ], 422);
        }

        // Create new wishlist item
        $wishlistItem = $wishlist->items()->create([
            'product_id' => $validated['product_id'],
            'added_at' => now()
        ]);

        // Reload wishlist with all items
        $wishlist->load(['items.product.primaryImage']);
        
        return new WishlistResource($wishlist);
    }

    /**
     * Remove item from wishlist.
     * DELETE /api/v1/wishlist/items/{wishlistItem}
     */
    public function removeItem(Request $request, WishlistItem $wishlistItem)
    {
        // Ensure the wishlist item belongs to the authenticated user
        if ($wishlistItem->wishlist->customer_id !== $request->user()->id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $wishlist = $wishlistItem->wishlist;
        $wishlistItem->delete();
        
        // Reload wishlist with remaining items
        $wishlist->load(['items.product.primaryImage']);
        
        return new WishlistResource($wishlist);
    }

    /**
     * Clear entire wishlist.
     * DELETE /api/v1/wishlist
     */
    public function clear(Request $request)
    {
        $user = $request->user();
        $wishlist = Wishlist::where('customer_id', $user->id)->first();
        
        if ($wishlist) {
            $wishlist->items()->delete();
            $wishlist->load(['items.product.primaryImage']);
        }
        
        return new WishlistResource($wishlist);
    }

    /**
     * Check if product is in wishlist.
     * GET /api/v1/wishlist/check/{product}
     */
    public function checkProduct(Request $request, Product $product)
    {
        $user = $request->user();
        $wishlist = Wishlist::where('customer_id', $user->id)->first();
        
        $inWishlist = false;
        if ($wishlist) {
            $inWishlist = $wishlist->items()->where('product_id', $product->id)->exists();
        }
        
        return response()->json([
            'product_id' => $product->id,
            'in_wishlist' => $inWishlist
        ]);
    }

    /**
     * Move item from wishlist to cart.
     * POST /api/v1/wishlist/items/{wishlistItem}/move-to-cart
     */
    public function moveToCart(Request $request, WishlistItem $wishlistItem)
    {
        // Ensure the wishlist item belongs to the authenticated user
        if ($wishlistItem->wishlist->customer_id !== $request->user()->id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $validated = $request->validate([
            'quantity' => 'sometimes|integer|min:1|max:10'
        ]);

        $user = $request->user();
        $cart = \App\Models\Cart::firstOrCreate(['customer_id' => $user->id]);

        // Add to cart
        $quantity = $validated['quantity'] ?? 1;
        $existingCartItem = $cart->items()->where('product_id', $wishlistItem->product_id)->first();

        if ($existingCartItem) {
            $existingCartItem->update([
                'quantity' => $existingCartItem->quantity + $quantity
            ]);
        } else {
            $cart->items()->create([
                'product_id' => $wishlistItem->product_id,
                'quantity' => $quantity
            ]);
        }

        // Remove from wishlist
        $wishlistItem->delete();

        return response()->json([
            'message' => 'Item moved to cart successfully'
        ]);
    }

    /**
     * Display the wishlist page.
     */
    public function index()
    {
        return view('wishlist.index');
    }

    /**
     * Remove an item from the wishlist (web version).
     */
    public function removeItemWeb(WishlistItem $item)
    {
        try {
            $item->delete();
            
            // Check if request expects JSON (AJAX request)
            if (request()->expectsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Item removed from wishlist'
                ]);
            }
            
            return redirect()->route('wishlist.index')->with('success', 'Item removed from wishlist');
        } catch (\Exception $e) {
            if (request()->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Error removing item from wishlist'
                ], 500);
            }
            
            return redirect()->route('wishlist.index')->with('error', 'Error removing item from wishlist');
        }
    }

    /**
     * Move item to cart (web version).
     */
    public function moveToCartWeb(WishlistItem $item)
    {
        try {
            $user = auth('customer')->user();
            
            // Get customer record for user
            $customer = \App\Models\Customer::where('user_id', $user->id)->first();
            if (!$customer) {
                if (request()->expectsJson()) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Customer profile not found'
                    ], 404);
                }
                return redirect()->route('wishlist.index')->with('error', 'Customer profile not found');
            }
            
            // Get or create cart for customer
            $cart = \App\Models\Cart::firstOrCreate(['customer_id' => $customer->id]);
            
            // Check if item already exists in cart
            $existingCartItem = \App\Models\CartItem::where('cart_id', $cart->id)
                ->where('product_id', $item->product_id)
                ->first();
                
            if ($existingCartItem) {
                // Update quantity if item already exists in cart
                $existingCartItem->increment('quantity');
            } else {
                // Create new cart item
                \App\Models\CartItem::create([
                    'cart_id' => $cart->id,
                    'product_id' => $item->product_id,
                    'quantity' => 1,
                    'price' => 0 // Price will be fetched from MongoDB when needed
                ]);
            }
            
            // Remove from wishlist
            $item->delete();
            
            // Check if request expects JSON (AJAX request)
            if (request()->expectsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Item moved to cart successfully'
                ]);
            }
            
            return redirect()->route('cart.index')->with('success', 'Item moved to cart successfully');
        } catch (\Exception $e) {
            if (request()->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Error moving item to cart'
                ], 500);
            }
            
            return redirect()->route('wishlist.index')->with('error', 'Error moving item to cart');
        }
    }
}