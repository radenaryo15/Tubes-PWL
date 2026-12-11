<?php

use App\Http\Controllers\Api\CategoryController as ApiCategoryController;
use App\Http\Controllers\Api\OrderController as ApiOrderController;
use App\Http\Controllers\Api\ProductController as ApiProductController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    Route::apiResource('categories', ApiCategoryController::class)->only(['index', 'store']);
    Route::apiResource('products', ApiProductController::class);
    Route::apiResource('orders', ApiOrderController::class);
});