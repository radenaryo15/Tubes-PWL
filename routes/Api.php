<?php

use App\Http\Controllers\Api\AuthController as ApiAuthController;
use App\Http\Controllers\Api\CategoryController as ApiCategoryController;
use App\Http\Controllers\Api\OrderController as ApiOrderController;
use App\Http\Controllers\Api\ProductController as ApiProductController;
use App\Http\Controllers\Api\StockLogController as ApiStockLogController;
use Illuminate\Support\Facades\Route;
//tes
Route::prefix('v1')->group(function () {
    Route::post('auth/register', [ApiAuthController::class, 'register']);
    Route::post('auth/login', [ApiAuthController::class, 'login']);
    Route::post('auth/logout', [ApiAuthController::class, 'logout']);
    Route::get('users', [ApiAuthController::class, 'users']);

    Route::apiResource('categories', ApiCategoryController::class)->only(['index', 'store']);
    Route::apiResource('products', ApiProductController::class);
    Route::apiResource('orders', ApiOrderController::class);
    Route::get('stock-logs', [ApiStockLogController::class, 'index']);
});