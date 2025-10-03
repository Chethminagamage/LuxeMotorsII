<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AuthAuditLog extends Model
{
    protected $fillable = [
        'user_id',
        'email',
        'event_type',
        'ip_address',
        'user_agent',
        'metadata',
        'guard',
        'risk_level'
    ];

    protected $casts = [
        'metadata' => 'array',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * The user that this audit log belongs to
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Log an authentication event
     */
    public static function logEvent(
        string $eventType,
        ?int $userId = null,
        ?string $email = null,
        array $metadata = [],
        string $riskLevel = 'low',
        ?string $guard = null
    ): self {
        return self::create([
            'user_id' => $userId,
            'email' => $email ?? ($userId ? User::find($userId)?->email : null),
            'event_type' => $eventType,
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent() ?? 'Unknown',
            'metadata' => $metadata,
            'guard' => $guard,
            'risk_level' => $riskLevel
        ]);
    }

    /**
     * Get recent failed login attempts for an email/IP
     */
    public static function getRecentFailedAttempts(string $email, int $minutes = 15): int
    {
        return self::where('email', $email)
                  ->where('event_type', 'login_failed')
                  ->where('created_at', '>=', now()->subMinutes($minutes))
                  ->count();
    }

    /**
     * Get suspicious activity indicators
     */
    public static function getSuspiciousActivity(int $hours = 24): array
    {
        $baseQuery = self::where('created_at', '>=', now()->subHours($hours));
        
        return [
            'multiple_failed_logins' => $baseQuery->clone()
                ->where('event_type', 'login_failed')
                ->selectRaw('email, ip_address, COUNT(*) as attempts')
                ->groupBy('email', 'ip_address')
                ->having('attempts', '>=', 5)
                ->get(),
                
            'login_from_new_locations' => $baseQuery->clone()
                ->where('event_type', 'login_success')
                ->where('risk_level', 'high')
                ->get(),
                
            'rapid_password_changes' => $baseQuery->clone()
                ->where('event_type', 'password_changed')
                ->selectRaw('user_id, COUNT(*) as changes')
                ->groupBy('user_id')
                ->having('changes', '>=', 3)
                ->with('user')
                ->get(),
        ];
    }

    /**
     * Determine risk level based on context
     */
    public static function calculateRiskLevel(?int $userId, string $eventType, string $ipAddress): string
    {
        // High risk indicators
        if (in_array($eventType, ['account_locked', 'suspicious_activity'])) {
            return 'high';
        }

        // Check for new location login
        if ($eventType === 'login_success' && $userId) {
            $hasLoggedFromThisIP = self::where('user_id', $userId)
                ->where('event_type', 'login_success')
                ->where('ip_address', $ipAddress)
                ->where('created_at', '<=', now()->subDays(1))
                ->exists();

            if (!$hasLoggedFromThisIP) {
                return 'high'; // New location
            }
        }

        // Medium risk indicators
        if (in_array($eventType, ['password_reset_requested', 'two_factor_disabled'])) {
            return 'medium';
        }

        // Check for recent failed attempts
        if ($eventType === 'login_failed') {
            $recentFailures = self::where('ip_address', $ipAddress)
                ->where('event_type', 'login_failed')
                ->where('created_at', '>=', now()->subHours(1))
                ->count();

            if ($recentFailures >= 3) {
                return 'medium';
            }
        }

        return 'low';
    }
}