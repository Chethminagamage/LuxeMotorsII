<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Exception;

class RecaptchaService
{
    protected $siteKey;
    protected $secretKey;
    protected $enabled;
    protected $verifyUrl = 'https://www.google.com/recaptcha/api/siteverify';

    public function __construct()
    {
        $this->siteKey = config('services.recaptcha.site_key');
        $this->secretKey = config('services.recaptcha.secret_key');
        $this->enabled = config('services.recaptcha.enabled', true);
    }

    /**
     * Check if reCAPTCHA is enabled and properly configured
     */
    public function isEnabled(): bool
    {
        return $this->enabled && !empty($this->siteKey) && !empty($this->secretKey);
    }

    /**
     * Get the site key for frontend implementation
     */
    public function getSiteKey(): string
    {
        return $this->siteKey ?? '';
    }

    /**
     * Verify reCAPTCHA response token
     */
    public function verify(string $response, ?string $remoteIp = null): array
    {
        // If reCAPTCHA is disabled, return success
        if (!$this->isEnabled()) {
            return [
                'success' => true,
                'message' => 'reCAPTCHA verification skipped (disabled)',
                'score' => null
            ];
        }

        // Validate input
        if (empty($response)) {
            return [
                'success' => false,
                'message' => 'Please complete the reCAPTCHA verification.',
                'error_codes' => ['missing-input-response']
            ];
        }

        try {
            // Prepare verification request
            $data = [
                'secret' => $this->secretKey,
                'response' => $response,
            ];

            if ($remoteIp) {
                $data['remoteip'] = $remoteIp;
            }

            // Make verification request with timeout and retry
            $httpResponse = Http::timeout(10)
                ->retry(3, 500)
                ->asForm()
                ->post($this->verifyUrl, $data);

            if (!$httpResponse->successful()) {
                Log::warning('reCAPTCHA verification request failed', [
                    'status' => $httpResponse->status(),
                    'body' => $httpResponse->body()
                ]);

                return [
                    'success' => false,
                    'message' => 'reCAPTCHA verification service is temporarily unavailable. Please try again.',
                    'error_codes' => ['service-unavailable']
                ];
            }

            $result = $httpResponse->json();

            if (!$result) {
                return [
                    'success' => false,
                    'message' => 'Invalid response from reCAPTCHA service.',
                    'error_codes' => ['invalid-json']
                ];
            }

            // Process verification result
            if ($result['success']) {
                return [
                    'success' => true,
                    'message' => 'reCAPTCHA verification successful',
                    'score' => $result['score'] ?? null,
                    'action' => $result['action'] ?? null,
                    'hostname' => $result['hostname'] ?? null
                ];
            } else {
                $errorCodes = $result['error-codes'] ?? [];
                $message = $this->getErrorMessage($errorCodes);

                Log::info('reCAPTCHA verification failed', [
                    'error_codes' => $errorCodes,
                    'message' => $message
                ]);

                return [
                    'success' => false,
                    'message' => $message,
                    'error_codes' => $errorCodes
                ];
            }

        } catch (Exception $e) {
            Log::error('reCAPTCHA verification exception', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return [
                'success' => false,
                'message' => 'reCAPTCHA verification failed due to a technical error. Please try again.',
                'error_codes' => ['exception'],
                'exception' => $e->getMessage()
            ];
        }
    }

    /**
     * Get human-readable error message from error codes
     */
    protected function getErrorMessage(array $errorCodes): string
    {
        $messages = [
            'missing-input-secret' => 'reCAPTCHA configuration error. Please contact support.',
            'invalid-input-secret' => 'reCAPTCHA configuration error. Please contact support.',
            'missing-input-response' => 'Please complete the reCAPTCHA verification.',
            'invalid-input-response' => 'reCAPTCHA verification failed. Please try again.',
            'bad-request' => 'Invalid reCAPTCHA request. Please refresh and try again.',
            'timeout-or-duplicate' => 'reCAPTCHA has expired. Please complete it again.',
        ];

        foreach ($errorCodes as $code) {
            if (isset($messages[$code])) {
                return $messages[$code];
            }
        }

        return 'reCAPTCHA verification failed. Please try again.';
    }

    /**
     * Generate reCAPTCHA HTML widget
     */
    public function renderWidget(array $attributes = []): string
    {
        if (!$this->isEnabled()) {
            return '<!-- reCAPTCHA disabled -->';
        }

        $defaultAttributes = [
            'class' => 'g-recaptcha',
            'data-sitekey' => $this->getSiteKey(),
            'data-theme' => 'dark',
            'data-size' => 'normal',
        ];

        $allAttributes = array_merge($defaultAttributes, $attributes);
        $attributeString = '';

        foreach ($allAttributes as $key => $value) {
            $attributeString .= sprintf(' %s="%s"', $key, htmlspecialchars($value));
        }

        return sprintf('<div%s></div>', $attributeString);
    }

    /**
     * Generate reCAPTCHA script tags
     */
    public function renderScripts(?string $callback = null): string
    {
        if (!$this->isEnabled()) {
            return '<!-- reCAPTCHA disabled -->';
        }

        $src = 'https://www.google.com/recaptcha/api.js';
        
        if ($callback) {
            $src .= '?onload=' . $callback . '&render=explicit';
        }

        return sprintf(
            '<script src="%s" async defer></script>',
            $src
        );
    }
}