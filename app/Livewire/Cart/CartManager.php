<?php

namespace App\Livewire\Cart;

use Livewire\Component;
use Illuminate\Support\Facades\Auth;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Customer;

class CartManager extends Component
{
    public $cartItems = [];
    public $totalAmount = 0;
    public $itemCount = 0;
    public $message = '';
    public $messageType = '';

    public function mount()
    {
        $this->loadCart();
    }

    public function loadCart()
    {
        if (!Auth::guard('customer')->check()) {
            $this->cartItems = collect();
            $this->totalAmount = 0;
            $this->itemCount = 0;
            return;
        }

        try {
            $user = Auth::guard('customer')->user();
            $customer = Customer::where('user_id', $user->id)->first();
            
            if (!$customer) {
                $this->cartItems = collect();
                $this->totalAmount = 0;
                $this->itemCount = 0;
                return;
            }

            $cart = Cart::with('items')->firstOrCreate(['customer_id' => $customer->id]);
            
            // Get product details from MongoDB for each cart item
            $cartItems = collect();
            
            foreach ($cart->items as $item) {
                try {
                    // Get product from MongoDB using raw driver for luxemotors database
                    $productDetails = $this->getProductFromMongoDB($item->product_id);
                    
                    // Create a new object with both item and product details
                    $itemWithProduct = (object) [
                        'id' => $item->id,
                        'cart_id' => $item->cart_id,
                        'product_id' => $item->product_id,
                        'quantity' => $item->quantity,
                        'price' => $item->price ?? $productDetails['price_numeric'],
                        'created_at' => $item->created_at,
                        'updated_at' => $item->updated_at,
                        'product_details' => $productDetails
                    ];
                    
                    $cartItems->push($itemWithProduct);
                } catch (\Exception $e) {
                    // Log error but continue processing
                    \Log::error('Error fetching product for cart item: ' . $e->getMessage());
                }
            }
            
            $this->cartItems = $cartItems;
            $this->itemCount = $cartItems->sum('quantity');
            $this->totalAmount = $cartItems->sum(function($item) { 
                return $item->quantity * ($item->product_details['price_numeric'] ?? 0); 
            });
            
        } catch (\Exception $e) {
            $this->message = 'Error loading cart items.';
            $this->messageType = 'error';
            \Log::error('Cart loading error: ' . $e->getMessage());
        }
    }

    public function removeItem($itemId)
    {
        try {
            $item = CartItem::find($itemId);
            if ($item) {
                $item->delete();
                $this->message = 'Item removed from cart successfully!';
                $this->messageType = 'success';
                $this->loadCart();
                
                // Dispatch event to update cart count in navigation
                $this->dispatch('cartUpdated', count: $this->itemCount);
            }
        } catch (\Exception $e) {
            $this->message = 'Error removing item from cart.';
            $this->messageType = 'error';
        }
        
        // Clear message after 3 seconds
        $this->dispatch('clear-message');
    }

    public function updateQuantity($itemId, $quantity)
    {
        try {
            if ($quantity <= 0) {
                $this->removeItem($itemId);
                return;
            }

            $item = CartItem::find($itemId);
            if ($item) {
                $item->update(['quantity' => min($quantity, 10)]); // Max 10 items
                $this->message = 'Quantity updated successfully!';
                $this->messageType = 'success';
                $this->loadCart();
                
                // Dispatch event to update cart count in navigation
                $this->dispatch('cartUpdated', count: $this->itemCount);
            }
        } catch (\Exception $e) {
            $this->message = 'Error updating quantity.';
            $this->messageType = 'error';
        }
        
        // Clear message after 3 seconds
        $this->dispatch('clear-message');
    }

    public function clearCart()
    {
        try {
            if (!Auth::guard('customer')->check()) {
                return;
            }

            $user = Auth::guard('customer')->user();
            $customer = Customer::where('user_id', $user->id)->first();
            
            if ($customer) {
                $cart = Cart::where('customer_id', $customer->id)->first();
                if ($cart) {
                    $cart->items()->delete();
                    $this->message = 'Cart cleared successfully!';
                    $this->messageType = 'success';
                    $this->loadCart();
                    
                    // Dispatch event to update cart count in navigation
                    $this->dispatch('cartUpdated', count: 0);
                }
            }
        } catch (\Exception $e) {
            $this->message = 'Error clearing cart.';
            $this->messageType = 'error';
        }
        
        // Clear message after 3 seconds
        $this->dispatch('clear-message');
    }

    public function render()
    {
        return view('livewire.cart.cart-manager');
    }

    private function getProductFromMongoDB($productId)
    {
        try {
            // Connect to the luxemotors database with products collection
            $manager = new \MongoDB\Driver\Manager("mongodb://localhost:27017");
            $query = new \MongoDB\Driver\Query(['_id' => new \MongoDB\BSON\ObjectId($productId)]);
            $cursor = $manager->executeQuery('luxemotors.products', $query);
            $product = $cursor->toArray()[0] ?? null;
            
            if ($product) {
                // Parse gallery images JSON if it exists
                $images = [];
                if (isset($product->gallery_images)) {
                    $gallery = json_decode($product->gallery_images, true);
                    if ($gallery && is_array($gallery)) {
                        $images = array_map(function($img) {
                            return '/storage/' . $img;
                        }, $gallery);
                    }
                }
                
                // Add main image if available
                if (isset($product->main_image)) {
                    array_unshift($images, '/storage/' . $product->main_image);
                }
                
                return [
                    'make' => $product->brand ?? 'Unknown',
                    'model' => $product->model ?? 'Unknown', 
                    'year' => $product->year ?? 'N/A',
                    'images' => $images,
                    'price_numeric' => $product->price instanceof \MongoDB\BSON\Decimal128 
                        ? (float)$product->price->jsonSerialize()['$numberDecimal']
                        : ($product->price ?? 0),
                    'engine' => $product->engine ?? 'N/A',
                    'fuel_type' => $product->fuel_type ?? 'N/A',
                    'mileage' => $product->mileage ?? 'N/A'
                ];
            }
        } catch (\Exception $e) {
            // Log error for debugging
            \Log::error('MongoDB product fetch error: ' . $e->getMessage());
        }
        
        // Return default values if product not found or error occurred
        return [
            'make' => 'Unknown',
            'model' => 'Product',
            'year' => 'N/A',
            'images' => [],
            'price_numeric' => 0,
            'engine' => 'N/A', 
            'fuel_type' => 'N/A',
            'mileage' => 'N/A'
        ];
    }
}
