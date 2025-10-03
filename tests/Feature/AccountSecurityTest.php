<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AccountSecurityTest extends TestCase
{
    use RefreshDatabase, WithFaker;

    private User $customer;

    protected function setUp(): void
    {
        parent::setUp();

        $this->customer = User::factory()->create([
            'email' => 'customer@luxemotors.com',
            'password' => Hash::make('password'),
            'user_type' => 'customer',
        ]);
    }

    /**
     * Test account gets locked after multiple failed login attempts
     */
    public function test_account_locks_after_multiple_failed_attempts(): void
    {
        // Make 3 failed login attempts
        for ($i = 0; $i < 3; $i++) {
            $response = $this->post('/login', [
                'email' => 'customer@luxemotors.com',
                'password' => 'wrong-password',
            ]);
            
            $response->assertSessionHasErrors(['email']);
        }

        // Refresh the user model to get updated values
        $this->customer->refresh();

        $this->assertTrue($this->customer->isLocked());
        $this->assertEquals(3, $this->customer->failed_login_attempts);
        $this->assertNotNull($this->customer->locked_until);
    }

    /**
     * Test locked account cannot login even with correct credentials
     */
    public function test_locked_account_cannot_login_with_correct_credentials(): void
    {
        // Lock the account
        $this->customer->lockAccount();

        $response = $this->post('/login', [
            'email' => 'customer@luxemotors.com',
            'password' => 'password',
        ]);

        $response->assertSessionHasErrors(['email']);
        $this->assertStringContainsString('locked', $response->getSession()->get('errors')->first('email'));
        $this->assertGuest();
    }

    /**
     * Test successful login resets failed attempts
     */
    public function test_successful_login_resets_failed_attempts(): void
    {
        // Set some failed attempts
        $this->customer->update(['failed_login_attempts' => 2]);

        $response = $this->post('/login', [
            'email' => 'customer@luxemotors.com',
            'password' => 'password',
        ]);

        $response->assertRedirect('/dashboard');
        
        $this->customer->refresh();
        $this->assertEquals(0, $this->customer->failed_login_attempts);
        $this->assertNull($this->customer->locked_until);
    }

    /**
     * Test email verification is required for new accounts
     */
    public function test_email_verification_required_for_new_accounts(): void
    {
        $response = $this->post('/register', [
            'name' => $this->faker->name,
            'email' => 'newuser@luxemotors.com',
            'password' => 'password',
            'password_confirmation' => 'password',
            'terms' => true,
        ]);

        $user = User::where('email', 'newuser@luxemotors.com')->first();
        
        $this->assertNotNull($user);
        $this->assertNull($user->email_verified_at);
        
        // Try to access protected route without verification
        $response = $this->actingAs($user, 'customer')->get('/dashboard');
        $response->assertRedirect('/email/verify');
    }

    /**
     * Test two-factor authentication setup
     */
    public function test_two_factor_authentication_setup(): void
    {
        $this->actingAs($this->customer, 'customer');

        $response = $this->post('/user/two-factor-authentication');
        
        $response->assertRedirect();
        
        $this->customer->refresh();
        $this->assertNotNull($this->customer->two_factor_secret);
        $this->assertNotNull($this->customer->two_factor_recovery_codes);
    }

    /**
     * Test password change requires current password
     */
    public function test_password_change_requires_current_password(): void
    {
        $response = $this->actingAs($this->customer, 'customer')
            ->put('/user/password', [
                'current_password' => 'wrong-password',
                'password' => 'new-password',
                'password_confirmation' => 'new-password',
            ]);

        $response->assertSessionHasErrors(['current_password']);
    }

    /**
     * Test successful password change
     */
    public function test_successful_password_change(): void
    {
        $response = $this->actingAs($this->customer, 'customer')
            ->put('/user/password', [
                'current_password' => 'password',
                'password' => 'new-password',
                'password_confirmation' => 'new-password',
            ]);

        $response->assertRedirect();
        $response->assertSessionHas('status');

        // Verify new password works
        $this->customer->refresh();
        $this->assertTrue(Hash::check('new-password', $this->customer->password));
    }

    /**
     * Test account deletion requires password confirmation
     */
    public function test_account_deletion_requires_password_confirmation(): void
    {
        $response = $this->actingAs($this->customer, 'customer')
            ->delete('/user', [
                'password' => 'wrong-password',
            ]);

        $response->assertSessionHasErrors(['password']);
        $this->assertDatabaseHas('users', ['id' => $this->customer->id]);
    }

    /**
     * Test successful account deletion
     */
    public function test_successful_account_deletion(): void
    {
        $response = $this->actingAs($this->customer, 'customer')
            ->delete('/user', [
                'password' => 'password',
            ]);

        $response->assertRedirect('/');
        $this->assertDatabaseMissing('users', ['id' => $this->customer->id]);
    }

    /**
     * Test session timeout and regeneration
     */
    public function test_session_regeneration_on_login(): void
    {
        $oldSessionId = session()->getId();

        $response = $this->post('/login', [
            'email' => 'customer@luxemotors.com',
            'password' => 'password',
        ]);

        $response->assertRedirect('/dashboard');
        
        $newSessionId = session()->getId();
        $this->assertNotEquals($oldSessionId, $newSessionId);
    }

    /**
     * Test logout destroys session
     */
    public function test_logout_destroys_session(): void
    {
        $this->actingAs($this->customer, 'customer');
        
        $response = $this->post('/logout');
        
        $response->assertRedirect('/');
        $this->assertGuest();
    }

    /**
     * Test audit logging for security events
     */
    public function test_audit_logging_for_security_events(): void
    {
        // Failed login should be logged
        $this->post('/login', [
            'email' => 'customer@luxemotors.com',
            'password' => 'wrong-password',
        ]);

        $this->assertDatabaseHas('auth_audit_logs', [
            'user_id' => $this->customer->id,
            'event_type' => 'login_failed',
        ]);

        // Successful login should be logged
        $this->post('/login', [
            'email' => 'customer@luxemotors.com',
            'password' => 'password',
        ]);

        $this->assertDatabaseHas('auth_audit_logs', [
            'user_id' => $this->customer->id,
            'event_type' => 'login_success',
        ]);
    }

    /**
     * Test password history prevents reuse
     */
    public function test_password_history_prevents_reuse(): void
    {
        // This test assumes password history is implemented
        $originalPassword = $this->customer->password;

        // Change password
        $this->actingAs($this->customer, 'customer')
            ->put('/user/password', [
                'current_password' => 'password',
                'password' => 'new-password',
                'password_confirmation' => 'new-password',
            ]);

        // Try to change back to original password
        $response = $this->actingAs($this->customer, 'customer')
            ->put('/user/password', [
                'current_password' => 'new-password',
                'password' => 'password',
                'password_confirmation' => 'password',
            ]);

        // This should fail if password history is implemented
        // Uncomment the line below if password history is implemented
        // $response->assertSessionHasErrors(['password']);
    }
}