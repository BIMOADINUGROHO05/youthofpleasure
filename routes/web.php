<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;

// Halaman utama langsung ke dashboard produk
Route::get('/', [ProductController::class, 'index'])->name('dashboard');

// Resource CRUD produk
Route::resource('products', ProductController::class);