<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminAuthenticationTest extends TestCase
{
    use RefreshDatabase, WithFaker;

    protected function setUp(): void
    {
        parent::setUp();
        
        // Disable reCAPTCHA for all tests
        config([
            'services.recaptcha.enabled' => false,
            'services.recaptcha.site_key' => null,
            'services.recaptcha.secret_key' => null,
        ]);

        // Mock the RecaptchaService
        $this->mock(\App\Services\RecaptchaService::class, function ($mock) {
            $mock->shouldReceive('isEnabled')->andReturn(false);
            $mock->shouldReceive('verify')->andReturn(['success' => true, 'message' => 'Success']);
        });
    }

    /**
     * Test admin can access login page
     */
    public function test_admin_login_page_is_accessible(): void
    {
        $response = $this->get('/admin/login');
        
        $response->assertStatus(200);
        $response->assertViewIs('auth.admin-login');
    }


    /**
     * Test admin cannot login with invalid credentials
     */
    public function test_admin_cannot_login_with_invalid_credentials(): void
    {
        $admin = User::factory()->create([
            'email' => 'admin@luxemotors.com',
            'password' => Hash::make('password'),
            'user_type' => 'admin',
        ]);

        $response = $this->post('/admin/login', [
            'email' => 'admin@luxemotors.com',
            'password' => 'wrong-password',
            'g-recaptcha-response' => 'test-token', // Mock reCAPTCHA response
        ]);

        $response->assertSessionHasErrors(['email']);
        $this->assertGuest('admin');
    }

    /**
     * Test regular user cannot access admin areas
     */
    public function test_regular_user_cannot_access_admin_dashboard(): void
    {
        $user = User::factory()->create([
            'user_type' => 'customer',
        ]);

        $response = $this->actingAs($user, 'customer')->get('/admin/dashboard');
        
        $response->assertRedirect('/admin/login');
    }

    /**
     * Test admin middleware blocks unauthenticated users
     */
    public function test_admin_dashboard_requires_authentication(): void
    {
        $response = $this->get('/admin/dashboard');
        
        $response->assertRedirect('/admin/login');
    }

    /**
     * Test admin can logout
     */
    public function test_admin_can_logout(): void
    {
        $admin = User::factory()->create([
            'user_type' => 'admin',
        ]);

        $this->actingAs($admin, 'admin');

        $response = $this->post('/admin/logout');

        $response->assertRedirect('/admin/login');
        $this->assertGuest('admin');
    }

    /**
     * Test account lockout after multiple failed attempts
     */
    public function test_admin_account_locks_after_failed_attempts(): void
    {
        $admin = User::factory()->create([
            'email' => 'admin@luxemotors.com',
            'password' => Hash::make('password'),
            'user_type' => 'admin',
        ]);

        // Make 3 failed login attempts
        for ($i = 0; $i < 3; $i++) {
            $this->post('/admin/login', [
                'email' => 'admin@luxemotors.com',
                'password' => 'wrong-password',
                'g-recaptcha-response' => 'test-token', // Mock reCAPTCHA response
            ]);
        }

        // Refresh the model to get updated values
        $admin->refresh();

        $this->assertTrue($admin->isLocked());
        $this->assertEquals(3, $admin->failed_login_attempts);
        $this->assertNotNull($admin->locked_until);
    }
}