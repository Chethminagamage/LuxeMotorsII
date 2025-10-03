<?php

namespace App\Livewire\Cart;

use Livewire\Component;
use Illuminate\Support\Facades\Auth;
use App\Models\Cart;
use App\Models\CartItem;

class AddToCart extends Component
{
    public $productId;
    public $quantity = 1;
    public $message = '';
    public $messageType = '';
    public $compact = false;

    public function mount($productId, $compact = false)
    {
        $this->productId = $productId;
        $this->compact = $compact;
    }

    public function addToCart()
    {
        if (!Auth::guard('customer')->check()) {
            $this->message = 'Please login to add items to cart.';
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
            
            // Get product price from MongoDB
            $productPrice = $this->getProductPrice($this->productId);
            
            // Get or create cart for customer
            $cart = Cart::firstOrCreate(['customer_id' => $customer->id]);
            
            // Check if product already exists in cart
            $cartItem = CartItem::where('cart_id', $cart->id)
                               ->where('product_id', $this->productId)
                               ->first();

            if ($cartItem) {
                // Update quantity if item exists
                $cartItem->quantity += $this->quantity;
                $cartItem->save();
                $this->message = 'Product quantity updated in cart!';
            } else {
                // Create new cart item with price
                CartItem::create([
                    'cart_id' => $cart->id,
                    'product_id' => $this->productId,
                    'quantity' => $this->quantity,
                    'price' => $productPrice
                ]);
                $this->message = 'Product added to cart successfully!';
            }

            $this->messageType = 'success';
            
            // Get updated cart count and emit event to navigation
            $cartCount = $cart->items()->sum('quantity');
            $this->dispatch('cartUpdated', count: $cartCount);
            
        } catch (\Exception $e) {
            $this->message = 'Error adding product to cart. Please try again.';
            $this->messageType = 'error';
        }
    }

    public function render()
    {
        return view('livewire.cart.add-to-cart');
    }

    private function getProductPrice($productId)
    {
        try {
            // Connect to the luxemotors database with products collection
            $manager = new \MongoDB\Driver\Manager("mongodb://localhost:27017");
            $query = new \MongoDB\Driver\Query(['_id' => new \MongoDB\BSON\ObjectId($productId)]);
            $cursor = $manager->executeQuery('luxemotors.products', $query);
            $product = $cursor->toArray()[0] ?? null;
            
            if ($product && isset($product->price)) {
                return $product->price instanceof \MongoDB\BSON\Decimal128 
                    ? (float)$product->price->jsonSerialize()['$numberDecimal']
                    : (float)($product->price ?? 0);
            }
        } catch (\Exception $e) {
            \Log::error('Error fetching product price: ' . $e->getMessage());
        }
        
        return 0;
    }
}