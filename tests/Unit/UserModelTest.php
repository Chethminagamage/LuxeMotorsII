<?php

namespace Tests\Unit;

use App\Models\User;
use App\Models\Product;
use App\Models\Cart;
use App\Models\Order;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UserModelTest extends TestCase
{
    use RefreshDatabase;

    private User $user;

    protected function setUp(): void
    {
        parent::setUp();

        $this->user = User::factory()->create([
            'user_type' => 'customer',
            'failed_login_attempts' => 0,
            'locked_until' => null,
        ]);
    }

    /**
     * Test user can be created successfully
     */
    public function test_user_can_be_created(): void
    {
        $user = User::create([
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => bcrypt('password'),
            'user_type' => 'customer',
        ]);

        $this->assertDatabaseHas('users', [
            'email' => 'test@example.com',
            'user_type' => 'customer',
        ]);
    }

    /**
     * Test user is not locked by default
     */
    public function test_user_is_not_locked_by_default(): void
    {
        $this->assertFalse($this->user->isLocked());
        $this->assertEquals(0, $this->user->failed_login_attempts);
        $this->assertNull($this->user->locked_until);
    }

    /**
     * Test increment failed attempts increases counter
     */
    public function test_increment_failed_attempts_increases_counter(): void
    {
        $result = $this->user->incrementFailedAttempts();

        $this->assertEquals(1, $this->user->failed_login_attempts);
        $this->assertEquals(1, $result['attempts']);
        $this->assertFalse($result['locked']);
    }

    /**
     * Test account locks after 3 failed attempts
     */
    public function test_account_locks_after_three_failed_attempts(): void
    {
        // Make 2 attempts first
        $this->user->incrementFailedAttempts();
        $this->user->incrementFailedAttempts();

        // Third attempt should lock the account
        $result = $this->user->incrementFailedAttempts();

        $this->assertTrue($result['locked']);
        $this->assertTrue($this->user->isLocked());
        $this->assertNotNull($this->user->locked_until);
        $this->assertStringContainsString('locked', $result['message']);
    }

    /**
     * Test warning message at 2 failed attempts
     */
    public function test_warning_message_at_two_failed_attempts(): void
    {
        $this->user->incrementFailedAttempts();
        $result = $this->user->incrementFailedAttempts();

        $this->assertStringContainsString('Warning', $result['message']);
        $this->assertStringContainsString('one more', $result['message']);
    }

    /**
     * Test lock account method
     */
    public function test_lock_account_method(): void
    {
        $this->user->lockAccount();

        $this->assertTrue($this->user->isLocked());
        $this->assertNotNull($this->user->locked_until);
        $this->assertTrue($this->user->locked_until->isFuture());
    }

    /**
     * Test reset failed attempts method
     */
    public function test_reset_failed_attempts_method(): void
    {
        $this->user->update([
            'failed_login_attempts' => 2,
            'locked_until' => now()->addMinutes(15),
        ]);

        $this->user->resetFailedAttempts();

        $this->assertEquals(0, $this->user->failed_login_attempts);
        $this->assertNull($this->user->locked_until);
        $this->assertFalse($this->user->isLocked());
    }

    /**
     * Test lock time remaining method
     */
    public function test_lock_time_remaining_method(): void
    {
        $this->assertEquals(0, $this->user->lockTimeRemaining());

        $this->user->lockAccount();
        
        $remaining = $this->user->lockTimeRemaining();
        $this->assertGreaterThan(0, $remaining);
        $this->assertLessThanOrEqual(15, $remaining);
    }

    /**
     * Test user has API tokens trait
     */
    public function test_user_has_api_tokens_trait(): void
    {
        $token = $this->user->createToken('test-token');
        
        $this->assertNotNull($token);
        $this->assertNotNull($token->plainTextToken);
        $this->assertEquals(1, $this->user->tokens()->count());
    }

    /**
     * Test user can create tokens with abilities
     */
    public function test_user_can_create_tokens_with_abilities(): void
    {
        $token = $this->user->createToken('test-token', ['customer']);
        
        $this->assertContains('customer', $token->accessToken->abilities);
    }

    /**
     * Test user relationships
     */
    public function test_user_relationships(): void
    {
        // Test cart relationship
        $cart = Cart::factory()->create(['user_id' => $this->user->id]);
        $this->assertInstanceOf(Cart::class, $this->user->cart);

        // Test orders relationship
        $order = Order::factory()->create(['user_id' => $this->user->id]);
        $this->assertEquals(1, $this->user->orders()->count());
    }

    /**
     * Test user fillable attributes
     */
    public function test_user_fillable_attributes(): void
    {
        $fillable = [
            'name',
            'email',
            'password',
            'user_type',
            'avatar',
            'failed_login_attempts',
            'locked_until',
        ];

        $this->assertEquals($fillable, array_intersect($fillable, $this->user->getFillable()));
    }

    /**
     * Test user hidden attributes
     */
    public function test_user_hidden_attributes(): void
    {
        $userArray = $this->user->toArray();
        
        $this->assertArrayNotHasKey('password', $userArray);
        $this->assertArrayNotHasKey('remember_token', $userArray);
        $this->assertArrayNotHasKey('two_factor_secret', $userArray);
        $this->assertArrayNotHasKey('two_factor_recovery_codes', $userArray);
    }

    /**
     * Test user casts
     */
    public function test_user_casts(): void
    {
        $this->user->update(['locked_until' => now()->addMinutes(15)]);
        $this->user->refresh();

        $this->assertInstanceOf(\Carbon\Carbon::class, $this->user->locked_until);
        $this->assertInstanceOf(\Carbon\Carbon::class, $this->user->email_verified_at);
    }

    /**
     * Test user factory creates valid user
     */
    public function test_user_factory_creates_valid_user(): void
    {
        $user = User::factory()->create();

        $this->assertNotNull($user->name);
        $this->assertNotNull($user->email);
        $this->assertNotNull($user->password);
        $this->assertContains($user->user_type, ['customer', 'admin']);
    }

    /**
     * Test admin user factory
     */
    public function test_admin_user_factory(): void
    {
        $admin = User::factory()->admin()->create();

        $this->assertEquals('admin', $admin->user_type);
    }

    /**
     * Test customer user factory
     */
    public function test_customer_user_factory(): void
    {
        $customer = User::factory()->customer()->create();

        $this->assertEquals('customer', $customer->user_type);
    }
}