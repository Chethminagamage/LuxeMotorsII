<?php

namespace App\Http\Middleware;

use App\Models\UserSession;
use App\Models\AuthAuditLog;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class SessionTrackingMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        // Only track for authenticated users
        $user = Auth::user();
        $guardName = null;

        // Determine which guard is active
        foreach (['customer', 'admin', 'web'] as $guard) {
            if (Auth::guard($guard)->check()) {
                $user = Auth::guard($guard)->user();
                $guardName = $guard;
                break;
            }
        }

        if ($user && session()->getId()) {
            $this->trackSession($request, $user, $guardName);
        }

        return $response;
    }

    /**
     * Track user session
     */
    private function trackSession(Request $request, $user, ?string $guardName): void
    {
        $sessionId = session()->getId();
        
        $session = UserSession::createOrUpdateSession(
            $sessionId,
            $user->id,
            $request->ip(),
            $request->userAgent() ?? 'Unknown',
            session()->getHandler()->read($sessionId) ?? '',
            time(),
            $guardName
        );

        // Check for suspicious activity
        if ($session->isSuspicious()) {
            AuthAuditLog::logEvent(
                'suspicious_activity',
                $user->id,
                $user->email,
                [
                    'session_id' => $sessionId,
                    'device_info' => [
                        'type' => $session->device_type,
                        'name' => $session->device_name,
                        'platform' => $session->platform,
                        'location' => $session->location
                    ],
                    'reason' => 'New device from new location or concurrent sessions from different locations'
                ],
                'high',
                $guardName
            );

            // Optionally, lock the account or require additional verification
            // $this->requireAdditionalVerification($user);
        }

        // Check for concurrent sessions
        if (UserSession::detectConcurrentSessions($user->id, 3)) {
            AuthAuditLog::logEvent(
                'suspicious_activity',
                $user->id,
                $user->email,
                [
                    'session_id' => $sessionId,
                    'reason' => 'Too many concurrent sessions detected',
                    'active_sessions_count' => UserSession::getActiveSessions($user->id)->count()
                ],
                'medium',
                $guardName
            );
        }
    }

    /**
     * Require additional verification for suspicious activity
     */
    private function requireAdditionalVerification($user): void
    {
        // This could trigger email notifications, 2FA requirements, etc.
        // For now, just log it
        \Log::warning('Suspicious login activity detected', [
            'user_id' => $user->id,
            'email' => $user->email,
            'ip' => request()->ip(),
            'user_agent' => request()->userAgent()
        ]);
    }
}
