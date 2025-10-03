<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Mail;
use App\Models\Cart;
use App\Models\Customer;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Address;
use App\Models\MongoDB\Product as MongoProduct;
use App\Events\OrderCreated;
use App\Mail\OrderConfirmation;
use MongoDB\BSON\ObjectId;

class CheckoutController extends Controller
{
    /**
     * Display the checkout page
     */
    public function index()
    {
        $user = Auth::guard('customer')->user();
        if (!$user) {
            return redirect()->route('login')->with('error', 'Please login to checkout');
        }
        
        $customer = \App\Models\Customer::where('user_id', $user->id)->first();
        if (!$customer) {
            return redirect()->route('cart.index')->with('error', 'Customer profile not found');
        }
        
        $cart = Cart::with('items')->where('customer_id', $customer->id)->first();
        
        if (!$cart || $cart->items->count() === 0) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty');
        }
        
        // Get cart items with product details (same logic as CartController)
        $cartItems = $this->getCartItemsWithProducts($cart);
        
        if ($cartItems->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'No valid products found in cart');
        }
        
        // Calculate totals
        $subtotal = $cartItems->sum(function ($item) {
            return $item->quantity * $item->product_details['price_numeric'];
        });
        
        $tax = 0; // You can implement tax calculation logic here
        $shipping = 0; // Free shipping or implement shipping calculation
        $total = $subtotal + $tax + $shipping;
        
        // Get user's addresses for shipping
        $addresses = Address::where('customer_id', $user->id)->get();
        
        return view('checkout.index', compact('cartItems', 'subtotal', 'tax', 'shipping', 'total', 'addresses'));
    }
    
    /**
     * Process the order
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'address_line_1' => 'required|string|max:255',
            'address_line_2' => 'nullable|string|max:255',
            'city' => 'required|string|max:255',
            'state' => 'required|string|max:255',
            'postal_code' => 'required|string|max:20',
            'country' => 'required|string|max:255',
            'phone' => 'nullable|string|max:20',
            'special_instructions' => 'nullable|string|max:1000',
        ]);
        
        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }
        
        $user = Auth::guard('customer')->user();
        $customer = Customer::where('user_id', $user->id)->first();
        
        if (!$customer) {
            return redirect()->route('cart.index')->with('error', 'Customer profile not found');
        }
        
        $cart = Cart::with('items')->where('customer_id', $customer->id)->first();
        
        if (!$cart || $cart->items->count() === 0) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty');
        }
        
        try {
            DB::beginTransaction();
            
            // Get cart items with product validation
            $cartItems = $this->getCartItemsWithProducts($cart);
            
            if ($cartItems->isEmpty()) {
                throw new \Exception('No valid products found in cart');
            }
            
            // Create or update shipping address
            $shippingAddress = $this->createOrUpdateAddress($user, $request);
            
            // Calculate order totals
            $subtotal = $cartItems->sum(function ($item) {
                return $item->quantity * $item->product_details['price_numeric'];
            });
            
            $tax = $this->calculateTax($subtotal);
            $shipping = $this->calculateShipping($subtotal);
            $total = $subtotal + $tax + $shipping;
            
            // Create the order
            $order = Order::create([
                'customer_id' => $customer->id,
                'order_date' => now(),
                'total' => $total,
                'subtotal' => $subtotal,
                'tax_amount' => $tax,
                'shipping_amount' => $shipping,
                'shipping_address_id' => $shippingAddress->id,
                'status' => 'pending',
                'email' => $request->email,
                'phone' => $request->phone,
                'special_instructions' => $request->special_instructions,
            ]);
            
            // Create order items
            foreach ($cartItems as $cartItem) {
                $this->createOrderItem($order, $cartItem);
            }
            
            // Clear the cart
            $cart->items()->delete();
            
            // Load relationships for email
            $order->load(['items', 'shippingAddress']);
            
            // Send order confirmation email
            try {
                Mail::to($order->email)->send(new OrderConfirmation($order));
            } catch (\Exception $e) {
                Log::warning('Failed to send order confirmation email: ' . $e->getMessage());
            }
            
            // Dispatch order created event
            event(new OrderCreated($order));
            
            DB::commit();
            
            return redirect()->route('checkout.success', $order->id)
                ->with('success', 'Order placed successfully!');
                
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Checkout failed: ' . $e->getMessage());
            
            return back()->with('error', 'Failed to process order. Please try again.')
                ->withInput();
        }
    }
    
    /**
     * Show order success page
     */
    public function success(Order $order)
    {
        // Ensure user can only see their own orders
        $customer = Customer::where('user_id', Auth::id())->first();
        if (!$customer || $order->customer_id !== $customer->id) {
            abort(403);
        }
        
        $order->load(['items', 'shippingAddress']);
        
        return view('checkout.success', compact('order'));
    }
    
    /**
     * Get cart items with MongoDB product details
     */
    private function getCartItemsWithProducts(Cart $cart)
    {
        $cartItems = collect();
        
        foreach ($cart->items as $item) {
            try {
                // Get product from MongoDB
                $product = DB::connection('mongodb')
                    ->table('products')
                    ->where('_id', new ObjectId($item->product_id))
                    ->first();
                
                if ($product) {
                    // Convert MongoDB object to array
                    $productDetails = json_decode(json_encode($product), true);
                    
                    // Extract numeric price
                    if (isset($productDetails['price']['$numberDecimal'])) {
                        $productDetails['price_numeric'] = floatval($productDetails['price']['$numberDecimal']);
                    } else {
                        $productDetails['price_numeric'] = floatval($productDetails['price'] ?? 0);
                    }
                    
                    // Validate product availability
                    if (!($productDetails['publish_on_site'] ?? false) || ($productDetails['status'] ?? '') !== 'available') {
                        continue; // Skip unavailable products
                    }
                    
                    // Create item with product details
                    $itemWithProduct = (object) [
                        'id' => $item->id,
                        'cart_id' => $item->cart_id,
                        'product_id' => $item->product_id,
                        'quantity' => $item->quantity,
                        'price' => $item->price,
                        'created_at' => $item->created_at,
                        'updated_at' => $item->updated_at,
                        'product_details' => $productDetails
                    ];
                    
                    $cartItems->push($itemWithProduct);
                }
            } catch (\Exception $e) {
                Log::error('Error fetching product for checkout: ' . $e->getMessage());
            }
        }
        
        return $cartItems;
    }
    
    /**
     * Create or update shipping address
     */
    private function createOrUpdateAddress($user, Request $request)
    {
        return Address::create([
            'customer_id' => $user->id,
            'type' => 'shipping',
            'first_name' => $request->first_name,
            'last_name' => $request->last_name,
            'company' => $request->company,
            'address_line_1' => $request->address_line_1,
            'address_line_2' => $request->address_line_2,
            'city' => $request->city,
            'state' => $request->state,
            'postal_code' => $request->postal_code,
            'country' => $request->country,
        ]);
    }
    
    /**
     * Create order item with product snapshot
     */
    private function createOrderItem(Order $order, $cartItem)
    {
        // Create a snapshot of the product at time of order
        $productSnapshot = [
            'brand' => $cartItem->product_details['brand'] ?? '',
            'model' => $cartItem->product_details['model'] ?? '',
            'year' => $cartItem->product_details['year'] ?? '',
            'price' => $cartItem->product_details['price_numeric'],
            'main_image' => $cartItem->product_details['main_image'] ?? null,
            'description' => $cartItem->product_details['description'] ?? '',
            'engine' => $cartItem->product_details['engine'] ?? '',
            'fuel_type' => $cartItem->product_details['fuel_type'] ?? '',
            'mileage' => $cartItem->product_details['mileage'] ?? 0,
            'location' => $cartItem->product_details['location'] ?? '',
            'color' => $cartItem->product_details['color'] ?? '',
            'body_type' => $cartItem->product_details['body_type'] ?? '',
        ];
        
        return OrderItem::create([
            'order_id' => $order->id,
            'product_id' => $cartItem->product_id, // Store MongoDB ObjectId as string in product_id
            'mongo_product_id' => $cartItem->product_id, // Keep for reference
            'qty' => $cartItem->quantity,
            'unit_price' => $cartItem->product_details['price_numeric'],
            'subtotal' => $cartItem->quantity * $cartItem->product_details['price_numeric'], // Calculate item subtotal
            'product_snapshot' => $productSnapshot,
        ]);
    }
    
    /**
     * Calculate tax amount
     */
    private function calculateTax($subtotal)
    {
        // Implement your tax calculation logic
        // For now, returning 0 (free tax)
        return 0;
    }
    
    /**
     * Calculate shipping amount
     */
    private function calculateShipping($subtotal)
    {
        // Implement your shipping calculation logic
        // For now, returning 0 (free shipping)
        return 0;
    }
}