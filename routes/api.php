<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\SellerController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\PaymentController;

Route::get('/health', function () {
    return response()->json(['status' => 'healthy']);
});

// Public routes
Route::get('/categories', [\App\Http\Controllers\CategoryController::class, 'index']);
Route::get('/products', [ProductController::class, 'index']);
Route::get('/products/{slug}', [ProductController::class, 'show']);
Route::get('/shops/{slug}', [SellerController::class, 'showShop']);
Route::get('/shops/{slug}/products', [SellerController::class, 'getShopProducts']);

// Authentication routes
Route::post('/auth/register', [AuthController::class, 'register']);
Route::post('/auth/login', [AuthController::class, 'login']);
Route::post('/auth/logout', [AuthController::class, 'logout'])->middleware('auth:sanctum');
Route::get('/auth/me', [AuthController::class, 'me'])->middleware('auth:sanctum');

// Protected routes - Buyer
Route::middleware('auth:sanctum')->group(function () {
    // Orders
    Route::get('/orders', [OrderController::class, 'myOrders']);
    Route::post('/orders', [OrderController::class, 'create']);
    Route::get('/orders/{order}', [OrderController::class, 'show']);
    Route::post('/orders/{order}/cancel', [OrderController::class, 'cancel']);
    Route::post('/orders/{order}/track', [OrderController::class, 'track']);

    // Reviews
    Route::post('/reviews', [ReviewController::class, 'create']);
    Route::put('/reviews/{review}', [ReviewController::class, 'update']);
    Route::delete('/reviews/{review}', [ReviewController::class, 'delete']);

    // Wallet
    Route::get('/wallet', [\App\Http\Controllers\WalletController::class, 'show']);
    Route::get('/wallet/transactions', [\App\Http\Controllers\WalletController::class, 'transactions']);
    Route::post('/wallet/withdraw', [\App\Http\Controllers\WalletController::class, 'withdraw']);

    // Payment
    Route::post('/payment/paystack/initialize', [PaymentController::class, 'initializePaystack']);
    Route::post('/payment/paystack/verify', [PaymentController::class, 'verifyPaystack']);
});

// Protected routes - Seller
Route::middleware(['auth:sanctum', 'seller'])->group(function () {
    // Products
    Route::post('/seller/products', [ProductController::class, 'store']);
    Route::put('/seller/products/{product}', [ProductController::class, 'update']);
    Route::delete('/seller/products/{product}', [ProductController::class, 'delete']);
    Route::get('/seller/products', [ProductController::class, 'sellerProducts']);

    // Orders
    Route::get('/seller/orders', [OrderController::class, 'sellerOrders']);
    Route::put('/seller/orders/{order}/status', [OrderController::class, 'updateStatus']);

    // Shop
    Route::get('/seller/shop', [SellerController::class, 'myShop']);
    Route::put('/seller/shop', [SellerController::class, 'updateShop']);

    // Analytics
    Route::get('/seller/analytics', [SellerController::class, 'analytics']);
});

// Admin routes
Route::middleware(['auth:sanctum', 'admin'])->group(function () {
    Route::get('/admin/dashboard', [\App\Http\Controllers\Admin\AdminDashboardController::class, 'index']);
    Route::get('/admin/users', [\App\Http\Controllers\Admin\AdminDashboardController::class, 'getUsers']);
    Route::put('/admin/users/{user}/ban', [\App\Http\Controllers\Admin\AdminDashboardController::class, 'banUser']);
    Route::post('/admin/sellers/{seller}/approve', [\App\Http\Controllers\Admin\AdminDashboardController::class, 'approveSeller']);
    Route::get('/admin/orders/stats', [\App\Http\Controllers\Admin\AdminDashboardController::class, 'getOrderStats']);
    Route::get('/admin/revenue/stats', [\App\Http\Controllers\Admin\AdminDashboardController::class, 'getRevenueStats']);
    Route::get('/admin/sellers/top', [\App\Http\Controllers\Admin\AdminDashboardController::class, 'getTopSellers']);
    Route::get('/admin/products/top', [\App\Http\Controllers\Admin\AdminDashboardController::class, 'getTopProducts']);
    Route::get('/admin/transactions/recent', [\App\Http\Controllers\Admin\AdminDashboardController::class, 'getRecentTransactions']);
});
