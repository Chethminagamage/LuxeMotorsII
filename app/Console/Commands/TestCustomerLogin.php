<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class TestCustomerLogin extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'test:customer-login';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Create a test customer for login testing';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        // Check if test customer exists
        $testCustomer = User::where('email', 'customer@test.com')->first();
        
        if (!$testCustomer) {
            $testCustomer = User::create([
                'name' => 'Test Customer',
                'email' => 'customer@test.com',
                'email_verified_at' => now(),
                'password' => Hash::make('password123'),
                'user_type' => 'customer',
                'phone' => '+1234567890',
                'date_of_birth' => '1990-01-01',
                'gender' => 'other'
            ]);
            $this->info('Created test customer: customer@test.com / password123');
        } else {
            // Update password to ensure it's known
            $testCustomer->update([
                'password' => Hash::make('password123'),
                'email_verified_at' => now(),
            ]);
            $this->info('Updated test customer: customer@test.com / password123');
        }
        
        // Show customer count
        $customerCount = User::where('user_type', 'customer')->count();
        $this->info("Total customers: {$customerCount}");
        
        // Test reCAPTCHA service
        $recaptchaService = new \App\Services\RecaptchaService();
        $this->info('reCAPTCHA enabled: ' . ($recaptchaService->isEnabled() ? 'Yes' : 'No'));
        $this->info('Site key: ' . $recaptchaService->getSiteKey());
    }
}
