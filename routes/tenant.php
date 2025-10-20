<?php

declare(strict_types=1);

use App\Http\Controllers\Tenant\AuthController;
use App\Http\Controllers\Tenant\RegisterController;
use App\Http\Controllers\Tenant\DashboardController;
use App\Http\Controllers\Tenant\CartController;
use App\Http\Controllers\Tenant\ShopController;
use App\Http\Controllers\Tenant\ProductController;
use App\Http\Controllers\Tenant\OrderController;
use Illuminate\Support\Facades\Route;
use Stancl\Tenancy\Middleware\InitializeTenancyByDomain;
use Stancl\Tenancy\Middleware\PreventAccessFromCentralDomains;

/*
|--------------------------------------------------------------------------
| Tenant Routes
|--------------------------------------------------------------------------
|
| Here you can register the tenant routes for your application.
| These routes are loaded by the TenantRouteServiceProvider.
|
| Feel free to customize them however you want. Good luck!
|
*/

Route::middleware([
    'web',
    InitializeTenancyByDomain::class,
    PreventAccessFromCentralDomains::class,
])->group(function () {
    
    // Public routes (guest only)
    Route::middleware('guest')->group(function () {
        Route::get('/', function () {
            return redirect()->route('tenant.login');
        });
        
        Route::get('/login', [AuthController::class, 'showLogin'])->name('tenant.login');
        Route::post('/login', [AuthController::class, 'login'])->name('tenant.login.store');
        
        Route::get('/register', [RegisterController::class, 'showRegister'])->name('tenant.register');
        Route::post('/register', [RegisterController::class, 'register'])->name('tenant.register.store');
    });

    // Authenticated routes
    Route::middleware('auth')->group(function () {
        Route::post('/logout', [AuthController::class, 'logout'])->name('tenant.logout');
        Route::get('/user', [AuthController::class, 'user'])->name('tenant.user');
        
        // Dashboard (accessible by all authenticated users)
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('tenant.dashboard');
        
        // Admin only routes
        Route::middleware('role:admin')->prefix('admin')->name('admin.')->group(function () {
            // User management - Coming soon
            Route::get('/users', function () {
                return 'User management - Coming soon';
            })->name('users.index');
            
            // Product management
            Route::resource('products', ProductController::class);
            Route::patch('/products/{product}/toggle-status', [ProductController::class, 'toggleStatus'])->name('products.toggle-status');
            Route::post('/products/bulk-action', [ProductController::class, 'bulkAction'])->name('products.bulk-action');
            
            // Order management
            Route::get('/orders', [OrderController::class, 'adminIndex'])->name('orders.index');
            Route::patch('/orders/{order}/status', [OrderController::class, 'updateStatus'])->name('orders.update-status');
        });
        
        // Customer routes
        Route::middleware('role:customer,admin')->group(function () {
            // Shop routes
            Route::get('/shop', [ShopController::class, 'index'])->name('tenant.shop.index');
            Route::get('/shop/category/{category}', [ShopController::class, 'category'])->name('tenant.shop.category');
            Route::get('/shop/search', [ShopController::class, 'search'])->name('tenant.shop.search');
            Route::get('/shop/product/{product}', [ShopController::class, 'show'])->name('tenant.shop.show');
            
            // Cart routes
            Route::get('/cart', [CartController::class, 'index'])->name('tenant.cart.index');
            Route::post('/cart/add', [CartController::class, 'add'])->name('tenant.cart.add');
            Route::patch('/cart/{cartItem}', [CartController::class, 'update'])->name('tenant.cart.update');
            Route::delete('/cart/{cartItem}', [CartController::class, 'remove'])->name('tenant.cart.remove');
            Route::delete('/cart', [CartController::class, 'clear'])->name('tenant.cart.clear');
            Route::get('/cart/count', [CartController::class, 'count'])->name('tenant.cart.count');
            
            // Orders
            Route::get('/orders', [OrderController::class, 'index'])->name('tenant.orders.index');
            Route::get('/orders/{order}', [OrderController::class, 'show'])->name('tenant.orders.show');
            Route::get('/checkout', [OrderController::class, 'checkout'])->name('tenant.orders.checkout');
            Route::post('/orders', [OrderController::class, 'store'])->name('tenant.orders.store');
            Route::patch('/orders/{order}/cancel', [OrderController::class, 'cancel'])->name('tenant.orders.cancel');
        });
    });
});
