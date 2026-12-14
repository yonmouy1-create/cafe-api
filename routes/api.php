<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\FavoriteController;
use App\Http\Controllers\MenuItemController;
use App\Http\Controllers\OrderController;
use Illuminate\Support\Facades\Route;

// ---- Public (menu browsing) ----
// Serves public/images/* through the API so Flutter web gets CORS headers
// (php artisan serve returns static files without them).
Route::get('images/{file}', function (string $file) {
    $path = public_path('images/'.basename($file));
    abort_unless(is_file($path), 404);

    return response()->file($path, ['Cache-Control' => 'public, max-age=3600']);
})->where('file', '[A-Za-z0-9._-]+');

Route::post('register', [AuthController::class, 'register']);
Route::post('login', [AuthController::class, 'login']);
Route::get('avatars/{file}', [AuthController::class, 'avatar'])->where('file', '[A-Za-z0-9._-]+');

Route::get('categories', [CategoryController::class, 'index']);
Route::get('categories/{category}', [CategoryController::class, 'show']);
Route::get('menu-items', [MenuItemController::class, 'index']);
Route::get('menu-items/{menuItem}', [MenuItemController::class, 'show']);

// ---- Authenticated customer ----
Route::middleware('auth:sanctum')->group(function () {
    Route::post('logout', [AuthController::class, 'logout']);
    Route::get('me', [AuthController::class, 'me']);
    Route::put('me', [AuthController::class, 'update']);
        Route::post('me/avatar', [AuthController::class, 'uploadAvatar']);
    Route::delete('me/avatar', [AuthController::class, 'deleteAvatar']);

    Route::get('favorites', [FavoriteController::class, 'index']);
    Route::post('menu-items/{menuItem}/favorite', [FavoriteController::class, 'toggle']);

    Route::get('cart', [CartController::class, 'show']);
    Route::post('cart', [CartController::class, 'store']);
    Route::delete('cart', [CartController::class, 'clear']);
    Route::put('cart/{cartItem}', [CartController::class, 'update']);
    Route::delete('cart/{cartItem}', [CartController::class, 'destroy']);

    Route::get('orders', [OrderController::class, 'index']);
    Route::post('orders', [OrderController::class, 'store']);
    Route::get('orders/{order}', [OrderController::class, 'show']);
    Route::post('orders/{order}/cancel', [OrderController::class, 'cancel']);

    // ---- Admin / staff ----
    Route::middleware('admin')->group(function () {
        Route::post('categories', [CategoryController::class, 'store']);
        Route::put('categories/{category}', [CategoryController::class, 'update']);
        Route::delete('categories/{category}', [CategoryController::class, 'destroy']);

        Route::post('menu-items', [MenuItemController::class, 'store']);
        Route::put('menu-items/{menuItem}', [MenuItemController::class, 'update']);
        Route::delete('menu-items/{menuItem}', [MenuItemController::class, 'destroy']);

        Route::put('orders/{order}/status', [OrderController::class, 'updateStatus']);
    });
});