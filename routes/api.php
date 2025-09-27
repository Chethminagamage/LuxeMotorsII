<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\WishlistController;

/*
|--------------------------------------------------------------------------
| API Routes - Laravel Sanctum Authentication
|--------------------------------------------------------------------------
*/

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// Test endpoint to debug customer loading
Route::get('/test-customer-api', function() {
    $customers = \App\Models\User::whereNull('user_type')
        ->orWhere('user_type', '!=', 'admin')
        ->select(['id', 'name', 'email', 'created_at', 'updated_at', 'email_verified_at'])
        ->orderBy('created_at', 'desc')
        ->paginate(10);
    
    return response()->json([
        'success' => true,
        'message' => 'Test successful',
        'customer_count' => $customers->total(),
        'customers' => $customers->items(),
        'auth_user' => auth()->user() ? auth()->user()->email : 'not authenticated'
    ]);
});

Route::prefix('v1')->group(function () {
    // Public authentication routes
    Route::post('/auth/login', [AuthController::class, 'login']);
    Route::post('/auth/logout', [AuthController::class, 'logout'])->middleware('auth:sanctum');

    // Protected customer API routes
    Route::middleware('auth:sanctum')->group(function () {
        // Product Routes
        Route::get('/products', [ProductController::class, 'index']);
        Route::get('/products/{product}', [ProductController::class, 'show']);
        Route::post('/products', [ProductController::class, 'store']);
        Route::put('/products/{product}', [ProductController::class, 'update']);
        Route::delete('/products/{product}', [ProductController::class, 'destroy']);

        // Customer Routes
        Route::apiResource('customers', CustomerController::class);
        Route::get('/customers/{customer}/addresses', [CustomerController::class, 'addresses']);
        Route::get('/customers/{customer}/orders', [CustomerController::class, 'orders']);

        // Cart Routes
        Route::get('/cart', [CartController::class, 'show']);
        Route::post('/cart/items', [CartController::class, 'addItem']);
        Route::put('/cart/items/{cartItem}', [CartController::class, 'updateItem']);
        Route::delete('/cart/items/{cartItem}', [CartController::class, 'removeItem']);
        Route::delete('/cart', [CartController::class, 'clear']);
        Route::get('/cart/summary', [CartController::class, 'summary']);

        // Wishlist Routes
        Route::get('/wishlist', [WishlistController::class, 'show']);
        Route::post('/wishlist/items', [WishlistController::class, 'addItem']);
        Route::delete('/wishlist/items/{wishlistItem}', [WishlistController::class, 'removeItem']);
        Route::delete('/wishlist', [WishlistController::class, 'clear']);
        Route::get('/wishlist/check/{product}', [WishlistController::class, 'checkProduct']);
        Route::post('/wishlist/items/{wishlistItem}/move-to-cart', [WishlistController::class, 'moveToCart']);

        // Order Routes
        Route::get('/orders', [OrderController::class, 'index']);
        Route::post('/orders', [OrderController::class, 'store']);
        Route::get('/orders/{order}', [OrderController::class, 'show']);
        Route::delete('/orders/{order}', [OrderController::class, 'cancel']);
    });
});

/*
|--------------------------------------------------------------------------
| Admin API Routes - Token-Based Authentication for AJAX/Axios
|--------------------------------------------------------------------------
*/

// Admin token generation route (session-based auth to get API token)
Route::middleware(['web', 'auth', 'admin'])->prefix('v1/admin')->group(function () {
    Route::post('/auth/token', function () {
        $user = auth()->user();
        
        // Delete existing tokens to prevent token accumulation
        $user->tokens()->delete();
        
        // Create new API token with admin abilities
        $token = $user->createToken('admin-api-token', ['admin:*'])->plainTextToken;
        
        return response()->json([
            'success' => true,
            'token' => $token,
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'role' => 'admin'
            ]
        ]);
    });
});

// Protected Admin API Routes (Bearer token authentication)
Route::middleware(['auth:sanctum', 'admin'])->prefix('v1/admin')->group(function () {
    // Customer Management CRUD - RESTful API following lecture standards
    Route::get('/customers-stats', [\App\Http\Controllers\Api\Admin\CustomerApiController::class, 'statistics']);
    Route::apiResource('customers', \App\Http\Controllers\Api\Admin\CustomerApiController::class);
});

