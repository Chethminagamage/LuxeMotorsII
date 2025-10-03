<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class TestLoginFlow extends Command
{
    protected $signature = 'test:login-flow';
    protected $description = 'Test customer login flow without reCAPTCHA';

    public function handle()
    {
        $baseUrl = 'http://127.0.0.1:8080';
        
        $this->info('=== Testing Customer Login Flow ===');
        
        // Step 1: Get login page to extract CSRF token
        $this->info('1. Getting login page...');
        $response = Http::get("{$baseUrl}/login");
        
        if ($response->failed()) {
            $this->error('Failed to get login page: ' . $response->status());
            return 1;
        }
        
        // Extract CSRF token
        preg_match('/<input[^>]*name="_token"[^>]*value="([^"]*)"/', $response->body(), $matches);
        $csrfToken = $matches[1] ?? null;
        
        if (!$csrfToken) {
            $this->error('Could not extract CSRF token from login page');
            return 1;
        }
        
        $this->info("CSRF token extracted: " . substr($csrfToken, 0, 10) . "...");
        
        // Step 2: Test reCAPTCHA service status
        $recaptchaService = new \App\Services\RecaptchaService();
        $this->info('2. reCAPTCHA status: ' . ($recaptchaService->isEnabled() ? 'Enabled' : 'Disabled'));
        
        // Step 3: Attempt login
        $this->info('3. Attempting login...');
        $loginData = [
            '_token' => $csrfToken,
            'email' => 'customer@test.com',
            'password' => 'password123',
        ];
        
        $loginResponse = Http::asForm()->post("{$baseUrl}/login", $loginData);
        
        $this->info("Login response status: " . $loginResponse->status());
        $this->info("Response headers: " . json_encode($loginResponse->headers()));
        
        // Check for redirects (successful login typically redirects)
        if ($loginResponse->status() === 302) {
            $location = $loginResponse->header('Location');
            $this->info("✅ Login successful! Redirected to: " . $location);
        } elseif ($loginResponse->status() === 422) {
            $this->error("❌ Validation error occurred");
            $errors = $loginResponse->json('errors') ?? [];
            foreach ($errors as $field => $messages) {
                $this->error("  {$field}: " . implode(', ', $messages));
            }
        } else {
            $this->error("❌ Unexpected response: " . $loginResponse->status());
            $this->line("Response body (first 500 chars): " . substr($loginResponse->body(), 0, 500));
        }
        
        return 0;
    }
}