<?php

use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PageController::class, 'index'])->name('web.home');
Route::get('/dashboard', [PageController::class, 'dashboard'])->name('web.dashboard');
Route::get('/about', [PageController::class, 'about'])->name('web.about');

// Pesanan
Route::get('/pesanan', [PageController::class, 'orders'])->name('web.orders');
Route::post('/pesanan', [PageController::class, 'storeOrder'])->name('web.orders.store');
Route::patch('/pesanan/{order}/verifikasi', [PageController::class, 'verifyOrder'])->name('web.orders.verify');
Route::patch('/pesanan/{order}/selesai', [PageController::class, 'completeOrder'])->name('web.orders.complete');
Route::get('/pesanan', [PageController::class, 'orders'])->name('web.orders');
Route::post('/pesanan', [PageController::class, 'storeOrder'])->name('web.orders.store');
Route::patch('/pesanan/{order}/verifikasi', [PageController::class, 'verifyOrder'])->name('web.orders.verify');
Route::patch('/pesanan/{order}/selesai', [PageController::class, 'completeOrder'])->name('web.orders.complete');
Route::patch('/pesanan/{order}/batal', [PageController::class, 'cancelOrder'])->name('web.orders.cancel');

// Kelola Produk (Tampil, Tambah, Update, Hapus, Restock)
Route::get('/admin/produk', [PageController::class, 'adminProducts'])->name('web.admin.products');
Route::post('/admin/produk', [PageController::class, 'storeProduct'])->name('web.admin.products.store');
Route::get('/admin/produk/{product}/edit', [PageController::class, 'editProduct'])->name('web.admin.products.edit');
Route::put('/admin/produk/{product}', [PageController::class, 'updateProduct'])->name('web.admin.products.update');
Route::delete('/admin/produk/{product}', [PageController::class, 'destroyProduct'])->name('web.admin.products.destroy');
Route::patch('/admin/produk/{product}/restock', [PageController::class, 'restockProduct'])->name('web.admin.products.restock');

// Kelola Data User (Tampil, Tambah, Update, Hapus)
Route::get('/admin/users', [PageController::class, 'adminUsers'])->name('web.admin.users');
Route::post('/admin/users', [PageController::class, 'storeUser'])->name('web.admin.users.store');
Route::get('/admin/users/{user}/edit', [PageController::class, 'editUser'])->name('web.admin.users.edit');
Route::put('/admin/users/{user}', [PageController::class, 'updateUser'])->name('web.admin.users.update');
Route::delete('/admin/users/{user}', [PageController::class, 'destroyUser'])->name('web.admin.users.destroy');

// Autentikasi
Route::get('/login', [PageController::class, 'loginForm'])->name('web.login');
Route::post('/login', [PageController::class, 'login'])->name('web.login.post');
Route::post('/quick-login/{user}', [PageController::class, 'quickLogin'])->name('web.quick-login');
Route::post('/logout', [PageController::class, 'logout'])->name('web.logout');

Route::get('/register', [PageController::class, 'registerForm'])->name('web.register');
Route::post('/register', [PageController::class, 'register'])->name('web.register.post');
