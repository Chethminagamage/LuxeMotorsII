<?php

namespace App\Http\Middleware;

use App\Models\PersonalAccessToken;
use App\Models\AuthAuditLog;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class ApiTokenTrackingMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        // Track API token usage if authenticated via Sanctum
        if (Auth::guard('sanctum')->check()) {
            $this->trackTokenUsage($request);
        }

        return $response;
    }

    /**
     * Track API token usage
     */
    private function trackTokenUsage(Request $request): void
    {
        $user = Auth::guard('sanctum')->user();
        $token = $user->currentAccessToken();

        if ($token instanceof PersonalAccessToken) {
            // Check if token is valid
            if (!$token->isValid()) {
                // Token is expired or revoked - this shouldn't happen but log it
                AuthAuditLog::logEvent(
                    'api_token_invalid_usage',
                    $user->id,
                    $user->email,
                    [
                        'token_name' => $token->name,
                        'is_expired' => $token->isExpired(),
                        'is_revoked' => $token->isRevoked(),
                        'endpoint' => $request->getPathInfo(),
                        'method' => $request->method()
                    ],
                    'high'
                );
                return;
            }

            // Record token usage
            $token->recordUsage();

            // Check for suspicious API usage patterns
            $this->detectSuspiciousApiUsage($request, $user, $token);
        }
    }

    /**
     * Detect suspicious API usage patterns
     */
    private function detectSuspiciousApiUsage(Request $request, $user, PersonalAccessToken $token): void
    {
        $suspiciousIndicators = [];

        // Check for rapid API calls (more than 100 requests in 1 minute)
        $recentUsageCount = PersonalAccessToken::where('tokenable_id', $user->id)
            ->where('last_used_at', '>=', now()->subMinute())
            ->sum('usage_count');

        if ($recentUsageCount > 100) {
            $suspiciousIndicators[] = 'High frequency API usage';
        }

        // Check for access from different IP than token creation
        if ($token->ip_address && $token->ip_address !== $request->ip()) {
            $suspiciousIndicators[] = 'Token used from different IP address';
        }

        // Check for unusual endpoints
        $sensitiveEndpoints = ['/admin/', '/api/v1/admin/', '/user/'];
        foreach ($sensitiveEndpoints as $endpoint) {
            if (str_contains($request->getPathInfo(), $endpoint)) {
                $suspiciousIndicators[] = 'Access to sensitive endpoint';
                break;
            }
        }

        // Log suspicious activity if found
        if (!empty($suspiciousIndicators)) {
            AuthAuditLog::logEvent(
                'suspicious_api_activity',
                $user->id,
                $user->email,
                [
                    'token_name' => $token->name,
                    'endpoint' => $request->getPathInfo(),
                    'method' => $request->method(),
                    'indicators' => $suspiciousIndicators,
                    'token_usage_count' => $token->usage_count,
                    'original_ip' => $token->ip_address,
                    'current_ip' => $request->ip()
                ],
                'high'
            );
        }
    }
}
