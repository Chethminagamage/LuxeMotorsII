<?php

namespace App\Actions\Fortify;

use Illuminate\Validation\Rules\Password;

trait PasswordValidationRules
{
    /**
     * Get the validation rules used to validate passwords.
     *
     * @return array<int, \Illuminate\Contracts\Validation\Rule|array<mixed>|string>
     */
    protected function passwordRules(): array
    {
        return [
            'required', 
            'string', 
            Password::min(8)
                ->letters()
                ->mixedCase()
                ->numbers()
                ->symbols()
                ->uncompromised(3) // Check against compromised passwords database
                ->rules([
                    function ($attribute, $value, $fail) {
                        // Check if password contains common patterns
                        $commonPatterns = [
                            'password', '123456', 'qwerty', 'admin', 'letmein',
                            'welcome', 'monkey', 'dragon', 'master', 'login'
                        ];
                        
                        foreach ($commonPatterns as $pattern) {
                            if (stripos($value, $pattern) !== false) {
                                $fail("The {$attribute} cannot contain common words or patterns.");
                                break;
                            }
                        }
                        
                        // Check for sequential characters
                        if (preg_match('/(?:abc|bcd|cde|def|efg|fgh|ghi|hij|ijk|jkl|klm|lmn|mno|nop|opq|pqr|qrs|rst|stu|tuv|uvw|vwx|wxy|xyz)/i', $value) ||
                            preg_match('/(?:012|123|234|345|456|567|678|789|890)/', $value)) {
                            $fail("The {$attribute} cannot contain sequential characters or numbers.");
                        }
                        
                        // Check for repeated characters
                        if (preg_match('/(.)\1{2,}/', $value)) {
                            $fail("The {$attribute} cannot contain more than 2 consecutive identical characters.");
                        }
                    }
                ]),
            'confirmed'
        ];
    }
    
    /**
     * Get password rules for updates (no confirmation required)
     */
    protected function updatePasswordRules(): array
    {
        $rules = $this->passwordRules();
        // Remove 'required' and 'confirmed' for updates
        return array_filter($rules, function($rule) {
            return $rule !== 'required' && $rule !== 'confirmed';
        });
    }
}
