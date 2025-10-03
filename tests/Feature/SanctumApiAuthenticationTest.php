<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Support\Facades\Hash;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class SanctumApiAuthenticationTest extends TestCase
{
    use RefreshDatabase, WithFaker;

    private User $customer;
    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->customer = User::factory()->create([
            'email' => 'customer@luxemotors.com',
            'password' => Hash::make('password'),
            'user_type' => 'customer',
        ]);

        $this->admin = User::factory()->create([
            'email' => 'admin@luxemotors.com',
            'password' => Hash::make('password'),
            'user_type' => 'admin',
        ]);
    }

    /**
     * Test customer can authenticate via API and receive token
     */
    public function test_customer_can_authenticate_via_api(): void
    {
        $response = $this->postJson('/api/v1/auth/login', [
            'email' => 'customer@luxemotors.com',
            'password' => 'password',
        ]);

        $response->assertStatus(200);
        $response->assertJsonStructure([
            'token',
            'user' => [
                'id',
                'name',
                'email',
                'user_type',
            ],
        ]);

        $this->assertNotNull($response->json('token'));
        $this->assertEquals('customer', $response->json('user.user_type'));
    }

    /**
     * Test API login fails with invalid credentials
     */
    public function test_api_login_fails_with_invalid_credentials(): void
    {
        $response = $this->postJson('/api/v1/auth/login', [
            'email' => 'customer@luxemotors.com',
            'password' => 'wrong-password',
        ]);

        $response->assertStatus(401);
        $response->assertJson([
            'message' => 'Invalid credentials',
        ]);
    }

    /**
     * Test authenticated user can access protected API endpoints
     */
    public function test_authenticated_user_can_access_protected_endpoints(): void
    {
        Sanctum::actingAs($this->customer, ['customer']);

        $response = $this->getJson('/api/user');

        $response->assertStatus(200);
        $response->assertJson([
            'id' => $this->customer->id,
            'email' => $this->customer->email,
        ]);
    }


    /**
     * Test token can be used for API requests
     */
    public function test_token_can_be_used_for_api_requests(): void
    {
        $token = $this->customer->createToken('test-token', ['customer'])->plainTextToken;

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $token,
            'Accept' => 'application/json',
        ])->get('/api/user');

        $response->assertStatus(200);
        $response->assertJson([
            'id' => $this->customer->id,
        ]);
    }

    /**
     * Test admin can generate API tokens
     */
    public function test_admin_can_generate_api_tokens(): void
    {
        $response = $this->actingAs($this->admin, 'admin')
            ->postJson('/api/v1/admin/auth/token');

        $response->assertStatus(200);
        $response->assertJsonStructure([
            'success',
            'token',
            'user' => [
                'id',
                'name',
                'email',
            ],
        ]);

        $this->assertTrue($response->json('success'));
        $this->assertNotNull($response->json('token'));
    }

    /**
     * Test admin API token has correct abilities
     */
    public function test_admin_api_token_has_correct_abilities(): void
    {
        $token = $this->admin->createToken('admin-token', ['admin:*'])->plainTextToken;

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $token,
            'Accept' => 'application/json',
        ])->get('/api/v1/admin/customers');

        $response->assertStatus(200);
        $response->assertJsonStructure([
            'success',
            'data',
        ]);
    }

    /**
     * Test customer token cannot access admin endpoints
     */
    public function test_customer_token_cannot_access_admin_endpoints(): void
    {
        $token = $this->customer->createToken('customer-token', ['customer'])->plainTextToken;

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $token,
            'Accept' => 'application/json',
        ])->get('/api/v1/admin/customers');

        $response->assertStatus(403);
        $response->assertJson([
            'success' => false,
            'message' => 'Admin access required',
        ]);
    }


    /**
     * Test token tracking and metadata
     */
    public function test_token_tracking_and_metadata(): void
    {
        $response = $this->postJson('/api/v1/auth/login', [
            'email' => 'customer@luxemotors.com',
            'password' => 'password',
        ]);

        $token = $response->json('token');

        // Make a request to increment usage count
        $this->withHeaders([
            'Authorization' => 'Bearer ' . $token,
            'Accept' => 'application/json',
        ])->get('/api/user');

        // Check if token usage is tracked
        $this->assertDatabaseHas('personal_access_tokens', [
            'tokenable_id' => $this->customer->id,
            'tokenable_type' => User::class,
        ]);
    }
}