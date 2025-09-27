<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Customer;
use App\Models\Cart;
use App\Models\Product;
use App\Models\CartItem;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CartApiTest extends TestCase
{
    use RefreshDatabase;

    protected $user;
    protected $customer;

    protected function setUp(): void
    {
        parent::setUp();
        
        $this->user = User::factory()->create();
        $this->customer = Customer::factory()->create(['user_id' => $this->user->id]);
    }

    /** @test */
    public function it_can_show_user_cart()
    {
        $response = $this->actingAs($this->user)
                         ->getJson('/api/v1/cart');

        $response->assertStatus(200)
                ->assertJsonStructure([
                    'success',
                    'message',
                    'data' => [
                        'id',
                        'items',
                        'total_items',
                        'total_price'
                    ]
                ]);
    }

    /** @test */
    public function it_can_add_item_to_cart()
    {
        $product = Product::factory()->create(['price' => 10000]);

        $response = $this->actingAs($this->user)
                         ->postJson('/api/v1/cart/items', [
                             'product_id' => $product->id,
                             'quantity' => 2
                         ]);

        $response->assertStatus(201)
                ->assertJsonFragment([
                    'success' => true,
                    'message' => 'Item added to cart successfully'
                ]);

        $this->assertDatabaseHas('cart_items', [
            'product_id' => $product->id,
            'quantity' => 2
        ]);
    }

    /** @test */
    public function it_validates_cart_item_data()
    {
        $response = $this->actingAs($this->user)
                         ->postJson('/api/v1/cart/items', []);

        $response->assertStatus(422)
                ->assertJsonValidationErrors(['product_id', 'quantity']);
    }

    /** @test */
    public function it_can_update_cart_item_quantity()
    {
        $product = Product::factory()->create();
        $cart = Cart::factory()->create(['customer_id' => $this->customer->id]);
        $cartItem = CartItem::factory()->create([
            'cart_id' => $cart->id,
            'product_id' => $product->id,
            'quantity' => 1
        ]);

        $response = $this->actingAs($this->user)
                         ->putJson("/api/v1/cart/items/{$cartItem->id}", [
                             'quantity' => 3
                         ]);

        $response->assertStatus(200);
        
        $this->assertDatabaseHas('cart_items', [
            'id' => $cartItem->id,
            'quantity' => 3
        ]);
    }

    /** @test */
    public function it_can_remove_item_from_cart()
    {
        $product = Product::factory()->create();
        $cart = Cart::factory()->create(['customer_id' => $this->customer->id]);
        $cartItem = CartItem::factory()->create([
            'cart_id' => $cart->id,
            'product_id' => $product->id
        ]);

        $response = $this->actingAs($this->user)
                         ->deleteJson("/api/v1/cart/items/{$cartItem->id}");

        $response->assertStatus(200);
        
        $this->assertDatabaseMissing('cart_items', ['id' => $cartItem->id]);
    }
}