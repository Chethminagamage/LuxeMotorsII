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
}