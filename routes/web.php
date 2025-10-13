<?php

use Illuminate\Support\Facades\Route;
use App\Livewire\AdminLogin;
use App\Livewire\AdminDashboard;
use App\Livewire\AdminOrderManagement;
use App\Http\Controllers\Auth\AdminAuthController;

Route::get('/', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

// Vehicle search routes
Route::get('/search', [App\Http\Controllers\VehicleSearchController::class, 'search'])->name('vehicles.search');

// Brand routes for customer-facing website
Route::get('/brands', [App\Http\Controllers\BrandController::class, 'index'])->name('brands.index');
Route::get('/brands/{brand}', [App\Http\Controllers\BrandController::class, 'show'])->name('brands.show');

// Product detail route
Route::get('/product/{id}', [App\Http\Controllers\BrandController::class, 'showProduct'])->name('product.show');

// Static pages
Route::view('/about', 'about.index')->name('about');
Route::view('/contact', 'contact.index')->name('contact');

// Cart and Wishlist routes (require authentication)
Route::middleware('auth:customer')->group(function () {
    // Route::post('/product/{id}/add-to-cart', [App\Http\Controllers\BrandController::class, 'addToCart'])->name('product.addToCart');
    Route::post('/product/{id}/add-to-wishlist', [App\Http\Controllers\BrandController::class, 'addToWishlist'])->name('product.addToWishlist');
    
    // Cart and Wishlist pages
    Route::get('/cart', [App\Http\Controllers\CartController::class, 'index'])->name('cart.index');
    Route::get('/wishlist', [App\Http\Controllers\WishlistController::class, 'index'])->name('wishlist.index');
    
    // Cart management
    Route::patch('/cart/items/{item}', [App\Http\Controllers\CartController::class, 'updateQuantity'])->name('cart.updateQuantity');
    Route::delete('/cart/items/{item}', [App\Http\Controllers\CartController::class, 'removeItemWeb'])->name('cart.removeItem');
    Route::delete('/cart', [App\Http\Controllers\CartController::class, 'clearWeb'])->name('cart.clear');
    
    // Wishlist management
    Route::delete('/wishlist/items/{item}', [App\Http\Controllers\WishlistController::class, 'removeItemWeb'])->name('wishlist.removeItem');
    Route::post('/wishlist/{item}/move-to-cart', [App\Http\Controllers\WishlistController::class, 'moveToCartWeb'])->name('wishlist.moveToCart');
    
    // Checkout routes
    Route::get('/checkout', [App\Http\Controllers\CheckoutController::class, 'index'])->name('checkout.index');
    Route::post('/checkout', [App\Http\Controllers\CheckoutController::class, 'store'])->name('checkout.store');
    Route::get('/checkout/success/{order}', [App\Http\Controllers\CheckoutController::class, 'success'])->name('checkout.success');
    
    // Payment routes
    Route::get('/payment', [App\Http\Controllers\PaymentController::class, 'index'])->name('payment.index');
    Route::post('/payment/process', [App\Http\Controllers\PaymentController::class, 'process'])->name('payment.process');
    
    // Customer Orders
    Route::get('/my-orders', \App\Livewire\CustomerOrders::class)->name('customer.orders');
    
    // Individual Order Details
    Route::get('/my-orders/{order}', function ($orderId) {
        // For now, redirect to orders page - can be implemented later
        return redirect()->route('customer.orders');
    })->name('customer.orders.show');
});

// Override Fortify registration to handle email verification properly
Route::post('/register', [App\Http\Controllers\Auth\RegisterController::class, 'register']);

// Admin Authentication Routes with rate limiting
Route::prefix('admin')->group(function () {
    Route::get('/login', [AdminAuthController::class, 'showLoginForm'])->name('admin.login');
    Route::post('/login', [AdminAuthController::class, 'login'])->middleware('throttle:admin-login');
    Route::get('/two-factor-challenge', [AdminAuthController::class, 'showTwoFactorChallenge'])->name('admin.two-factor.challenge');
    Route::post('/two-factor-challenge', [AdminAuthController::class, 'twoFactorChallenge'])->name('admin.two-factor.login');
    Route::post('/logout', [AdminAuthController::class, 'logout'])->middleware('auth:admin')->name('admin.logout');
    Route::get('/logout', [AdminAuthController::class, 'logout'])->middleware('auth:admin')->name('admin.logout.get'); // For testing
});

// Social Authentication Routes (Customer only)
Route::prefix('auth')->group(function () {
    Route::get('/{provider}', [App\Http\Controllers\Auth\SocialAuthController::class, 'redirectToProvider'])
         ->name('auth.provider')
         ->where('provider', 'google|github|facebook');
    
    Route::get('/{provider}/callback', [App\Http\Controllers\Auth\SocialAuthController::class, 'handleProviderCallback'])
         ->name('auth.provider.callback')
         ->where('provider', 'google|github|facebook');
    
    Route::delete('/{provider}/disconnect', [App\Http\Controllers\Auth\SocialAuthController::class, 'disconnectProvider'])
         ->name('auth.provider.disconnect')
         ->middleware('auth:customer')
         ->where('provider', 'google|github|facebook');
});

// Admin routes with AdminMiddleware
Route::prefix('admin')->middleware(['auth.admin:admin', 'admin'])->group(function () {
    Route::get('/dashboard', [App\Http\Controllers\Admin\DashboardController::class, 'index'])->name('admin.dashboard');
    Route::get('/dashboard/stats', [App\Http\Controllers\Admin\DashboardController::class, 'getRealTimeStats'])->name('admin.dashboard.stats');
    Route::post('/dashboard/export', [App\Http\Controllers\Admin\DashboardController::class, 'exportData'])->name('admin.dashboard.export');
    
    Route::get('/products', \App\Livewire\ProductManagement::class)->name('admin.product-management');
    Route::get('/orders', \App\Livewire\AdminOrderManagement::class)->name('admin.order-management');
    Route::get('/orders-old', \App\Livewire\OrderManagement::class)->name('admin.order-management-old');
    Route::get('/orders-api', function () {
        return view('admin.orders-api');
    })->name('admin.order-management-api');
    Route::get('/customers', function () {
        return view('admin.customers');
    })->name('admin.customer-management');
    
    // Redirect old Livewire customer management to new HTML version
    Route::get('/customers-livewire', \App\Livewire\CustomerManagement::class)->name('admin.customer-management-livewire');
    
    // Admin settings
    Route::get('/settings', function () {
        return view('admin.settings');
    })->name('admin.settings');
    
    // Admin API token generation route for AJAX
    Route::post('/api-token', function () {
        $user = Auth::guard('admin')->user();
        if ($user && $user->user_type === 'admin') {
            // Delete existing tokens to prevent accumulation
            $user->tokens()->delete();
            
            // Create new API token with specific abilities
            $token = $user->createToken('admin-web-access', ['*'])->plainTextToken;
            
            return response()->json([
                'success' => true,
                'token' => $token,
                'user' => [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'user_type' => $user->user_type,
                    'role' => 'admin'
                ]
            ]);
        }
        
        return response()->json([
            'success' => false,
            'message' => 'Unauthorized'
        ], 401);
    })->name('admin.api-token');
    
    // Customer Management AJAX Routes (using web middleware)
    Route::prefix('customers')->group(function () {
        Route::get('/statistics', [App\Http\Controllers\Admin\CustomerController::class, 'statistics'])->name('admin.customers.statistics');
        Route::get('/list', [App\Http\Controllers\Admin\CustomerController::class, 'getCustomers'])->name('admin.customers.list');
        Route::post('/create', [App\Http\Controllers\Admin\CustomerController::class, 'store'])->name('admin.customers.store');
        Route::get('/{id}', [App\Http\Controllers\Admin\CustomerController::class, 'show'])->name('admin.customers.show');
        Route::put('/{id}', [App\Http\Controllers\Admin\CustomerController::class, 'update'])->name('admin.customers.update');
        Route::delete('/{id}', [App\Http\Controllers\Admin\CustomerController::class, 'destroy'])->name('admin.customers.delete');
    });

    Route::get('/analytics', \App\Livewire\DashboardAnalytics::class)->name('admin.analytics');
    Route::get('/settings', [App\Http\Controllers\Admin\SettingsController::class, 'index'])->name('admin.settings');
});

// Jetstream routes for customers (login, register, dashboard)
// These are automatically registered by Jetstream/Fortify
Route::middleware([
    'auth:customer',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
    // Default Jetstream dashboard (for customers)
    Route::get('/dashboard', \App\Livewire\CustomerDashboard::class)->name('dashboard');
    
    // Debug route to check authentication state
    Route::get('/debug-auth', function () {
        return response()->json([
            'customer_guard' => [
                'authenticated' => Auth::guard('customer')->check(),
                'user' => Auth::guard('customer')->user() ? Auth::guard('customer')->user()->toArray() : null
            ],
            'default_guard' => [
                'authenticated' => Auth::check(),
                'user' => Auth::user() ? Auth::user()->toArray() : null,
                'guard_name' => config('auth.defaults.guard')
            ],
            'web_guard' => [
                'authenticated' => Auth::guard('web')->check(),
                'user' => Auth::guard('web')->user() ? Auth::guard('web')->user()->toArray() : null
            ],
            'admin_guard' => [
                'authenticated' => Auth::guard('admin')->check(),
                'user' => Auth::guard('admin')->user() ? Auth::guard('admin')->user()->toArray() : null
            ]
        ]);
    })->name('debug.auth');
    
    // Override Jetstream profile route to use customer guard
    Route::get('/user/profile', function () {
        // Debug authentication state
        $customerUser = Auth::guard('customer')->user();
        $defaultUser = Auth::user();
        
        // Log debug information (will show in Laravel log)
        \Log::info('Profile Debug', [
            'customer_guard_user' => $customerUser ? $customerUser->toArray() : null,
            'default_guard_user' => $defaultUser ? $defaultUser->toArray() : null,
            'active_guards' => array_keys(config('auth.guards')),
            'default_guard' => config('auth.defaults.guard')
        ]);
        
        return view('profile.show');
    })->name('profile.show');
});
