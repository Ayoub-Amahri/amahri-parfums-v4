<?php
use App\Http\Controllers\Admin\ProductController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Middleware\EnsureAdmin;

Route::get('/', function () {
    return view('welcome');
});

Route::prefix('admin')->group(function () {

    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->middleware('throttle:5,1')
        ->name('admin.login');

    Route::post('/logout', [AuthController::class, 'logout'])
        ->middleware('auth')
        ->name('admin.logout');

    Route::middleware(EnsureAdmin::class)->group(function () {

    Route::get('/products', [ProductController::class, 'index'])
    ->name('admin.products');

Route::post('/products', [ProductController::class, 'store'])
    ->name('admin.products.store');

Route::put('/products/{product}', [ProductController::class, 'update'])
    ->name('admin.products.update');

Route::delete('/products/{product}', [ProductController::class, 'destroy'])
    ->name('admin.products.destroy');

        Route::get('/', [DashboardController::class, 'index'])
            ->name('admin.dashboard');

        Route::get('/orders', [OrderController::class, 'index'])
            ->name('admin.orders');

        Route::patch('/orders/{order}/status', [OrderController::class, 'updateStatus'])
            ->name('admin.orders.status');

    });
});