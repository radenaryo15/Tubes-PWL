<?php

use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PageController::class, 'index'])->name('web.home');
Route::get('/about', [PageController::class, 'about'])->name('web.about');
Route::get('/pesanan', [PageController::class, 'orders'])->name('web.orders');
Route::post('/pesanan', [PageController::class, 'storeOrder'])->name('web.orders.store');
Route::patch('/pesanan/{order}/verifikasi', [PageController::class, 'verifyOrder'])->name('web.orders.verify');
Route::patch('/pesanan/{order}/selesai', [PageController::class, 'completeOrder'])->name('web.orders.complete');

Route::get('/admin/produk', [PageController::class, 'adminProducts'])->name('web.admin.products');
Route::post('/admin/produk', [PageController::class, 'storeProduct'])->name('web.admin.products.store');
Route::patch('/admin/produk/{product}/restock', [PageController::class, 'restockProduct'])->name('web.admin.products.restock');

Route::get('/login', [PageController::class, 'loginForm'])->name('web.login');
Route::post('/login', [PageController::class, 'login'])->name('web.login.post');
Route::post('/quick-login/{user}', [PageController::class, 'quickLogin'])->name('web.quick-login');
Route::post('/logout', [PageController::class, 'logout'])->name('web.logout');

Route::get('/register', [PageController::class, 'registerForm'])->name('web.register');
Route::post('/register', [PageController::class, 'register'])->name('web.register.post');