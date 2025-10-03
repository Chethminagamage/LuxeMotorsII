<?php

namespace App\Models;

use Laravel\Sanctum\PersonalAccessToken as SanctumPersonalAccessToken;

class PersonalAccessToken extends SanctumPersonalAccessToken
{
    protected $fillable = [
        'name',
        'device_name',
        'token',
        'abilities',
        'ip_address',
        'usage_count',
        'metadata',
        'is_revoked',
        'token_type',
        'expires_at',
    ];

    protected $casts = [
        'abilities' => 'json',
        'metadata' => 'json',
        'last_used_at' => 'datetime',
        'expires_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'is_revoked' => 'boolean',
    ];

    /**
     * Create a new token with enhanced features
     */
    public static function createEnhancedToken(
        $tokenable,
        string $name,
        array $abilities = ['*'],
        ?\DateTimeInterface $expiresAt = null,
        array $metadata = [],
        string $tokenType = 'api',
        ?string $deviceName = null
    ) {
        $token = $tokenable->tokens()->create([
            'name' => $name,
            'device_name' => $deviceName ?? request()->userAgent(),
            'token' => hash('sha256', $plainTextToken = \Illuminate\Support\Str::random(80)),
            'abilities' => $abilities,
            'ip_address' => request()->ip(),
            'metadata' => array_merge($metadata, [
                'created_from' => request()->url(),
                'user_agent' => request()->userAgent(),
            ]),
            'token_type' => $tokenType,
            'expires_at' => $expiresAt ?? now()->addHours(24),
        ]);

        return new \Laravel\Sanctum\NewAccessToken($token, $plainTextToken);
    }

    /**
     * Check if token is expired
     */
    public function isExpired(): bool
    {
        return $this->expires_at && $this->expires_at->isPast();
    }

    /**
     * Check if token is revoked
     */
    public function isRevoked(): bool
    {
        return $this->is_revoked;
    }

    /**
     * Check if token is valid
     */
    public function isValid(): bool
    {
        return !$this->isExpired() && !$this->isRevoked();
    }

    /**
     * Revoke token
     */
    public function revoke(string $reason = null): void
    {
        $this->update([
            'is_revoked' => true,
            'metadata' => array_merge($this->metadata ?? [], [
                'revoked_at' => now()->toISOString(),
                'revoked_reason' => $reason,
                'revoked_by_ip' => request()->ip(),
            ])
        ]);

        // Log token revocation
        \App\Models\AuthAuditLog::logEvent(
            'api_token_revoked',
            $this->tokenable_id,
            $this->tokenable?->email,
            [
                'token_name' => $this->name,
                'token_type' => $this->token_type,
                'reason' => $reason,
                'device_name' => $this->device_name
            ],
            'medium'
        );
    }

    /**
     * Record token usage
     */
    public function recordUsage(): void
    {
        $this->increment('usage_count');
        $this->update(['last_used_at' => now()]);
    }

    /**
     * Get tokens that are about to expire
     */
    public static function getExpiringTokens(int $hoursBeforeExpiration = 24)
    {
        return self::where('expires_at', '<=', now()->addHours($hoursBeforeExpiration))
                  ->where('expires_at', '>', now())
                  ->where('is_revoked', false)
                  ->get();
    }

    /**
     * Clean up expired and revoked tokens
     */
    public static function cleanupTokens(): int
    {
        return self::where(function ($query) {
            $query->where('expires_at', '<', now())
                  ->orWhere('is_revoked', true);
        })->delete();
    }

    /**
     * Get token statistics for a user
     */
    public static function getTokenStats(int $userId): array
    {
        $tokens = self::where('tokenable_id', $userId)
                     ->where('tokenable_type', \App\Models\User::class)
                     ->get();

        return [
            'total' => $tokens->count(),
            'active' => $tokens->where('is_revoked', false)
                              ->where('expires_at', '>', now())
                              ->count(),
            'expired' => $tokens->where('expires_at', '<', now())->count(),
            'revoked' => $tokens->where('is_revoked', true)->count(),
            'usage_count' => $tokens->sum('usage_count'),
            'last_used' => $tokens->max('last_used_at'),
        ];
    }

    /**
     * Scope for active tokens
     */
    public function scopeActive($query)
    {
        return $query->where('is_revoked', false)
                    ->where(function ($q) {
                        $q->whereNull('expires_at')
                          ->orWhere('expires_at', '>', now());
                    });
    }

    /**
     * Scope for specific token type
     */
    public function scopeOfType($query, string $type)
    {
        return $query->where('token_type', $type);
    }

    /**
     * Check if token has specific ability
     */
    public function hasAbility(string $ability): bool
    {
        return in_array('*', $this->abilities) || in_array($ability, $this->abilities);
    }

    /**
     * Get human readable abilities
     */
    public function getAbilitiesListAttribute(): string
    {
        return implode(', ', $this->abilities);
    }
}