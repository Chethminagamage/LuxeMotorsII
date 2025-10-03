<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;
use App\Services\RecaptchaService;

class TestRecaptcha extends Command
{
    /**
     * The name and signature of the console command.
     */
    protected $signature = 'test:recaptcha';

    /**
     * The console command description.
     */
    protected $description = 'Test reCAPTCHA service functionality';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $recaptchaService = new RecaptchaService();
        
        $this->info('=== reCAPTCHA Service Test ===');
        $this->info('Enabled: ' . ($recaptchaService->isEnabled() ? 'Yes' : 'No'));
        $this->info('Site Key: ' . $recaptchaService->getSiteKey());
        $this->info('Has Secret: ' . (!empty(config('services.recaptcha.secret_key')) ? 'Yes' : 'No'));
        
        // Test with empty response (should fail)
        $this->info("\n--- Testing empty reCAPTCHA response ---");
        $result = $recaptchaService->verify('', '127.0.0.1');
        $this->info('Result: ' . json_encode($result));
        
        // Test with invalid response (should fail)
        $this->info("\n--- Testing invalid reCAPTCHA response ---");
        $result = $recaptchaService->verify('invalid-token', '127.0.0.1');
        $this->info('Result: ' . json_encode($result));
        
        $this->info("\n--- Widget rendering test ---");
        $widget = $recaptchaService->renderWidget();
        $this->info('Widget HTML length: ' . strlen($widget) . ' characters');
        
        $this->info("\n--- Script rendering test ---");
        $scripts = $recaptchaService->renderScripts();
        $this->info('Scripts HTML length: ' . strlen($scripts) . ' characters');
        
        $this->info("\nTest completed!");
    }
}