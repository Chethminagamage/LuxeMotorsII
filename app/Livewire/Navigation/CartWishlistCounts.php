<?php

namespace App\Livewire\Navigation;

use Livewire\Component;
use App\Models\Cart;
use App\Models\Customer;
use App\Models\Wishlist;
use Livewire\Attributes\On;

class CartWishlistCounts extends Component
{
    public $cartCount = 0;
    public $wishlistCount = 0;

    public function mount()
    {
        $this->updateCounts();
    }

    public function updateCounts()
    {
        if (!auth('customer')->check()) {
            $this->cartCount = 0;
            $this->wishlistCount = 0;
            return;
        }

        $customer = Customer::where('user_id', auth('customer')->id())->first();
        if (!$customer) {
            $this->cartCount = 0;
            $this->wishlistCount = 0;
            return;
        }

        // Get cart count
        $cart = Cart::where('customer_id', $customer->id)->first();
        $this->cartCount = $cart ? $cart->items()->sum('quantity') : 0;

        // Get wishlist count
        $wishlist = Wishlist::where('customer_id', $customer->id)->first();
        $this->wishlistCount = $wishlist ? $wishlist->items()->count() : 0;
    }

    #[On('cartUpdated')]
    public function updateCartCount($count = null)
    {
        // If count is provided, use it, otherwise fetch fresh count
        if ($count !== null) {
            $this->cartCount = $count;
        } else {
            $this->updateCounts();
        }
    }
    
    #[On('cart-updated')]
    public function refreshCartCount()
    {
        $this->updateCounts();
    }

    #[On('wishlistUpdated')]
    public function updateWishlistCount($count)
    {
        $this->wishlistCount = $count;
    }

    public function render()
    {
        return view('livewire.navigation.cart-wishlist-counts');
    }
}
