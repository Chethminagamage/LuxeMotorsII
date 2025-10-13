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
        
        // Get customer's addresses for shipping
        $addresses = Address::where('customer_id', $customer->id)->get();
        
        return view('checkout.index', compact('cartItems', 'subtotal', 'tax', 'shipping', 'total', 'addresses'));
    }
    
    /**
     * Process the order
     */
    public function store(Request $request)
    {
        // Validate request data
        $validated = $request->validate([
            'email' => 'required|email',
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'address_line_1' => 'required|string|max:255',
            'address_line_2' => 'nullable|string|max:255',
            'city' => 'required|string|max:255',
            'state' => 'nullable|string|max:255',
            'postal_code' => 'nullable|string|max:20',
            'country' => 'required|string|max:255',
            'phone' => 'nullable|string|max:20',
            'special_instructions' => 'nullable|string|max:1000',
        ]);
        
        // Get authenticated user and customer
        $user = Auth::guard('customer')->user();
        if (!$user) {
            return redirect()->route('login')->with('error', 'Please login to continue');
        }
        
        $customer = Customer::where('user_id', $user->id)->first();
        if (!$customer) {
            return redirect()->route('cart.index')->with('error', 'Customer profile not found');
        }
        
        // Get cart and validate it has items
        $cart = Cart::with('items')->where('customer_id', $customer->id)->first();
        if (!$cart || $cart->items->count() === 0) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty');
        }
        
        try {
            DB::beginTransaction();
            
                        // Debug logging
            Log::info('Starting checkout process', [
                'user_id' => $user->id,
                'customer_id' => $customer->id,
                'email' => $validated['email'],
                'current_database' => DB::connection()->getDatabaseName()
            ]);
            
            // Show columns in orders table
            $columns = DB::select('SHOW COLUMNS FROM orders');
            $columnNames = array_column($columns, 'Field');
            Log::info('Orders table columns', ['columns' => $columnNames]);
            
            // Test if we can query the orders table directly
            try {
                $testQuery = DB::select('SELECT COUNT(*) as count FROM orders');
                Log::info('Orders table accessible', ['count' => $testQuery[0]->count]);
            } catch (\Exception $e) {
                Log::error('Cannot access orders table', ['error' => $e->getMessage()]);
            }
            
            // Get cart items with product details
            $cartItems = $this->getCartItemsWithProducts($cart);
            if ($cartItems->isEmpty()) {
                throw new \Exception('No valid products found in cart');
            }
            
            // Create shipping address - Fixed: use customer ID instead of user ID
            $shippingAddress = $this->createShippingAddress($customer, $validated);
            Log::info('Shipping address created', ['address_id' => $shippingAddress->id]);
            
            // Calculate order totals
            $subtotal = $cartItems->sum(function ($item) {
                return $item->quantity * ($item->product_details['price_numeric'] ?? 0);
            });
            
            $tax = $this->calculateTax($subtotal);
            $shipping = $this->calculateShipping($subtotal);
            $total = $subtotal + $tax + $shipping;
            
            // Create order step by step to isolate the issue
            Log::info('Creating order with values', [
                'customer_id' => $customer->id,
                'total' => $total,
                'shipping_address_id' => $shippingAddress->id
            ]);
            
            // First create basic order without problematic fields
            $orderData = [
                'customer_id' => $customer->id,
                'order_date' => now(),
                'total' => $total,
                'created_at' => now(),
                'updated_at' => now(),
            ];
            
            Log::info('About to insert order', ['data' => $orderData]);
            
            try {
                $orderIdValue = DB::table('orders')->insertGetId($orderData);
                Log::info('Basic order created successfully', ['order_id' => $orderIdValue]);
            } catch (\Exception $e) {
                Log::error('Order insertion failed', [
                    'error' => $e->getMessage(),
                    'data' => $orderData
                ]);
                throw $e;
            }
            
            // Now update with additional fields
            DB::table('orders')->where('id', $orderIdValue)->update([
                'subtotal' => $subtotal,
                'tax_amount' => $tax,
                'shipping_amount' => $shipping,
                'shipping_address_id' => $shippingAddress->id,
                'email' => $validated['email'],
                'phone' => $validated['phone'],
                'special_instructions' => $validated['special_instructions'],
            ]);
            
            // Finally set status
            DB::table('orders')->where('id', $orderIdValue)->update(['status' => 'pending']);
            Log::info('Order fully updated');
            
            // Get the created order
            $order = Order::find($orderIdValue);
            
            // Create order items
            foreach ($cartItems as $cartItem) {
                $this->createOrderItem($order, $cartItem);
            }
            
            // Clear the cart
            $cart->items()->delete();
            
            // Send order confirmation email (non-blocking)
            try {
                $order->load(['items', 'shippingAddress']);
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
            Log::error('Checkout failed: ' . $e->getMessage(), [
                'customer_id' => $customer->id ?? null,
                'user_id' => $user->id ?? null,
                'error' => $e->getMessage()
            ]);
            
            return back()->with('error', 'Unable to process your order. Please try again or contact support.')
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
     * Get cart items with MongoDB product details (simplified)
     */
    private function getCartItemsWithProducts(Cart $cart)
    {
        $cartItems = collect();
        
        foreach ($cart->items as $item) {
            try {
                // Try to get product from MongoDB
                $product = DB::connection('mongodb')
                    ->table('products')
                    ->where('_id', new ObjectId($item->product_id))
                    ->first();
                
                if (!$product) {
                    Log::warning("Product not found in MongoDB: {$item->product_id}");
                    continue;
                }
                
                // Convert to array and extract price
                $productDetails = json_decode(json_encode($product), true);
                $productDetails['price_numeric'] = $this->extractPrice($productDetails);
                
                // Skip unavailable products
                if (!$this->isProductAvailable($productDetails)) {
                    Log::info("Skipping unavailable product: {$item->product_id}");
                    continue;
                }
                
                // Add product details to cart item
                $item->product_details = $productDetails;
                $cartItems->push($item);
                
            } catch (\Exception $e) {
                Log::error("Error fetching product {$item->product_id}: " . $e->getMessage());
            }
        }
        
        return $cartItems;
    }
    
    /**
     * Extract numeric price from MongoDB product data
     */
    private function extractPrice(array $productDetails): float
    {
        if (isset($productDetails['price']['$numberDecimal'])) {
            return floatval($productDetails['price']['$numberDecimal']);
        }
        
        return floatval($productDetails['price'] ?? 0);
    }
    
    /**
     * Check if product is available for purchase
     */
    private function isProductAvailable(array $productDetails): bool
    {
        return ($productDetails['publish_on_site'] ?? false) && 
               ($productDetails['status'] ?? '') === 'available';
    }
    
    /**
     * Create shipping address for the order
     */
    private function createShippingAddress(Customer $customer, array $validated)
    {
        return Address::create([
            'customer_id' => $customer->id, // Fixed: use customer ID, not user ID
            'address_line_1' => $validated['address_line_1'],
            'address_line_2' => $validated['address_line_2'],
            'city' => $validated['city'],
            'country' => $validated['country'],
        ]);
    }
    
    /**
     * Create order item with product snapshot
     */
    private function createOrderItem(Order $order, $cartItem)
    {
        $price = $cartItem->product_details['price_numeric'] ?? 0;
        $quantity = $cartItem->quantity;
        
        // Create a snapshot of key product details
        $productSnapshot = [
            'brand' => $cartItem->product_details['brand'] ?? '',
            'model' => $cartItem->product_details['model'] ?? '',
            'year' => $cartItem->product_details['year'] ?? '',
            'price' => $price,
            'main_image' => $cartItem->product_details['main_image'] ?? null,
            'description' => $cartItem->product_details['description'] ?? '',
        ];
        
        return OrderItem::create([
            'order_id' => $order->id,
            'product_id' => $cartItem->product_id,
            'qty' => $quantity,
            'unit_price' => $price,
            'subtotal' => $quantity * $price,
            'product_snapshot' => json_encode($productSnapshot), // Store as JSON
        ]);
    }
    
    /**
     * Calculate tax amount (can be customized based on location/rules)
     */
    private function calculateTax(float $subtotal): float
    {
        // For now, no tax applied
        // You can implement tax calculation based on location, product type, etc.
        return 0.00;
    }
    
    /**
     * Calculate shipping amount (can be customized based on location/weight)
     */
    private function calculateShipping(float $subtotal): float
    {
        // For now, free shipping
        // You can implement shipping calculation based on location, weight, etc.
        return 0.00;
    }
}