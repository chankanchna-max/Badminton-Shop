<?php

use App\Http\Controllers\Customer\ProfileController;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AuthController;

use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\StockController;
use App\Http\Controllers\Admin\BannerController;
use App\Http\Controllers\Admin\DashboardController;

use App\Http\Controllers\Customer\ShopController;
use App\Http\Controllers\Customer\CartController;
use App\Http\Controllers\Customer\CheckoutController;
use App\Http\Controllers\Customer\OrderController;


// =====================================
// PUBLIC ROUTES
// =====================================

// Homepage
Route::get('/', [ShopController::class, 'index'])
    ->name('home');

// Shop Routes
Route::get('/shop', [ShopController::class, 'index'])
    ->name('shop.index');

Route::get('/shop/{product}', [ShopController::class, 'show'])
    ->name('shop.show');

// =====================================
// GUEST AUTHENTICATION
// =====================================

Route::middleware('guest')->group(function () {

    // Login
    Route::get('/login', [AuthController::class, 'loginForm'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.submit');

    // Register
    Route::get('/register', [AuthController::class, 'registerForm'])
        ->name('register');

    Route::post('/register', [AuthController::class, 'register'])
        ->name('register.submit');

});

// =====================================
// AUTHENTICATED USERS
// =====================================

Route::middleware('auth')->group(function () {

    // Logout
    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');
        
    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])
    ->name('profile.password.update');


    // =====================================
    // ADMIN ROUTES
    // =====================================

    Route::middleware('role:admin')
        ->prefix('admin')
        ->name('admin.')
        ->group(function () {

            // Admin Dashboard
            Route::get('/dashboard', [DashboardController::class, 'index'])
                ->name('dashboard');

            // Category Management
            Route::resource('categories', CategoryController::class);

            // Product Management
            Route::resource('products', ProductController::class);

            // Order Management
            Route::get('/orders', [AdminOrderController::class, 'index'])
                ->name('orders.index');

            Route::get('/orders/{order}', [AdminOrderController::class, 'show'])
                ->name('orders.show');

            Route::patch('/orders/{order}/status', [AdminOrderController::class, 'updateStatus'])
                ->name('orders.updateStatus');

            Route::patch('/orders/{order}/payment', [AdminOrderController::class, 'updatePayment'])
                ->name('orders.updatePayment');

            // Stock Management - Day 9
            Route::get('/stock', [StockController::class, 'index'])
                ->name('stock.index');

            Route::get('/stock/create', [StockController::class, 'create'])
                ->name('stock.create');

            Route::post('/stock', [StockController::class, 'store'])
                ->name('stock.store');

            // Banner Management - Day 10
            Route::resource('banners', BannerController::class)
                ->except(['show']);

        });


    // =====================================
    // CUSTOMER ROUTES
    // =====================================

    Route::middleware('role:customer')->group(function () {

        // Customer Dashboard
        Route::prefix('customer')
            ->name('customer.')
            ->group(function () {

                Route::view('/dashboard', 'customer.dashboard')
                    ->name('dashboard');

            });

        // Cart Routes
        Route::prefix('cart')
            ->name('cart.')
            ->group(function () {

                Route::get('/', [CartController::class, 'index'])
                    ->name('index');

                Route::post('/add/{product}', [CartController::class, 'add'])
                    ->name('add');

                Route::put('/update/{id}', [CartController::class, 'update'])
                    ->name('update');

                Route::delete('/remove/{id}', [CartController::class, 'remove'])
                    ->name('remove');

                Route::delete('/clear', [CartController::class, 'clear'])
                    ->name('clear');

            });

        // Checkout Routes
        Route::get('/checkout', [CheckoutController::class, 'index'])
            ->name('checkout.index');

        Route::post('/checkout', [CheckoutController::class, 'store'])
            ->name('checkout.store');

        Route::get('/checkout/success/{order}', [CheckoutController::class, 'success'])
            ->name('checkout.success');

        // Customer Order History
        Route::get('/orders', [OrderController::class, 'index'])
            ->name('orders.index');

        Route::get('/orders/{order}', [OrderController::class, 'show'])
            ->name('orders.show');

        // Customer Profile
        Route::get('/profile', [ProfileController::class, 'edit'])
            ->name('profile.edit');

        Route::put('/profile', [ProfileController::class, 'update'])
            ->name('profile.update');

    });

});
