<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserSession extends Model
{
    protected $fillable = [
        'id',
        'user_id',
        'guard',
        'ip_address',
        'user_agent',
        'payload',
        'last_activity',
        'device_type',
        'device_name',
        'platform',
        'location',
        'is_current'
    ];

    protected $casts = [
        'last_activity' => 'integer',
        'is_current' => 'boolean',
        'created_at' => 'datetime'
    ];

    public $timestamps = false;

    /**
     * The user that owns the session
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Create or update session with device information
     */
    public static function createOrUpdateSession(
        string $sessionId,
        ?int $userId,
        string $ipAddress,
        string $userAgent,
        string $payload,
        int $lastActivity,
        ?string $guard = null
    ): self {
        $deviceInfo = self::parseUserAgent($userAgent);

        $session = self::updateOrCreate(
            ['id' => $sessionId],
            [
                'user_id' => $userId,
                'guard' => $guard,
                'ip_address' => $ipAddress,
                'user_agent' => $userAgent,
                'payload' => $payload,
                'last_activity' => $lastActivity,
                'device_type' => $deviceInfo['type'],
                'device_name' => $deviceInfo['browser'],
                'platform' => $deviceInfo['platform'],
                'location' => self::getLocationFromIP($ipAddress),
                'is_current' => session()->getId() === $sessionId
            ]
        );

        // Mark other sessions as not current
        if ($userId && session()->getId() === $sessionId) {
            self::where('user_id', $userId)
                ->where('id', '!=', $sessionId)
                ->update(['is_current' => false]);
        }

        return $session;
    }

    /**
     * Get active sessions for a user
     */
    public static function getActiveSessions(int $userId): \Illuminate\Database\Eloquent\Collection
    {
        return self::where('user_id', $userId)
                  ->where('last_activity', '>', now()->subMinutes(30)->timestamp)
                  ->orderBy('last_activity', 'desc')
                  ->get();
    }

    /**
     * Detect concurrent sessions
     */
    public static function detectConcurrentSessions(int $userId, int $maxSessions = 3): bool
    {
        $activeSessions = self::getActiveSessions($userId);
        return $activeSessions->count() > $maxSessions;
    }

    /**
     * Terminate session
     */
    public function terminate(): void
    {
        // Clear Laravel session if it's the current one
        if ($this->is_current) {
            session()->invalidate();
            session()->regenerateToken();
        }

        // Remove session record
        $this->delete();

        // Log termination
        \App\Models\AuthAuditLog::logEvent(
            'logout',
            $this->user_id,
            $this->user?->email,
            [
                'session_id' => $this->id,
                'device_info' => [
                    'type' => $this->device_type,
                    'name' => $this->device_name,
                    'platform' => $this->platform
                ],
                'terminated_remotely' => !$this->is_current
            ],
            'low',
            $this->guard
        );
    }

    /**
     * Clean up expired sessions
     */
    public static function cleanupExpiredSessions(): int
    {
        $expiredTime = now()->subDays(7)->timestamp;
        
        return self::where('last_activity', '<', $expiredTime)->delete();
    }

    /**
     * Get location from IP address (placeholder - integrate with GeoIP service)
     */
    private static function getLocationFromIP(string $ipAddress): ?string
    {
        // For localhost/development
        if (in_array($ipAddress, ['127.0.0.1', '::1', 'localhost'])) {
            return 'Local Development';
        }

        // In production, integrate with a GeoIP service like MaxMind, ipinfo.io, etc.
        // For now, return null
        return null;
    }

    /**
     * Check if session is suspicious
     */
    public function isSuspicious(): bool
    {
        if (!$this->user_id) {
            return false;
        }

        // Check for new device/location combination
        $previousSessions = self::where('user_id', $this->user_id)
                              ->where('id', '!=', $this->id)
                              ->where('created_at', '<=', $this->created_at)
                              ->get();

        $hasSeenDevice = $previousSessions->contains(function ($session) {
            return $session->device_type === $this->device_type &&
                   $session->platform === $this->platform;
        });

        $hasSeenLocation = $previousSessions->contains(function ($session) {
            return $session->location === $this->location;
        });

        // New device from new location is suspicious
        if (!$hasSeenDevice && !$hasSeenLocation && $this->location !== 'Local Development') {
            return true;
        }

        // Concurrent sessions from very different locations
        $currentActiveSessions = self::getActiveSessions($this->user_id);
        if ($currentActiveSessions->count() > 2) {
            $locations = $currentActiveSessions->pluck('location')->filter()->unique();
            if ($locations->count() > 1 && !$locations->contains('Local Development')) {
                return true;
            }
        }

        return false;
    }

    /**
     * Format last activity as human readable
     */
    public function getLastActivityHumanAttribute(): string
    {
        return \Carbon\Carbon::createFromTimestamp($this->last_activity)->diffForHumans();
    }

    /**
     * Parse user agent string to extract device information
     */
    private static function parseUserAgent(string $userAgent): array
    {
        $userAgent = strtolower($userAgent);
        
        // Detect device type
        $type = 'desktop';
        if (preg_match('/mobile|android|iphone|ipod|blackberry|opera mini|windows phone/', $userAgent)) {
            $type = 'mobile';
        } elseif (preg_match('/tablet|ipad|kindle|silk/', $userAgent)) {
            $type = 'tablet';
        }

        // Detect browser
        $browser = 'Unknown';
        if (preg_match('/chrome/', $userAgent)) {
            $browser = 'Chrome';
        } elseif (preg_match('/firefox/', $userAgent)) {
            $browser = 'Firefox';
        } elseif (preg_match('/safari/', $userAgent) && !preg_match('/chrome/', $userAgent)) {
            $browser = 'Safari';
        } elseif (preg_match('/edge/', $userAgent)) {
            $browser = 'Edge';
        } elseif (preg_match('/opera/', $userAgent)) {
            $browser = 'Opera';
        }

        // Detect platform
        $platform = 'Unknown';
        if (preg_match('/windows/', $userAgent)) {
            $platform = 'Windows';
        } elseif (preg_match('/mac/', $userAgent)) {
            $platform = 'macOS';
        } elseif (preg_match('/linux/', $userAgent)) {
            $platform = 'Linux';
        } elseif (preg_match('/android/', $userAgent)) {
            $platform = 'Android';
        } elseif (preg_match('/ios|iphone|ipad/', $userAgent)) {
            $platform = 'iOS';
        }

        return [
            'type' => $type,
            'browser' => $browser,
            'platform' => $platform
        ];
    }
}