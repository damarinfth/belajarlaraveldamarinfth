<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BerandaController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CategoryController;

// Halaman Beranda
Route::get('/', [BerandaController::class, 'index']);

// Halaman Contact
Route::view('/contact', 'pages.contact');

// Halaman Product
Route::get('/product', [ProductController::class, 'index']);

// Halaman Tambah Product
Route::get('/product/addProduct', [ProductController::class, 'addProduct']);

// Memasukkan data dari form ke dalam database
Route::post('/product', [ProductController::class, 'store']);

// Menampilkan detail produk
Route::get('/product/{id}', [ProductController::class, 'show']);

// Menampilkan form edit produk
Route::get('/product/{id}/edit', [ProductController::class, 'edit']);

// Menyimpan perubahan data produk
Route::put('/product/{id}', [ProductController::class, 'update']);

// Menghapus data produk
Route::delete('/product/{id}', [ProductController::class, 'destroy']);

// Halaman Kategori Produk
Route::resource('/category', CategoryController::class);
