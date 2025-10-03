<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Customer;
use App\Models\Wishlist;
use App\Models\WishlistItem;
use App\Models\MongoDB\Product as MongoProduct;

class ProductActions extends Component
{
    public $productId;
    public $product;
    public $isInCart = false;
    public $isInWishlist = false;
    public $cartCount = 0;
    public $wishlistCount = 0;

    public function mount($productId)
    {
        $this->productId = $productId;
        $this->loadProduct();
        $this->checkCartStatus();
        $this->checkWishlistStatus();
        $this->updateCounts();
    }

    private function getCustomerId()
    {
        if (!auth()->check()) {
            return null;
        }
        
        $customer = Customer::where('user_id', auth()->id())->first();
        return $customer ? $customer->id : null;
    }

    public function loadProduct()
    {
        try {
            $objectId = new \MongoDB\BSON\ObjectId($this->productId);
            $this->product = MongoProduct::where('_id', $objectId)
                ->where('publish_on_site', true)
                ->first();
        } catch (\Exception $e) {
            $this->product = null;
        }
    }

    public function checkCartStatus()
    {
        $customerId = $this->getCustomerId();
        if (!$customerId) {
            $this->isInCart = false;
            return;
        }

        $cart = Cart::where('customer_id', $customerId)->first();
        if ($cart) {
            $this->isInCart = CartItem::where('cart_id', $cart->id)
                ->where('product_id', $this->productId)
                ->exists();
        }
    }

    public function checkWishlistStatus()
    {
        $customerId = $this->getCustomerId();
        if (!$customerId) {
            $this->isInWishlist = false;
            return;
        }

        $wishlist = Wishlist::where('customer_id', $customerId)->first();
        if ($wishlist) {
            $this->isInWishlist = WishlistItem::where('wishlist_id', $wishlist->id)
                ->where('product_id', $this->productId)
                ->exists();
        }
    }

    public function updateCounts()
    {
        $customerId = $this->getCustomerId();
        if (!$customerId) {
            $this->cartCount = 0;
            $this->wishlistCount = 0;
            return;
        }

        // Get cart count
        $cart = Cart::where('customer_id', $customerId)->first();
        $this->cartCount = $cart ? $cart->items()->sum('quantity') : 0;

        // Get wishlist count
        $wishlist = Wishlist::where('customer_id', $customerId)->first();
        $this->wishlistCount = $wishlist ? $wishlist->items()->count() : 0;
    }

    public function addToCart()
    {
        if (!auth()->check()) {
            $this->dispatch('showLoginModal');
            return;
        }

        if (!$this->product) {
            session()->flash('error', 'Product not found');
            return;
        }

        try {
            $customer = auth()->user();
            $cart = Cart::firstOrCreate(['customer_id' => $customer->id]);

            $existingItem = CartItem::where('cart_id', $cart->id)
                ->where('product_id', $this->productId)
                ->first();

            if ($existingItem) {
                $existingItem->increment('quantity');
                session()->flash('success', 'Product quantity updated in cart');
            } else {
                CartItem::create([
                    'cart_id' => $cart->id,
                    'product_id' => $this->productId,
                    'quantity' => 1,
                    'price' => $this->product->price ?? 0
                ]);
                session()->flash('success', 'Product added to cart successfully');
            }

            $this->isInCart = true;
            $this->updateCounts();

            // Dispatch event to update navigation counts
            $this->dispatch('cartUpdated', $this->cartCount);

        } catch (\Exception $e) {
            session()->flash('error', 'Failed to add product to cart');
        }
    }

    public function addToWishlist()
    {
        if (!auth()->check()) {
            $this->dispatch('showLoginModal');
            return;
        }

        if (!$this->product) {
            session()->flash('error', 'Product not found');
            return;
        }

        try {
            $customer = auth()->user();
            $wishlist = Wishlist::firstOrCreate(['customer_id' => $customer->id]);

            $existingItem = WishlistItem::where('wishlist_id', $wishlist->id)
                ->where('product_id', $this->productId)
                ->first();

            if ($existingItem) {
                session()->flash('info', 'Product already in wishlist');
            } else {
                WishlistItem::create([
                    'wishlist_id' => $wishlist->id,
                    'product_id' => $this->productId,
                    'added_at' => now()
                ]);
                session()->flash('success', 'Product added to wishlist successfully');
            }

            $this->isInWishlist = true;
            $this->updateCounts();

            // Dispatch event to update navigation counts
            $this->dispatch('wishlistUpdated', $this->wishlistCount);

        } catch (\Exception $e) {
            session()->flash('error', 'Failed to add product to wishlist');
        }
    }

    public function render()
    {
        return view('livewire.product-actions');
    }
}
