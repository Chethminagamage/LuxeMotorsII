<?php

use Illuminate\Support\Facades\Route;
use App\Livewire\AdminLogin;
use App\Livewire\AdminDashboard;
use App\Http\Controllers\Auth\AdminAuthController;

Route::get('/', function () {
    return view('home');
})->name('home');

// Admin Authentication Routes
Route::prefix('admin')->group(function () {
    Route::get('/login', [AdminAuthController::class, 'showLoginForm'])->name('admin.login');
    Route::post('/login', [AdminAuthController::class, 'login']);
    Route::post('/logout', [AdminAuthController::class, 'logout'])->middleware('auth')->name('admin.logout');
});

// Admin routes with AdminMiddleware
Route::prefix('admin')->middleware(['admin'])->group(function () {
    Route::get('/dashboard', [App\Http\Controllers\Admin\DashboardController::class, 'index'])->name('admin.dashboard');
    Route::get('/dashboard/stats', [App\Http\Controllers\Admin\DashboardController::class, 'getRealTimeStats'])->name('admin.dashboard.stats');
    Route::post('/dashboard/export', [App\Http\Controllers\Admin\DashboardController::class, 'exportData'])->name('admin.dashboard.export');
    
    Route::get('/products', \App\Livewire\ProductManagement::class)->name('admin.product-management');
    Route::get('/orders', \App\Livewire\OrderManagement::class)->name('admin.order-management');
    Route::get('/customers', function () {
        return view('admin.customers');
    })->name('admin.customer-management');
    
    // Customer Management AJAX Routes (using web middleware)
    Route::prefix('customers')->group(function () {
        Route::get('/statistics', [App\Http\Controllers\Admin\CustomerController::class, 'statistics'])->name('admin.customers.statistics');
        Route::get('/list', [App\Http\Controllers\Admin\CustomerController::class, 'getCustomers'])->name('admin.customers.list');
        Route::post('/create', [App\Http\Controllers\Admin\CustomerController::class, 'store'])->name('admin.customers.store');
        Route::get('/{id}', [App\Http\Controllers\Admin\CustomerController::class, 'show'])->name('admin.customers.show');
        Route::put('/{id}', [App\Http\Controllers\Admin\CustomerController::class, 'update'])->name('admin.customers.update');
        Route::delete('/{id}', [App\Http\Controllers\Admin\CustomerController::class, 'destroy'])->name('admin.customers.destroy');
    });

    Route::get('/analytics', \App\Livewire\DashboardAnalytics::class)->name('admin.analytics');
    Route::get('/settings', \App\Livewire\AdminSettings::class)->name('admin.settings');
});

// Jetstream routes for customers (login, register, dashboard)
// These are automatically registered by Jetstream/Fortify
Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
    // Default Jetstream dashboard (for customers)
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');
});
