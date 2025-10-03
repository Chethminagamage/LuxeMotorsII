<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        // Register route middleware aliases
        $middleware->alias([
            'admin' => \App\Http\Middleware\AdminMiddleware::class,
            'user' => \App\Http\Middleware\UserMiddleware::class,
            'api.key' => \App\Http\Middleware\ApiKeyMiddleware::class,
            'auth.admin' => \App\Http\Middleware\AdminAuthenticate::class,
            'recaptcha' => \App\Http\Middleware\RecaptchaMiddleware::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        // Handle API exceptions with consistent JSON responses
        $exceptions->render(function (Throwable $e, $request) {
            if ($request->is('api/*') || $request->expectsJson()) {
                return match (true) {
                    $e instanceof \Illuminate\Validation\ValidationException => response()->json([
                        'success' => false,
                        'message' => 'Validation failed',
                        'errors' => $e->errors()
                    ], 422),
                    
                    $e instanceof \Illuminate\Database\Eloquent\ModelNotFoundException => response()->json([
                        'success' => false,
                        'message' => 'Resource not found'
                    ], 404),
                    
                    $e instanceof \Symfony\Component\HttpKernel\Exception\NotFoundHttpException => response()->json([
                        'success' => false,
                        'message' => 'Endpoint not found'
                    ], 404),
                    
                    $e instanceof \Illuminate\Auth\AuthenticationException => response()->json([
                        'success' => false,
                        'message' => 'Unauthenticated'
                    ], 401),
                    
                    $e instanceof \Symfony\Component\HttpKernel\Exception\AccessDeniedHttpException => response()->json([
                        'success' => false,
                        'message' => 'Access denied'
                    ], 403),
                    
                    default => response()->json([
                        'success' => false,
                        'message' => config('app.debug') ? $e->getMessage() : 'Server error occurred'
                    ], 500)
                };
            }
        });
    })->create();
