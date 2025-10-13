<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Fortify\TwoFactorAuthenticatable;
use Laravel\Jetstream\HasProfilePhoto;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable implements MustVerifyEmail
{
    use HasApiTokens;

    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory;
    use HasProfilePhoto;
    use Notifiable;
    use TwoFactorAuthenticatable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'username',
        'password',
        'user_type',
        'email_verified_at',
        'provider',
        'provider_id',
        'provider_token',
        'provider_refresh_token',
        'avatar',
        'password_changed_at',
        'failed_login_attempts',
        'locked_until',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
        'two_factor_recovery_codes',
        'two_factor_secret',
        'provider_token',
        'provider_refresh_token',
    ];

    /**
     * The accessors to append to the model's array form.
     *
     * @var array<int, string>
     */
    protected $appends = [
        'profile_photo_url',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'password_changed_at' => 'datetime',
            'locked_until' => 'datetime',
        ];
    }

    /**
     * User -> Admin (one-to-one)
     */
    public function admin(): \Illuminate\Database\Eloquent\Relations\HasOne
    {
        return $this->hasOne(Admin::class);
    }

    /**
     * User -> Customer (one-to-one)
     */
    public function customer(): \Illuminate\Database\Eloquent\Relations\HasOne
    {
        return $this->hasOne(Customer::class);
    }

    /**
     * User -> Cart (one-to-one)
     */
    public function cart(): \Illuminate\Database\Eloquent\Relations\HasOne
    {
        return $this->hasOne(Cart::class, 'customer_id');
    }

    /**
     * User -> Wishlist (one-to-one)
     */
    public function wishlist(): \Illuminate\Database\Eloquent\Relations\HasOne
    {
        return $this->hasOne(Wishlist::class, 'customer_id');
    }

    /**
     * User -> Password History (one-to-many)
     */
    public function passwordHistories(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(PasswordHistory::class)->orderBy('created_at', 'desc');
    }

    /**
     * Check if password was used recently
     */
    public function hasRecentPassword(string $password, int $historyCount = 5): bool
    {
        $recentPasswords = $this->passwordHistories()
            ->take($historyCount)
            ->pluck('password_hash');

        foreach ($recentPasswords as $hash) {
            if (\Hash::check($password, $hash)) {
                return true;
            }
        }

        return false;
    }

    /**
     * Add current password to history
     */
    public function addPasswordToHistory(): void
    {
        if ($this->password) {
            $this->passwordHistories()->create([
                'password_hash' => $this->password
            ]);

            // Keep only last 10 passwords
            $this->passwordHistories()
                ->skip(10)
                ->get()
                ->each(function ($history) {
                    $history->delete();
                });
        }
    }

    /**
     * Check if account is currently locked
     */
    public function isLocked(): bool
    {
        return $this->locked_until && $this->locked_until->isFuture();
    }

    /**
     * Increment failed login attempts and lock account if necessary
     */
    public function incrementFailedAttempts(): array
    {
        $this->increment('failed_login_attempts');
        $this->refresh();

        $message = '';
        $shouldLock = false;

        if ($this->failed_login_attempts == 2) {
            $message = 'Warning: Your account will be locked for 15 minutes after one more failed login attempt.';
        } elseif ($this->failed_login_attempts >= 3) {
            $this->lockAccount();
            $shouldLock = true;
            $message = 'Account locked for 15 minutes due to too many failed login attempts.';
        }

        return [
            'attempts' => $this->failed_login_attempts,
            'locked' => $shouldLock,
            'message' => $message,
            'locked_until' => $this->locked_until
        ];
    }

    /**
     * Lock the account for 15 minutes
     */
    public function lockAccount(): void
    {
        $this->update([
            'locked_until' => now()->addMinutes(15)
        ]);
    }

    /**
     * Reset failed login attempts (on successful login)
     */
    public function resetFailedAttempts(): void
    {
        $this->update([
            'failed_login_attempts' => 0,
            'locked_until' => null
        ]);
    }

    /**
     * Get minutes remaining on account lock
     */
    public function lockTimeRemaining(): int
    {
        if (!$this->isLocked()) {
            return 0;
        }

        return (int) $this->locked_until->diffInMinutes(now());
    }

    /**
     * Confirm a two factor authentication code.
     */
    public function confirmTwoFactorAuth(string $code): bool
    {
        return $this->hasEnabledTwoFactorAuthentication() 
            && app(\Laravel\Fortify\Contracts\TwoFactorAuthenticationProvider::class)
                ->verify(decrypt($this->two_factor_secret), $code);
    }

    /**
     * Recover using a two factor recovery code.
     */
    public function recoverTwoFactorAuth(string $code): bool
    {
        if (!$this->hasEnabledTwoFactorAuthentication()) {
            return false;
        }

        $recoveryCodes = json_decode(decrypt($this->two_factor_recovery_codes), true);

        if (!is_array($recoveryCodes) || !in_array($code, $recoveryCodes)) {
            return false;
        }

        // Remove the used recovery code
        $this->forceFill([
            'two_factor_recovery_codes' => encrypt(json_encode(
                array_diff($recoveryCodes, [$code])
            )),
        ])->save();

        return true;
    }
}
