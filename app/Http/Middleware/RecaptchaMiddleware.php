<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Services\RecaptchaService;
use Illuminate\Validation\ValidationException;

class RecaptchaMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Only apply reCAPTCHA validation to POST requests (login attempts)
        if ($request->isMethod('POST') && $request->route() && 
            ($request->route()->getName() === 'login' || $request->is('login'))) {
            
            $recaptchaService = new RecaptchaService();
            
            if ($recaptchaService->isEnabled()) {
                $recaptchaResponse = $request->input('g-recaptcha-response');
                
                if (empty($recaptchaResponse)) {
                    throw ValidationException::withMessages([
                        'email' => ['Please complete the reCAPTCHA verification.'],
                    ]);
                }
                
                $result = $recaptchaService->verify($recaptchaResponse, $request->ip());
                
                if (!$result['success']) {
                    throw ValidationException::withMessages([
                        'email' => [$result['message']],
                    ]);
                }
            }
        }

        return $next($request);
    }
}
