<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/product', function () {
    return view('product');
});

Route::get('/home', function () {
    return view('home');
});

Route::get('/detail', function () {
    return view('detail');
});

Route::get('/about', function () {
    return view('about');
});
Route::get('/home', [ProductController::class, 'index'])->name('home');
// Hapus route botolKaca yang mengarah ke detail, cukup gunakan ini:
Route::get('/detail/{id}', [ProductController::class, 'show'])->name('detail');

Route::get('/product', [ProductController::class, 'allproduct'])->name('product');
Route::get('/products', [ProductController::class, 'search'])->name('product');