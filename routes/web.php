<?php

use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PageController::class, 'index'])->name('web.home');
Route::get('/about', [PageController::class, 'about'])->name('web.about');
Route::get('/pesanan', [PageController::class, 'orders'])->name('web.orders');
Route::post('/pesanan', [PageController::class, 'storeOrder'])->name('web.orders.store');
Route::patch('/pesanan/{order}/verifikasi', [PageController::class, 'verifyOrder'])->name('web.orders.verify');