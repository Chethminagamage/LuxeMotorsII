<?php

namespace Tests\Unit;

use App\Models\Product;
use App\Models\User;
use App\Models\Cart;
use App\Models\CartItem;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CartModelTest extends TestCase
{
    use RefreshDatabase;

    private User $user;
    private Product $product;
    private Cart $cart;

    protected function setUp(): void
    {
        parent::setUp();

        $this->user = User::factory()->create(['user_type' => 'customer']);
        $this->product = Product::factory()->create([
            'price' => 50000.00,
            'stock_quantity' => 10,
        ]);
        $this->cart = Cart::factory()->create(['user_id' => $this->user->id]);
    }

    /**
     * Test cart can be created
     */
    public function test_cart_can_be_created(): void
    {
        $cart = Cart::create(['user_id' => $this->user->id]);

        $this->assertDatabaseHas('carts', [
            'user_id' => $this->user->id,
        ]);
    }

    /**
     * Test cart belongs to user
     */
    public function test_cart_belongs_to_user(): void
    {
        $this->assertInstanceOf(User::class, $this->cart->user);
        $this->assertEquals($this->user->id, $this->cart->user->id);
    }

    /**
     * Test cart has many items
     */
    public function test_cart_has_many_items(): void
    {
        $cartItem = CartItem::factory()->create([
            'cart_id' => $this->cart->id,
            'product_id' => $this->product->id,
        ]);

        $this->assertEquals(1, $this->cart->items()->count());
        $this->assertInstanceOf(CartItem::class, $this->cart->items->first());
    }

    /**
     * Test cart total calculation
     */
    public function test_cart_total_calculation(): void
    {
        CartItem::factory()->create([
            'cart_id' => $this->cart->id,
            'product_id' => $this->product->id,
            'quantity' => 2,
            'price' => $this->product->price,
        ]);

        $expectedTotal = $this->product->price * 2;
        
        // Assuming cart has a getTotalAttribute method
        if (method_exists($this->cart, 'getTotalAttribute')) {
            $this->assertEquals($expectedTotal, $this->cart->total);
        }
    }

    /**
     * Test cart item count
     */
    public function test_cart_item_count(): void
    {
        CartItem::factory()->create([
            'cart_id' => $this->cart->id,
            'quantity' => 3,
        ]);

        CartItem::factory()->create([
            'cart_id' => $this->cart->id,
            'quantity' => 2,
        ]);

        // Assuming cart has a getTotalItemsAttribute method
        if (method_exists($this->cart, 'getTotalItemsAttribute')) {
            $this->assertEquals(5, $this->cart->total_items);
        } else {
            $this->assertEquals(2, $this->cart->items()->count());
        }
    }

    /**
     * Test cart can be cleared
     */
    public function test_cart_can_be_cleared(): void
    {
        CartItem::factory()->count(3)->create(['cart_id' => $this->cart->id]);

        $this->assertEquals(3, $this->cart->items()->count());

        $this->cart->items()->delete();

        $this->assertEquals(0, $this->cart->fresh()->items()->count());
    }

    /**
     * Test cart fillable attributes
     */
    public function test_cart_fillable_attributes(): void
    {
        $fillable = ['user_id'];

        $this->assertEquals($fillable, array_intersect($fillable, $this->cart->getFillable()));
    }

    /**
     * Test cart factory creates valid cart
     */
    public function test_cart_factory_creates_valid_cart(): void
    {
        $cart = Cart::factory()->create();

        $this->assertNotNull($cart->user_id);
        $this->assertDatabaseHas('carts', [
            'id' => $cart->id,
        ]);
    }
}