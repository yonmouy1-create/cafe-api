<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\MenuItemController;
use App\Http\Controllers\OrderController;
use Illuminate\Support\Facades\Route;

Route::apiResource('categories', CategoryController::class)->only(['index', 'store']);
Route::apiResource('menu-items', MenuItemController::class)
    ->parameters(['menu-items' => 'menuItem']);

Route::get('orders', [OrderController::class, 'index']);
Route::post('orders', [OrderController::class, 'store']);
Route::put('orders/{order}/status', [OrderController::class, 'updateStatus']);