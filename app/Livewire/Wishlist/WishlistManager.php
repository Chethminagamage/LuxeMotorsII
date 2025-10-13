<?php

namespace App\Livewire\Wishlist;

use Livewire\Component;
use Illuminate\Support\Facades\Auth;
use App\Models\Wishlist;
use App\Models\WishlistItem;
use App\Models\Customer;
use App\Models\Cart;
use App\Models\CartItem;

class WishlistManager extends Component
{
    public $wishlistItems = [];
    public $totalValue = 0;
    public $itemCount = 0;
    public $message = '';
    public $messageType = '';

    public function mount()
    {
        $this->loadWishlist();
    }

    public function loadWishlist()
    {
        if (!Auth::guard('customer')->check()) {
            $this->wishlistItems = collect();
            $this->totalValue = 0;
            $this->itemCount = 0;
            return;
        }

        try {
            $user = Auth::guard('customer')->user();
            $customer = Customer::where('user_id', $user->id)->first();
            
            if (!$customer) {
                $this->wishlistItems = collect();
                $this->totalValue = 0;
                $this->itemCount = 0;
                return;
            }

            $wishlist = Wishlist::with('items')->firstOrCreate(['customer_id' => $customer->id]);
            
            // Get product details from MongoDB for each wishlist item
            $wishlistItems = collect();
            
            foreach ($wishlist->items as $item) {
                try {
                    // Get product from MongoDB using the stored product_id
                    $product = \DB::connection('mongodb')
                        ->table('products')
                        ->where('_id', new \MongoDB\BSON\ObjectId($item->product_id))
                        ->first();
                    
                    if ($product) {
                        // Convert MongoDB object to array for easier access in views
                        $productDetails = json_decode(json_encode($product), true);
                        
                        // Extract numeric price from MongoDB format
                        if (isset($productDetails['price']['$numberDecimal'])) {
                            $productDetails['price_numeric'] = floatval($productDetails['price']['$numberDecimal']);
                        } else {
                            $productDetails['price_numeric'] = floatval($productDetails['price'] ?? 0);
                        }
                        
                        // Normalize field names for consistency
                        $productDetails['make'] = $productDetails['brand'] ?? 'Unknown';
                        $productDetails['images'] = [];
                        
                        // Combine main_image and gallery_images into a single images array
                        if (isset($productDetails['main_image']) && !empty($productDetails['main_image'])) {
                            $productDetails['images'][] = asset('storage/' . $productDetails['main_image']);
                        }
                        if (isset($productDetails['gallery_images']) && !empty($productDetails['gallery_images'])) {
                            // Decode gallery_images if it's a JSON string
                            $galleryImages = $productDetails['gallery_images'];
                            if (is_string($galleryImages)) {
                                $galleryImages = json_decode($galleryImages, true);
                            }
                            if (is_array($galleryImages)) {
                                foreach ($galleryImages as $image) {
                                    $productDetails['images'][] = asset('storage/' . $image);
                                }
                            }
                        }
                        
                        // Create a new object with both item and product details
                        $itemWithProduct = (object) [
                            'id' => $item->id,
                            'wishlist_id' => $item->wishlist_id,
                            'product_id' => $item->product_id,
                            'created_at' => $item->created_at,
                            'updated_at' => $item->updated_at,
                            'product_details' => $productDetails
                        ];
                        
                        $wishlistItems->push($itemWithProduct);
                    }
                } catch (\Exception $e) {
                    // Log error but continue processing
                    \Log::error('Error fetching product for wishlist item: ' . $e->getMessage());
                }
            }
            
            $this->wishlistItems = $wishlistItems;
            $this->itemCount = $wishlistItems->count();
            $this->totalValue = $wishlistItems->sum(function($item) { 
                return $item->product_details['price_numeric'] ?? 0; 
            });
            
        } catch (\Exception $e) {
            $this->message = 'Error loading wishlist items.';
            $this->messageType = 'error';
            \Log::error('Wishlist loading error: ' . $e->getMessage());
        }
    }

    public function removeItem($itemId)
    {
        try {
            $item = WishlistItem::find($itemId);
            if ($item) {
                $item->delete();
                $this->message = 'Item removed from wishlist successfully!';
                $this->messageType = 'success';
                $this->loadWishlist();
                
                // Dispatch event to update wishlist count in navigation
                $this->dispatch('wishlistUpdated', count: $this->itemCount);
            }
        } catch (\Exception $e) {
            $this->message = 'Error removing item from wishlist.';
            $this->messageType = 'error';
        }
        
        // Clear message after 3 seconds
        $this->dispatch('clear-message');
    }

    public function moveToCart($itemId)
    {
        try {
            if (!Auth::guard('customer')->check()) {
                return;
            }

            $user = Auth::guard('customer')->user();
            $customer = Customer::where('user_id', $user->id)->first();
            
            if (!$customer) {
                $this->message = 'Customer profile not found.';
                $this->messageType = 'error';
                return;
            }

            $wishlistItem = WishlistItem::find($itemId);
            if (!$wishlistItem) {
                return;
            }

            // Get or create cart for customer
            $cart = Cart::firstOrCreate(['customer_id' => $customer->id]);
            
            // Check if item already exists in cart
            $existingCartItem = CartItem::where('cart_id', $cart->id)
                ->where('product_id', $wishlistItem->product_id)
                ->first();
                
            if ($existingCartItem) {
                // Update quantity if item already exists in cart
                $existingCartItem->increment('quantity');
            } else {
                // Create new cart item
                CartItem::create([
                    'cart_id' => $cart->id,
                    'product_id' => $wishlistItem->product_id,
                    'quantity' => 1,
                    'price' => 0 // Price will be fetched from MongoDB when needed
                ]);
            }
            
            // Remove from wishlist
            $wishlistItem->delete();
            
            $this->message = 'Item moved to cart successfully!';
            $this->messageType = 'success';
            $this->loadWishlist();
            
            // Dispatch events to update navigation counts
            $this->dispatch('wishlistUpdated', count: $this->itemCount);
            $cartCount = CartItem::where('cart_id', $cart->id)->sum('quantity');
            $this->dispatch('cartUpdated', count: $cartCount);
            
        } catch (\Exception $e) {
            $this->message = 'Error moving item to cart.';
            $this->messageType = 'error';
        }
        
        // Clear message after 3 seconds
        $this->dispatch('clear-message');
    }

    public function clearWishlist()
    {
        try {
            if (!Auth::guard('customer')->check()) {
                return;
            }

            $user = Auth::guard('customer')->user();
            $customer = Customer::where('user_id', $user->id)->first();
            
            if ($customer) {
                $wishlist = Wishlist::where('customer_id', $customer->id)->first();
                if ($wishlist) {
                    $wishlist->items()->delete();
                    $this->message = 'Wishlist cleared successfully!';
                    $this->messageType = 'success';
                    $this->loadWishlist();
                    
                    // Dispatch event to update wishlist count in navigation
                    $this->dispatch('wishlistUpdated', count: 0);
                }
            }
        } catch (\Exception $e) {
            $this->message = 'Error clearing wishlist.';
            $this->messageType = 'error';
        }
        
        // Clear message after 3 seconds
        $this->dispatch('clear-message');
    }

    public function render()
    {
        return view('livewire.wishlist.wishlist-manager');
    }
}
