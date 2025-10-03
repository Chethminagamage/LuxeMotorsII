<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Cart;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class CartFunctionalityTest extends TestCase
{
    use RefreshDatabase, WithFaker;

    private User $customer;
    private Product $product;

    protected function setUp(): void
    {
        parent::setUp();

        $this->customer = User::factory()->create([
            'user_type' => 'customer',
        ]);

        $this->product = Product::factory()->create([
            'name' => 'BMW X5',
            'price' => 75000.00,
            'stock_quantity' => 10,
        ]);
    }

    /**
     * Test authenticated customer can view cart page
     */
    public function test_authenticated_customer_can_view_cart(): void
    {
        $response = $this->actingAs($this->customer, 'customer')->get('/cart');
        
        $response->assertStatus(200);
        $response->assertViewIs('cart.index');
    }

    /**
     * Test unauthenticated user cannot access cart
     */
    public function test_unauthenticated_user_cannot_access_cart(): void
    {
        $response = $this->get('/cart');
        
        $response->assertRedirect('/login');
    }

    /**
     * Test customer can add product to cart via API
     */
    public function test_customer_can_add_product_to_cart(): void
    {
        $token = $this->customer->createToken('test-token')->plainTextToken;

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $token,
            'Accept' => 'application/json',
        ])->post('/api/v1/cart/items', [
            'product_id' => $this->product->id,
            'quantity' => 2,
        ]);

        $response->assertStatus(201);
        $response->assertJson([
            'success' => true,
            'message' => 'Item added to cart successfully',
        ]);

        $this->assertDatabaseHas('cart_items', [
            'product_id' => $this->product->id,
            'quantity' => 2,
        ]);
    }

    /**
     * Test customer can update cart item quantity
     */
    public function test_customer_can_update_cart_item_quantity(): void
    {
        // First add item to cart
        $cart = Cart::firstOrCreate(['user_id' => $this->customer->id]);
        $cartItem = $cart->items()->create([
            'product_id' => $this->product->id,
            'quantity' => 1,
            'price' => $this->product->price,
        ]);

        $response = $this->actingAs($this->customer, 'customer')
            ->patch("/cart/items/{$cartItem->id}", [
                'quantity' => 3,
            ]);

        $response->assertRedirect('/cart');
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('cart_items', [
            'id' => $cartItem->id,
            'quantity' => 3,
        ]);
    }

    /**
     * Test customer can remove item from cart
     */
    public function test_customer_can_remove_item_from_cart(): void
    {
        $cart = Cart::firstOrCreate(['user_id' => $this->customer->id]);
        $cartItem = $cart->items()->create([
            'product_id' => $this->product->id,
            'quantity' => 1,
            'price' => $this->product->price,
        ]);

        $response = $this->actingAs($this->customer, 'customer')
            ->delete("/cart/items/{$cartItem->id}");

        $response->assertRedirect('/cart');
        $response->assertSessionHas('success');

        $this->assertDatabaseMissing('cart_items', [
            'id' => $cartItem->id,
        ]);
    }

    /**
     * Test customer can clear entire cart
     */
    public function test_customer_can_clear_cart(): void
    {
        $cart = Cart::firstOrCreate(['user_id' => $this->customer->id]);
        
        // Add multiple items
        $cart->items()->create([
            'product_id' => $this->product->id,
            'quantity' => 1,
            'price' => $this->product->price,
        ]);

        $product2 = Product::factory()->create();
        $cart->items()->create([
            'product_id' => $product2->id,
            'quantity' => 2,
            'price' => $product2->price,
        ]);

        $response = $this->actingAs($this->customer, 'customer')
            ->delete('/cart');

        $response->assertRedirect('/cart');
        $response->assertSessionHas('success');

        $this->assertEquals(0, $cart->fresh()->items()->count());
    }

    /**
     * Test cart API returns correct summary
     */
    public function test_cart_api_returns_correct_summary(): void
    {
        $cart = Cart::firstOrCreate(['user_id' => $this->customer->id]);
        $cart->items()->create([
            'product_id' => $this->product->id,
            'quantity' => 2,
            'price' => $this->product->price,
        ]);

        $token = $this->customer->createToken('test-token')->plainTextToken;

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $token,
            'Accept' => 'application/json',
        ])->get('/api/v1/cart/summary');

        $response->assertStatus(200);
        $response->assertJson([
            'success' => true,
            'data' => [
                'total_items' => 2,
                'total_amount' => $this->product->price * 2,
            ],
        ]);
    }

    /**
     * Test cannot add product with insufficient stock
     */
    public function test_cannot_add_product_with_insufficient_stock(): void
    {
        $this->product->update(['stock_quantity' => 1]);

        $token = $this->customer->createToken('test-token')->plainTextToken;

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $token,
            'Accept' => 'application/json',
        ])->post('/api/v1/cart/items', [
            'product_id' => $this->product->id,
            'quantity' => 5, // More than available stock
        ]);

        $response->assertStatus(422);
        $response->assertJsonValidationErrors(['quantity']);
    }
}