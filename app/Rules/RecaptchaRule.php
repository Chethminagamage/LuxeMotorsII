<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use App\Services\RecaptchaService;

class RecaptchaRule implements ValidationRule
{
    protected $recaptchaService;

    public function __construct()
    {
        $this->recaptchaService = new RecaptchaService();
    }

    /**
     * Run the validation rule.
     *
     * @param  \Closure(string, ?string=): \Illuminate\Translation\PotentiallyTranslatedString  $fail
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        // Skip validation if reCAPTCHA is disabled
        if (!$this->recaptchaService->isEnabled()) {
            return;
        }

        $result = $this->recaptchaService->verify($value, request()->ip());

        if (!$result['success']) {
            $fail($result['message']);
        }
    }
}
