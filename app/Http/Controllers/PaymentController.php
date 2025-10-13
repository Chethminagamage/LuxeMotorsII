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
use App\Models\Payment;
use MongoDB\BSON\ObjectId;

class PaymentController extends Controller
{
    /**
     * Display the payment page
     */
    public function index()
    {
        $user = Auth::guard('customer')->user();
        if (!$user) {
            return redirect()->route('login')->with('error', 'Please login to continue');
        }
        
        // Check if we have checkout data in session
        $checkoutData = session('checkout_data');
        if (!$checkoutData) {
            return redirect()->route('checkout.index')->with('error', 'Please complete checkout first');
        }
        
        return view('checkout.payment');
    }
    
    /**
     * Process the payment and create order
     */
    public function process(Request $request)
    {
        // Validate payment input (minimal validation for demo)
        $request->validate([
            'payment_method' => 'required',
            'card_holder_name' => 'required|string',
            'card_number' => 'required|string',
            'expiry_date' => 'required|string',
            'cvv' => 'required|string',
        ]);
        
        // Handle checkbox - if not present, it means unchecked
        $sameAsShipping = $request->has('same_as_shipping') ? true : false;
        
        $user = Auth::guard('customer')->user();
        $customer = Customer::where('user_id', $user->id)->first();
        
        if (!$customer) {
            return back()->with('error', 'Customer not found')->withInput();
        }
        
        // Get checkout data from session
        $checkoutData = session('checkout_data');
        if (!$checkoutData) {
            return redirect()->route('checkout.index')->with('error', 'Checkout session expired');
        }
        
        // Get cart
        $cart = Cart::with('items')->where('customer_id', $customer->id)->first();
        if (!$cart || $cart->items->count() === 0) {
            return redirect()->route('cart.index')->with('error', 'Cart is empty');
        }
        
        try {
            DB::beginTransaction();
            
            // 1. Create shipping address from session data
            $address = new Address();
            $address->customer_id = $customer->id;
            $address->address_line_1 = $checkoutData['address_line_1'];
            $address->address_line_2 = $checkoutData['address_line_2'] ?? null;
            $address->city = $checkoutData['city'];
            $address->country = $checkoutData['country'];
            $address->save();
            
            // 2. Process payment validation (simulate payment gateway)
            $paymentResult = $this->validatePayment($request);
            if (!$paymentResult['success']) {
                throw new \Exception($paymentResult['message']);
            }
            
            // 3. Calculate totals using session data
            $subtotal = $checkoutData['subtotal'];
            $tax = $checkoutData['tax'];
            $shipping = $checkoutData['shipping'];
            $total = $checkoutData['total'];
            
            // 4. Create order
            $order = new Order();
            $order->customer_id = $customer->id;
            $order->order_date = now();
            $order->total = $total;
            $order->subtotal = $subtotal;
            $order->tax_amount = $tax;
            $order->shipping_amount = $shipping;
            $order->shipping_address_id = $address->id;
            $order->status = 'pending';
            $order->email = $checkoutData['email'];
            $order->phone = $checkoutData['phone'] ?? null;
            $order->special_instructions = $checkoutData['special_instructions'] ?? null;
            $order->save();
            
            // 5. Create order items using session data
            foreach ($checkoutData['items'] as $itemData) {
                $orderItem = new OrderItem();
                $orderItem->order_id = $order->id;
                $orderItem->product_id = $itemData['product_id'];
                $orderItem->qty = $itemData['quantity'];
                $orderItem->unit_price = $itemData['price'];
                $orderItem->subtotal = $itemData['total'];
                
                // Create product snapshot
                $snapshot = [
                    'brand' => $itemData['brand'] ?? '',
                    'model' => $itemData['model'] ?? '',
                    'year' => $itemData['year'] ?? '',
                    'price' => $itemData['price'],
                    'main_image' => $itemData['image'] ?? null,
                ];
                $orderItem->product_snapshot = json_encode($snapshot);
                $orderItem->save();
            }
            
            // 6. Create payment record
            $payment = new Payment();
            $payment->order_id = $order->id;
            $payment->amount = $total * 100; // Store in cents
            $payment->method = $request->payment_method;
            $payment->save();
            
            // 7. Clear cart
            $cart->items()->delete();
            
            // 8. Clear checkout session data
            session()->forget('checkout_data');
            
            DB::commit();
            
            // Set session flag to allow access to success page
            session(['order_completed_' . $order->id => true]);
            
            return redirect()->route('checkout.success', $order->id)
                ->with('success', 'Payment processed successfully! Your order has been placed.');
                
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Payment processing failed: ' . $e->getMessage());
            Log::error('Payment error trace: ' . $e->getTraceAsString());
            Log::error('Payment request data: ' . json_encode($request->except(['card_number', 'cvv'])));
            
            return back()->with('error', 'Payment processing failed. ' . $e->getMessage())
                ->withInput($request->except(['card_number', 'cvv']));
        }
    }
    
    /**
     * Validate payment (always approve for demo)
     */
    private function validatePayment(Request $request)
    {
        // Always approve payment for demo purposes
        return [
            'success' => true, 
            'message' => 'Payment approved',
            'transaction_id' => 'TXN_' . time() . '_' . rand(1000, 9999)
        ];
    }
    

}