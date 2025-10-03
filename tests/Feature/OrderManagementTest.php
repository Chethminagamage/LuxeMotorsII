<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Order;
use App\Models\Product;
use App\Models\Cart;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class OrderManagementTest extends TestCase
{
    use RefreshDatabase, WithFaker;

    private User $customer;
    private User $admin;
    private Product $product;

    protected function setUp(): void
    {
        parent::setUp();

        $this->customer = User::factory()->create([
            'user_type' => 'customer',
        ]);

        $this->admin = User::factory()->create([
            'user_type' => 'admin',
        ]);

        $this->product = Product::factory()->create([
            'name' => 'Mercedes S-Class',
            'price' => 125000.00,
            'stock_quantity' => 5,
        ]);
    }

    /**
     * Test customer can view checkout page with items in cart
     */
    public function test_customer_can_view_checkout_page(): void
    {
        // Add item to cart first
        $cart = Cart::firstOrCreate(['user_id' => $this->customer->id]);
        $cart->items()->create([
            'product_id' => $this->product->id,
            'quantity' => 1,
            'price' => $this->product->price,
        ]);

        $response = $this->actingAs($this->customer, 'customer')->get('/checkout');
        
        $response->assertStatus(200);
        $response->assertViewIs('checkout.index');
        $response->assertViewHas('cart');
    }

    /**
     * Test customer cannot checkout with empty cart
     */
    public function test_customer_cannot_checkout_with_empty_cart(): void
    {
        $response = $this->actingAs($this->customer, 'customer')->get('/checkout');
        
        $response->assertRedirect('/cart');
        $response->assertSessionHas('error');
    }

    /**
     * Test customer can place order successfully
     */
    public function test_customer_can_place_order_successfully(): void
    {
        $cart = Cart::firstOrCreate(['user_id' => $this->customer->id]);
        $cart->items()->create([
            'product_id' => $this->product->id,
            'quantity' => 1,
            'price' => $this->product->price,
        ]);

        $orderData = [
            'billing_name' => $this->faker->name,
            'billing_email' => $this->faker->email,
            'billing_phone' => $this->faker->phoneNumber,
            'billing_address' => $this->faker->address,
            'billing_city' => $this->faker->city,
            'billing_state' => $this->faker->state,
            'billing_postal_code' => $this->faker->postcode,
            'billing_country' => 'United States',
            'payment_method' => 'credit_card',
        ];

        $response = $this->actingAs($this->customer, 'customer')
            ->post('/checkout', $orderData);

        $response->assertRedirect();
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('orders', [
            'user_id' => $this->customer->id,
            'billing_email' => $orderData['billing_email'],
            'status' => 'pending',
        ]);

        // Cart should be cleared after successful order
        $this->assertEquals(0, $cart->fresh()->items()->count());
    }

    /**
     * Test customer can view their orders
     */
    public function test_customer_can_view_their_orders(): void
    {
        $order = Order::factory()->create([
            'user_id' => $this->customer->id,
            'status' => 'completed',
            'total_amount' => 125000.00,
        ]);

        $response = $this->actingAs($this->customer, 'customer')->get('/my-orders');
        
        $response->assertStatus(200);
        $response->assertSee($order->order_number);
    }

    /**
     * Test customer can only see their own orders
     */
    public function test_customer_can_only_see_their_own_orders(): void
    {
        $otherCustomer = User::factory()->create(['user_type' => 'customer']);
        
        $myOrder = Order::factory()->create([
            'user_id' => $this->customer->id,
            'order_number' => 'ORD-001',
        ]);

        $otherOrder = Order::factory()->create([
            'user_id' => $otherCustomer->id,
            'order_number' => 'ORD-002',
        ]);

        $response = $this->actingAs($this->customer, 'customer')->get('/my-orders');
        
        $response->assertStatus(200);
        $response->assertSee('ORD-001');
        $response->assertDontSee('ORD-002');
    }

    /**
     * Test admin can view all orders
     */
    public function test_admin_can_view_all_orders(): void
    {
        Order::factory()->count(3)->create();

        $response = $this->actingAs($this->admin, 'admin')->get('/admin/orders');
        
        $response->assertStatus(200);
        $response->assertViewIs('livewire.admin-order-management');
    }

    /**
     * Test admin can update order status via API
     */
    public function test_admin_can_update_order_status(): void
    {
        $order = Order::factory()->create([
            'status' => 'pending',
        ]);

        $token = $this->admin->createToken('admin-token', ['admin:*'])->plainTextToken;

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $token,
            'Accept' => 'application/json',
        ])->patch("/api/v1/admin/orders/{$order->id}/status", [
            'status' => 'processing',
        ]);

        $response->assertStatus(200);
        $response->assertJson([
            'success' => true,
        ]);

        $this->assertDatabaseHas('orders', [
            'id' => $order->id,
            'status' => 'processing',
        ]);
    }

    /**
     * Test order creation sends confirmation email
     */
    public function test_order_creation_sends_confirmation_email(): void
    {
        \Mail::fake();

        $cart = Cart::firstOrCreate(['user_id' => $this->customer->id]);
        $cart->items()->create([
            'product_id' => $this->product->id,
            'quantity' => 1,
            'price' => $this->product->price,
        ]);

        $orderData = [
            'billing_name' => $this->faker->name,
            'billing_email' => $this->customer->email,
            'billing_phone' => $this->faker->phoneNumber,
            'billing_address' => $this->faker->address,
            'billing_city' => $this->faker->city,
            'billing_state' => $this->faker->state,
            'billing_postal_code' => $this->faker->postcode,
            'billing_country' => 'United States',
            'payment_method' => 'credit_card',
        ];

        $response = $this->actingAs($this->customer, 'customer')
            ->post('/checkout', $orderData);

        \Mail::assertSent(\App\Mail\OrderConfirmation::class);
    }

    /**
     * Test checkout validation requires all fields
     */
    public function test_checkout_validation_requires_all_fields(): void
    {
        $cart = Cart::firstOrCreate(['user_id' => $this->customer->id]);
        $cart->items()->create([
            'product_id' => $this->product->id,
            'quantity' => 1,
            'price' => $this->product->price,
        ]);

        $response = $this->actingAs($this->customer, 'customer')
            ->post('/checkout', []);

        $response->assertSessionHasErrors([
            'billing_name',
            'billing_email',
            'billing_phone',
            'billing_address',
        ]);
    }
}