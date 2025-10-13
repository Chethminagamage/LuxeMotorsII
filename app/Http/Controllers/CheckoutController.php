<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use App\Models\Cart;
use App\Models\Customer;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Address;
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
        
        // Get customer
        $customer = Customer::where('user_id', $user->id)->first();
        if (!$customer) {
            return redirect()->route('cart.index')->with('error', 'Customer profile not found');
        }
        
        // Get cart with items
        $cart = Cart::with('items')->where('customer_id', $customer->id)->first();
        if (!$cart || $cart->items->count() === 0) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty');
        }
        
        // Get cart items and calculate subtotal
        $cartItems = collect();
        $subtotal = 0;
        
        foreach ($cart->items as $item) {
            try {
                // Get product from MongoDB
                $product = DB::connection('mongodb')
                    ->table('products')
                    ->where('_id', new ObjectId($item->product_id))
                    ->first();
                
                if ($product) {
                    $productArray = json_decode(json_encode($product), true);
                    
                    // Extract price
                    $price = 0;
                    if (isset($productArray['price']['$numberDecimal'])) {
                        $price = floatval($productArray['price']['$numberDecimal']);
                    } elseif (isset($productArray['price'])) {
                        $price = floatval($productArray['price']);
                    }
                    
                    // Check if product is available
                    $isAvailable = ($productArray['publish_on_site'] ?? false) && 
                                   ($productArray['status'] ?? '') === 'available';
                    
                    if ($isAvailable && $price > 0) {
                        // Add product details to the cart item
                        $item->product_details = [
                            'brand' => $productArray['brand'] ?? '',
                            'model' => $productArray['model'] ?? '',
                            'year' => $productArray['year'] ?? '',
                            'main_image' => $productArray['main_image'] ?? null,
                            'price_numeric' => $price,
                        ];
                        $item->unit_price = $price;
                        $item->item_subtotal = $item->quantity * $price;
                        
                        $cartItems->push($item);
                        $subtotal += $item->quantity * $price;
                    }
                }
            } catch (\Exception $e) {
                Log::error("Error loading product for checkout: " . $e->getMessage());
            }
        }
        
        if ($cartItems->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'No valid products in cart');
        }
        
        $tax = 0; // No tax for now
        $shipping = 0; // Free shipping
        $total = $subtotal + $tax + $shipping;
        
        return view('checkout.index', compact('cartItems', 'subtotal', 'tax', 'shipping', 'total'));
    }
    
    /**
     * Process the checkout data and redirect to payment
     */
    public function store(Request $request)
    {
        // Validate input
        $request->validate([
            'email' => 'required|email',
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'address_line_1' => 'required|string|max:255',
            'address_line_2' => 'nullable|string|max:255',
            'city' => 'required|string|max:255',
            'country' => 'required|string|max:255',
            'phone' => 'nullable|string|max:20',
            'special_instructions' => 'nullable|string|max:1000',
        ]);
        
        $user = Auth::guard('customer')->user();
        $customer = Customer::where('user_id', $user->id)->first();
        
        if (!$customer) {
            return back()->with('error', 'Customer not found')->withInput();
        }
        
        // Get cart
        $cart = Cart::with('items')->where('customer_id', $customer->id)->first();
        if (!$cart || $cart->items->count() === 0) {
            return redirect()->route('cart.index')->with('error', 'Cart is empty');
        }
        
        try {
            // Calculate totals and prepare items data
            $subtotal = 0;
            $validItems = [];
            $itemsData = [];
            
            foreach ($cart->items as $item) {
                try {
                    $product = DB::connection('mongodb')
                        ->table('products')
                        ->where('_id', new ObjectId($item->product_id))
                        ->first();
                    
                    if ($product) {
                        $productArray = json_decode(json_encode($product), true);
                        
                        // Get price
                        $price = 0;
                        if (isset($productArray['price']['$numberDecimal'])) {
                            $price = floatval($productArray['price']['$numberDecimal']);
                        } elseif (isset($productArray['price'])) {
                            $price = floatval($productArray['price']);
                        }
                        
                        if ($price > 0) {
                            $itemTotal = $item->quantity * $price;
                            $validItems[] = [
                                'cart_item' => $item,
                                'product' => $productArray,
                                'price' => $price
                            ];
                            
                            // Prepare data for session
                            $itemsData[] = [
                                'product_id' => $item->product_id,
                                'name' => ($productArray['year'] ?? '') . ' ' . ($productArray['brand'] ?? '') . ' ' . ($productArray['model'] ?? ''),
                                'brand' => $productArray['brand'] ?? '',
                                'model' => $productArray['model'] ?? '',
                                'year' => $productArray['year'] ?? '',
                                'quantity' => $item->quantity,
                                'price' => $price,
                                'total' => $itemTotal,
                                'image' => $productArray['main_image'] ?? null,
                            ];
                            
                            $subtotal += $itemTotal;
                        }
                    }
                } catch (\Exception $e) {
                    Log::error("Error processing cart item: " . $e->getMessage());
                }
            }
            
            if (empty($validItems)) {
                throw new \Exception('No valid items to checkout');
            }
            
            $tax = 0;
            $shipping = 0;
            $total = $subtotal + $tax + $shipping;
            
            // Store checkout data in session for payment processing
            $checkoutData = [
                'customer_id' => $customer->id,
                'email' => $request->email,
                'first_name' => $request->first_name,
                'last_name' => $request->last_name,
                'address_line_1' => $request->address_line_1,
                'address_line_2' => $request->address_line_2,
                'city' => $request->city,
                'country' => $request->country,
                'phone' => $request->phone,
                'special_instructions' => $request->special_instructions,
                'items' => $itemsData,
                'subtotal' => $subtotal,
                'tax' => $tax,
                'shipping' => $shipping,
                'total' => $total,
                'created_at' => now()->toISOString(),
            ];
            
            session(['checkout_data' => $checkoutData]);
            
            return redirect()->route('payment.index')
                ->with('success', 'Checkout information saved. Please complete your payment.');
                
        } catch (\Exception $e) {
            Log::error('Checkout failed: ' . $e->getMessage());
            Log::error('Checkout error trace: ' . $e->getTraceAsString());
            Log::error('Checkout request data: ' . json_encode($request->all()));
            
            return back()->with('error', 'Unable to process checkout. Please try again: ' . $e->getMessage())
                ->withInput();
        }
    }
    
    /**
     * Show order success page
     */
    public function success(Order $order)
    {
        $customer = Customer::where('user_id', Auth::guard('customer')->id())->first();
        
        if (!$customer || $order->customer_id !== $customer->id) {
            abort(403, 'Unauthorized');
        }
        
        // Check if user just completed this order (prevent direct URL access)
        $sessionKey = 'order_completed_' . $order->id;
        if (!session()->has($sessionKey)) {
            return redirect()->route('customer.orders')
                ->with('error', 'Order confirmation page is only accessible immediately after placing an order.');
        }
        
        // Remove the session flag after successful access (one-time use)
        session()->forget($sessionKey);
        
        $order->load(['items', 'shippingAddress']);
        
        return view('checkout.success', compact('order'));
    }
}