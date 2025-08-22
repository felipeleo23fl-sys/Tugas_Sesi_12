<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ContohController;
use App\Http\Controllers\ProductsController;
use App\Http\Controllers\HomeController;

Route::get('/', [HomeController:: class, 'home']);
Route::get('/cart', [HomeController:: class, 'cart']);

Route::get('/products', function () {
    return 'ini route products';
});

Route::get('/checkout', function () {
    return 'ini route checkout';
});

Route::get('coba', [ContohController:: class, 'coba']);

Route::get('/contoh', [ContohController:: class, 'index']);
Route::resource('products-resource', ProductsController::class);