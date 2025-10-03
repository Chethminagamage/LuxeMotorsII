<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Product;
use App\Models\Wishlist;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class WishlistFunctionalityTest extends TestCase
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
            'name' => 'Audi A8',
            'price' => 95000.00,
            'stock_quantity' => 3,
        ]);
    }

    /**
     * Test authenticated customer can view wishlist page
     */
    public function test_authenticated_customer_can_view_wishlist(): void
    {
        $response = $this->actingAs($this->customer, 'customer')->get('/wishlist');
        
        $response->assertStatus(200);
        $response->assertViewIs('wishlist.index');
    }

    /**
     * Test unauthenticated user cannot access wishlist
     */
    public function test_unauthenticated_user_cannot_access_wishlist(): void
    {
        $response = $this->get('/wishlist');
        
        $response->assertRedirect('/login');
    }

    /**
     * Test customer can add product to wishlist
     */
    public function test_customer_can_add_product_to_wishlist(): void
    {
        $token = $this->customer->createToken('test-token')->plainTextToken;

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $token,
            'Accept' => 'application/json',
        ])->post('/api/v1/wishlist/items', [
            'product_id' => $this->product->id,
        ]);

        $response->assertStatus(201);
        $response->assertJson([
            'success' => true,
            'message' => 'Item added to wishlist successfully',
        ]);

        $this->assertDatabaseHas('wishlist_items', [
            'product_id' => $this->product->id,
        ]);
    }

    /**
     * Test customer cannot add same product twice to wishlist
     */
    public function test_customer_cannot_add_same_product_twice_to_wishlist(): void
    {
        $wishlist = Wishlist::firstOrCreate(['user_id' => $this->customer->id]);
        $wishlist->items()->create([
            'product_id' => $this->product->id,
        ]);

        $token = $this->customer->createToken('test-token')->plainTextToken;

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $token,
            'Accept' => 'application/json',
        ])->post('/api/v1/wishlist/items', [
            'product_id' => $this->product->id,
        ]);

        $response->assertStatus(422);
        $response->assertJson([
            'success' => false,
            'message' => 'Item already exists in wishlist',
        ]);
    }

    /**
     * Test customer can remove item from wishlist
     */
    public function test_customer_can_remove_item_from_wishlist(): void
    {
        $wishlist = Wishlist::firstOrCreate(['user_id' => $this->customer->id]);
        $wishlistItem = $wishlist->items()->create([
            'product_id' => $this->product->id,
        ]);

        $response = $this->actingAs($this->customer, 'customer')
            ->delete("/wishlist/items/{$wishlistItem->id}");

        $response->assertRedirect('/wishlist');
        $response->assertSessionHas('success');

        $this->assertDatabaseMissing('wishlist_items', [
            'id' => $wishlistItem->id,
        ]);
    }

    /**
     * Test customer can move item from wishlist to cart
     */
    public function test_customer_can_move_item_from_wishlist_to_cart(): void
    {
        $wishlist = Wishlist::firstOrCreate(['user_id' => $this->customer->id]);
        $wishlistItem = $wishlist->items()->create([
            'product_id' => $this->product->id,
        ]);

        $response = $this->actingAs($this->customer, 'customer')
            ->post("/wishlist/{$wishlistItem->id}/move-to-cart", [
                'quantity' => 1,
            ]);

        $response->assertRedirect('/wishlist');
        $response->assertSessionHas('success');

        // Item should be removed from wishlist
        $this->assertDatabaseMissing('wishlist_items', [
            'id' => $wishlistItem->id,
        ]);

        // Item should be added to cart
        $this->assertDatabaseHas('cart_items', [
            'product_id' => $this->product->id,
            'quantity' => 1,
        ]);
    }

    /**
     * Test customer can check if product is in wishlist via API
     */
    public function test_customer_can_check_if_product_is_in_wishlist(): void
    {
        $wishlist = Wishlist::firstOrCreate(['user_id' => $this->customer->id]);
        $wishlist->items()->create([
            'product_id' => $this->product->id,
        ]);

        $token = $this->customer->createToken('test-token')->plainTextToken;

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $token,
            'Accept' => 'application/json',
        ])->get("/api/v1/wishlist/check/{$this->product->id}");

        $response->assertStatus(200);
        $response->assertJson([
            'success' => true,
            'in_wishlist' => true,
        ]);
    }

    /**
     * Test customer can clear entire wishlist
     */
    public function test_customer_can_clear_entire_wishlist(): void
    {
        $wishlist = Wishlist::firstOrCreate(['user_id' => $this->customer->id]);
        
        // Add multiple items to wishlist
        $wishlist->items()->create(['product_id' => $this->product->id]);
        
        $product2 = Product::factory()->create();
        $wishlist->items()->create(['product_id' => $product2->id]);

        $token = $this->customer->createToken('test-token')->plainTextToken;

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $token,
            'Accept' => 'application/json',
        ])->delete('/api/v1/wishlist');

        $response->assertStatus(200);
        $response->assertJson([
            'success' => true,
            'message' => 'Wishlist cleared successfully',
        ]);

        $this->assertEquals(0, $wishlist->fresh()->items()->count());
    }

    /**
     * Test wishlist displays correct product information
     */
    public function test_wishlist_displays_correct_product_information(): void
    {
        $wishlist = Wishlist::firstOrCreate(['user_id' => $this->customer->id]);
        $wishlist->items()->create([
            'product_id' => $this->product->id,
        ]);

        $response = $this->actingAs($this->customer, 'customer')->get('/wishlist');
        
        $response->assertStatus(200);
        $response->assertSee($this->product->name);
        $response->assertSee(number_format($this->product->price, 2));
    }

    /**
     * Test customer can only access their own wishlist
     */
    public function test_customer_can_only_access_their_own_wishlist(): void
    {
        $otherCustomer = User::factory()->create(['user_type' => 'customer']);
        
        $myWishlist = Wishlist::firstOrCreate(['user_id' => $this->customer->id]);
        $myWishlist->items()->create(['product_id' => $this->product->id]);

        $otherWishlist = Wishlist::firstOrCreate(['user_id' => $otherCustomer->id]);
        $otherProduct = Product::factory()->create(['name' => 'Other Customer Product']);
        $otherWishlist->items()->create(['product_id' => $otherProduct->id]);

        $response = $this->actingAs($this->customer, 'customer')->get('/wishlist');
        
        $response->assertStatus(200);
        $response->assertSee($this->product->name);
        $response->assertDontSee('Other Customer Product');
    }

    /**
     * Test wishlist API returns correct structure
     */
    public function test_wishlist_api_returns_correct_structure(): void
    {
        $wishlist = Wishlist::firstOrCreate(['user_id' => $this->customer->id]);
        $wishlist->items()->create([
            'product_id' => $this->product->id,
        ]);

        $token = $this->customer->createToken('test-token')->plainTextToken;

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $token,
            'Accept' => 'application/json',
        ])->get('/api/v1/wishlist');

        $response->assertStatus(200);
        $response->assertJsonStructure([
            'success',
            'data' => [
                'wishlist' => [
                    'id',
                    'user_id',
                    'items' => [
                        '*' => [
                            'id',
                            'product_id',
                            'product' => [
                                'id',
                                'name',
                                'price',
                            ],
                        ],
                    ],
                ],
            ],
        ]);
    }
}