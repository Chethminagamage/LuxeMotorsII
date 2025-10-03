<?php

namespace App\Http\Middleware;

use App\Models\AuthAuditLog;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class AuthAuditMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        // Log successful authentication events
        if ($request->is('login*') && $response->isSuccessful()) {
            $this->logAuthEvent($request, 'login_success');
        }

        // Log logout events  
        if ($request->is('logout*')) {
            $this->logAuthEvent($request, 'logout');
        }

        return $response;
    }

    /**
     * Log authentication event
     */
    private function logAuthEvent(Request $request, string $eventType): void
    {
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

        $riskLevel = AuthAuditLog::calculateRiskLevel(
            $user?->id,
            $eventType,
            $request->ip()
        );

        AuthAuditLog::logEvent(
            $eventType,
            $user?->id,
            $user?->email,
            [
                'route' => $request->route()?->getName(),
                'method' => $request->method(),
                'referer' => $request->header('referer'),
                'session_id' => session()->getId(),
            ],
            $riskLevel,
            $guardName
        );
    }
}
