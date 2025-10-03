<?php

namespace App\Livewire\Wishlist;

use Livewire\Component;
use Illuminate\Support\Facades\Auth;
use App\Models\Wishlist;
use App\Models\WishlistItem;

class AddToWishlist extends Component
{
    public $productId;
    public $message = '';
    public $messageType = '';
    public $isInWishlist = false;

    public function mount($productId)
    {
        $this->productId = $productId;
        $this->checkIfInWishlist();
    }

    public function checkIfInWishlist()
    {
        if (!Auth::guard('customer')->check()) {
            $this->isInWishlist = false;
            return;
        }

        $user = Auth::guard('customer')->user();
        $customer = \App\Models\Customer::where('user_id', $user->id)->first();
        
        if (!$customer) {
            $this->isInWishlist = false;
            return;
        }

        $wishlist = Wishlist::where('customer_id', $customer->id)->first();
        if ($wishlist) {
            $this->isInWishlist = WishlistItem::where('wishlist_id', $wishlist->id)
                ->where('product_id', $this->productId)
                ->exists();
        }
    }

    public function toggleWishlist()
    {
        if (!Auth::guard('customer')->check()) {
            $this->message = 'Please login to manage your wishlist.';
            $this->messageType = 'error';
            return;
        }

        try {
            $user = Auth::guard('customer')->user();
            
            // Get customer record for user
            $customer = \App\Models\Customer::where('user_id', $user->id)->first();
            if (!$customer) {
                $this->message = 'Customer profile not found. Please contact support.';
                $this->messageType = 'error';
                return;
            }
            
            // Get or create wishlist for customer
            $wishlist = Wishlist::firstOrCreate(['customer_id' => $customer->id]);
            
            // Check if product already exists in wishlist
            $wishlistItem = WishlistItem::where('wishlist_id', $wishlist->id)
                                       ->where('product_id', $this->productId)
                                       ->first();

            if ($wishlistItem) {
                // Remove from wishlist
                $wishlistItem->delete();
                $this->isInWishlist = false;
                $this->message = 'Product removed from wishlist!';
            } else {
                // Add to wishlist
                WishlistItem::create([
                    'wishlist_id' => $wishlist->id,
                    'product_id' => $this->productId
                ]);
                $this->isInWishlist = true;
                $this->message = 'Product added to wishlist!';
            }

            $this->messageType = 'success';
            
            // Get updated wishlist count and emit event to navigation
            $wishlistCount = $wishlist->items()->count();
            $this->dispatch('wishlistUpdated', count: $wishlistCount);
            
        } catch (\Exception $e) {
            $this->message = 'Error managing wishlist. Please try again.';
            $this->messageType = 'error';
        }
    }

    public function render()
    {
        return view('livewire.wishlist.add-to-wishlist');
    }
}