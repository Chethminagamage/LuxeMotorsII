<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\WishlistController;

// MongoDB Controllers
use App\Http\Controllers\API\MongoDB\ProductController as MongoProductController;
use App\Http\Controllers\API\MongoDB\ProductReviewController;
use App\Http\Controllers\API\MongoDB\ProductAnalyticsController;
use App\Http\Controllers\API\MongoDB\SearchController;

// Integrated API Controllers
use App\Http\Controllers\Api\MongoProductController as ApiMongoProductController;
use App\Http\Controllers\Api\IntegratedOrderController;

/*
|--------------------------------------------------------------------------
| API Routes - Laravel Sanctum Authentication
|--------------------------------------------------------------------------
*/

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');


Route::prefix('v1')->middleware('throttle:api')->group(function () {
    // Public authentication routes with stricter rate limiting
    Route::post('/auth/login', [AuthController::class, 'login'])->middleware('throttle:api-auth');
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
Route::middleware(['web', 'auth:admin', 'admin'])->prefix('v1/admin')->group(function () {
    Route::post('/auth/token', function () {
        $user = auth()->guard('admin')->user();
        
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
    // Customer Management CRUD - RESTful API
    Route::get('/customers-stats', [\App\Http\Controllers\Api\Admin\CustomerApiController::class, 'statistics']);
    Route::apiResource('customers', \App\Http\Controllers\Api\Admin\CustomerApiController::class)->names([
        'index' => 'admin.customers.api.index',
        'store' => 'admin.customers.api.store',
        'show' => 'admin.customers.api.show',
        'update' => 'admin.customers.api.update',
        'destroy' => 'admin.customers.api.destroy'
    ]);
    
    // Order Management CRUD - Admin order management with full control
    Route::apiResource('orders', \App\Http\Controllers\Api\OrderController::class);
    Route::patch('/orders/{order}/status', [\App\Http\Controllers\Api\OrderController::class, 'updateStatus']);
});

// MongoDB NoSQL API Routes - Demonstrating CRUD operations for marking criteria
Route::prefix('v1/mongodb')->middleware('auth:sanctum')->group(function () {
    
    // Product Reviews MongoDB CRUD
    Route::apiResource('reviews', \App\Http\Controllers\Api\MongoDB\ProductReviewController::class);
    Route::get('reviews/product/{productId}', [\App\Http\Controllers\Api\MongoDB\ProductReviewController::class, 'getProductReviews']);
    Route::get('reviews-analytics', [\App\Http\Controllers\Api\MongoDB\ProductReviewController::class, 'getAnalytics']);
    Route::post('reviews/{id}/helpful', [\App\Http\Controllers\Api\MongoDB\ProductReviewController::class, 'markHelpful']);
    Route::post('reviews/search', [\App\Http\Controllers\Api\MongoDB\ProductReviewController::class, 'search']);

    // Product Analytics MongoDB CRUD
    Route::get('analytics', [\App\Http\Controllers\Api\MongoDB\ProductAnalyticsController::class, 'index']);
    Route::post('analytics/view', [\App\Http\Controllers\Api\MongoDB\ProductAnalyticsController::class, 'recordView']);
    Route::post('analytics/cart', [\App\Http\Controllers\Api\MongoDB\ProductAnalyticsController::class, 'recordCartAddition']);
    Route::post('analytics/purchase', [\App\Http\Controllers\Api\MongoDB\ProductAnalyticsController::class, 'recordPurchase']);
    Route::get('analytics/product/{productId}', [\App\Http\Controllers\Api\MongoDB\ProductAnalyticsController::class, 'getProductAnalytics']);
    Route::get('analytics/top-products', [\App\Http\Controllers\Api\MongoDB\ProductAnalyticsController::class, 'getTopProducts']);
    Route::get('analytics/conversion', [\App\Http\Controllers\Api\MongoDB\ProductAnalyticsController::class, 'getConversionFunnel']);
    Route::put('analytics/{id}', [\App\Http\Controllers\Api\MongoDB\ProductAnalyticsController::class, 'update']);
    Route::delete('analytics/{id}', [\App\Http\Controllers\Api\MongoDB\ProductAnalyticsController::class, 'destroy']);

    // Search Query Analytics MongoDB CRUD
    Route::apiResource('search-queries', \App\Http\Controllers\Api\MongoDB\SearchQueryController::class);
    Route::get('search-queries/popular', [\App\Http\Controllers\Api\MongoDB\SearchQueryController::class, 'getPopularQueries']);
    Route::get('search-queries/no-results', [\App\Http\Controllers\Api\MongoDB\SearchQueryController::class, 'getNoResultQueries']);
    Route::get('search-queries/metrics', [\App\Http\Controllers\Api\MongoDB\SearchQueryController::class, 'getSearchMetrics']);
    Route::get('search-queries/autocomplete', [\App\Http\Controllers\Api\MongoDB\SearchQueryController::class, 'getAutocompleteSuggestions']);
    Route::get('search-queries/insights', [\App\Http\Controllers\Api\MongoDB\SearchQueryController::class, 'getSearchInsights']);

    // MongoDB Product Management - Complete CRUD System for Marking Criteria
    Route::prefix('products')->group(function () {
        // Core CRUD operations
        Route::get('/', [MongoProductController::class, 'index']);                    // GET /api/v1/mongodb/products
        Route::post('/', [MongoProductController::class, 'store']);                   // POST /api/v1/mongodb/products
        Route::get('/{id}', [MongoProductController::class, 'show']);                 // GET /api/v1/mongodb/products/{id}
        Route::put('/{id}', [MongoProductController::class, 'update']);               // PUT /api/v1/mongodb/products/{id}
        Route::delete('/{id}', [MongoProductController::class, 'destroy']);           // DELETE /api/v1/mongodb/products/{id}
        
        // Advanced product operations
        Route::get('/search/query', [MongoProductController::class, 'search']);       // GET /api/v1/mongodb/products/search/query?q=bmw
        Route::get('/featured/list', [MongoProductController::class, 'featured']);    // GET /api/v1/mongodb/products/featured/list
        Route::get('/categories/all', [MongoProductController::class, 'categories']); // GET /api/v1/mongodb/products/categories/all
        Route::get('/statistics/overview', [MongoProductController::class, 'statistics']); // GET /api/v1/mongodb/products/statistics/overview
        Route::get('/brand/{brand}', [MongoProductController::class, 'byBrand']);     // GET /api/v1/mongodb/products/brand/BMW
        Route::get('/{id}/similar', [MongoProductController::class, 'similar']);      // GET /api/v1/mongodb/products/{id}/similar
        Route::post('/{id}/inquiry', [MongoProductController::class, 'recordInquiry']); // POST /api/v1/mongodb/products/{id}/inquiry
        
        // Bulk operations
        Route::patch('/bulk/status', [MongoProductController::class, 'bulkUpdateStatus']); // PATCH /api/v1/mongodb/products/bulk/status
        
        // Data management
        Route::get('/export/data', [MongoProductController::class, 'export']);        // GET /api/v1/mongodb/products/export/data
    });
});

// Public MongoDB Demonstration Routes (no auth required for testing)
Route::prefix('v1/public/mongodb')->group(function () {
    Route::get('/products', [MongoProductController::class, 'index']);
    Route::get('/products/statistics', [MongoProductController::class, 'statistics']);
    Route::get('/products/categories', [MongoProductController::class, 'categories']);
    Route::get('/products/search', [MongoProductController::class, 'search']);

});

/*
|--------------------------------------------------------------------------
| Integrated Database API Routes (MongoDB + MySQL)
|--------------------------------------------------------------------------
| These routes handle cross-database operations between MongoDB products
| and MySQL orders/customers using the hybrid approach
*/

Route::prefix('v1/integrated')->middleware('auth:sanctum')->group(function () {
    
    // MongoDB Product API - Customer-facing product catalog
    Route::prefix('products')->group(function () {
        Route::get('/', [ApiMongoProductController::class, 'index']);
        Route::get('/featured', [ApiMongoProductController::class, 'featured']);
        Route::get('/filters', [ApiMongoProductController::class, 'filters']);
        Route::get('/{id}', [ApiMongoProductController::class, 'show']);
        Route::get('/{id}/recommendations', [ApiMongoProductController::class, 'recommendations']);
        Route::post('/{id}/reviews', [ApiMongoProductController::class, 'addReview']);
    });
    
    // Integrated Orders API - MongoDB products with MySQL orders
    Route::prefix('orders')->group(function () {
        Route::post('/', [IntegratedOrderController::class, 'createOrder']);
        Route::get('/{orderId}', [IntegratedOrderController::class, 'getOrder']);
        Route::get('/customer/{customerId}', [IntegratedOrderController::class, 'getCustomerOrders']);
    });
    
    // Analytics and Integration Monitoring
    Route::get('/analytics/product-sales', [IntegratedOrderController::class, 'getProductSalesAnalytics']);
    Route::get('/analytics/integration-stats', [IntegratedOrderController::class, 'getIntegrationStats']);
    Route::get('/system/validate-consistency', [IntegratedOrderController::class, 'validateConsistency']);
});

// Public Integrated API Routes (no auth required for demo/testing)
Route::prefix('v1/public/integrated')->group(function () {
    Route::get('/products', [ApiMongoProductController::class, 'index']);
    Route::get('/products/featured', [ApiMongoProductController::class, 'featured']);
    Route::get('/products/filters', [ApiMongoProductController::class, 'filters']);
    Route::get('/products/{id}', [ApiMongoProductController::class, 'show']);
    Route::get('/analytics/integration-stats', [IntegratedOrderController::class, 'getIntegrationStats']);
});

