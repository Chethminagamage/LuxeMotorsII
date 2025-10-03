<?php

namespace App\Actions\Fortify;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Laravel\Fortify\Contracts\UpdatesUserPasswords;

class UpdateUserPassword implements UpdatesUserPasswords
{
    use PasswordValidationRules;

    /**
     * Validate and update the user's password.
     *
     * @param  array<string, string>  $input
     */
    public function update(User $user, array $input): void
    {
        $validator = Validator::make($input, [
            'current_password' => ['required', 'string', 'current_password:web'],
            'password' => array_merge($this->passwordRules(), [
                function ($attribute, $value, $fail) use ($user) {
                    // Check password history
                    if ($user->hasRecentPassword($value, 5)) {
                        $fail("The {$attribute} cannot be one of your last 5 passwords.");
                    }
                }
            ]),
        ], [
            'current_password.current_password' => __('The provided password does not match your current password.'),
        ]);

        $validator->validateWithBag('updatePassword');

        // Add current password to history before updating
        $user->addPasswordToHistory();

        $user->forceFill([
            'password' => Hash::make($input['password']),
            'password_changed_at' => now(),
        ])->save();

        // Log password change
        \Log::info('Password changed', [
            'user_id' => $user->id,
            'email' => $user->email,
            'ip' => request()->ip(),
            'user_agent' => request()->userAgent()
        ]);
    }
}
