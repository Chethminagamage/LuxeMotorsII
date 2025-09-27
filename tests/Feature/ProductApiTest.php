<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Product;
use App\Models\Admin;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class ProductApiTest extends TestCase
{
    use RefreshDatabase, WithFaker;

    protected $user;

    protected function setUp(): void
    {
        parent::setUp();
        
        // Create a test user
        $this->user = User::factory()->create();
    }

    /** @test */
    public function it_can_list_products()
    {
        // Create some products
        Product::factory()->count(3)->create();

        $response = $this->actingAs($this->user)
                         ->getJson('/api/v1/products');

        $response->assertStatus(200)
                ->assertJsonStructure([
                    'success',
                    'message',
                    'data'
                ])
                ->assertJson([
                    'success' => true,
                    'message' => 'Products retrieved successfully'
                ]);
    }

    /** @test */
    public function it_can_show_a_single_product()
    {
        $product = Product::factory()->create();

        $response = $this->actingAs($this->user)
                         ->getJson("/api/v1/products/{$product->id}");

        $response->assertStatus(200)
                ->assertJsonFragment([
                    'success' => true,
                    'message' => 'Product retrieved successfully'
                ])
                ->assertJsonPath('data.id', $product->id);
    }

    /** @test */
    public function it_can_create_a_product_when_authenticated()
    {
        $productData = [
            'brand' => 'Toyota',
            'model' => 'Camry',
            'year' => 2023,
            'price' => 25000,
            'odometer_km' => 0
        ];

        $response = $this->actingAs($this->user)
                         ->postJson('/api/v1/products', $productData);

        $response->assertStatus(201)
                ->assertJsonFragment([
                    'success' => true,
                    'message' => 'Product created successfully'
                ]);

        $this->assertDatabaseHas('products', $productData);
    }

    /** @test */
    public function it_requires_authentication_to_create_product()
    {
        $productData = [
            'brand' => 'Toyota',
            'model' => 'Camry',
            'year' => 2023,
            'price' => 25000
        ];

        $response = $this->postJson('/api/v1/products', $productData);

        $response->assertStatus(401);
    }

    /** @test */
    public function it_validates_product_data()
    {
        $response = $this->actingAs($this->user)
                         ->postJson('/api/v1/products', []);

        $response->assertStatus(422)
                ->assertJsonValidationErrors(['brand', 'model', 'year', 'price']);
    }

    /** @test */
    public function it_can_update_a_product()
    {
        $product = Product::factory()->create();
        $updateData = ['brand' => 'Updated Brand'];

        $response = $this->actingAs($this->user)
                         ->putJson("/api/v1/products/{$product->id}", $updateData);

        $response->assertStatus(200)
                ->assertJsonFragment([
                    'success' => true,
                    'message' => 'Product updated successfully'
                ]);

        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'brand' => 'Updated Brand'
        ]);
    }

    /** @test */
    public function it_can_delete_a_product()
    {
        $product = Product::factory()->create();

        $response = $this->actingAs($this->user)
                         ->deleteJson("/api/v1/products/{$product->id}");

        $response->assertStatus(200)
                ->assertJsonFragment([
                    'success' => true,
                    'message' => 'Product deleted successfully'
                ]);

        $this->assertDatabaseMissing('products', ['id' => $product->id]);
    }

    /** @test */
    public function it_returns_404_for_non_existent_product()
    {
        $response = $this->actingAs($this->user)
                         ->getJson('/api/v1/products/999');

        $response->assertStatus(404);
    }
}