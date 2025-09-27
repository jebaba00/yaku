<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;

// Search route
Route::get('/search', [ProductController::class, 'search'])->name('search');

// Landing page
Route::get('/', function () {
    return view('landing');
})->name('landing');

// Shop main page
Route::get('/shop', function () {
    return view('shop');
})->name('shop');

// Women Clothing pages
Route::get('/shop/women', function () {
    return view('wc');
})->name('shop.women');

// men Clothing pages
Route::get('/shop/men', function () {
    return view('mc');
})->name('shop.men');
// kids Clothing pages
Route::get('/shop/kids', function () {
    return view('kids');
})->name('shop.kids');
// shoes
Route::get('/shop/shoes', function () {
    return view('shoes');
})->name('shop.shoes');
// jewels
Route::get('/shop/jewels', function () {
    return view('jewels');
})->name('shop.jewels');
// bags
Route::get('/shop/bags', function () {
    return view('bags');
})->name('shop.bags');

// Cart add route
use App\Http\Controllers\CartController;
Route::post('/cart/add/{id}', [CartController::class, 'add'])->name('cart.add');
// Cart view and remove routes
Route::get('/cart', [CartController::class, 'index'])->name('cart.view');
Route::post('/cart/remove/{id}', [CartController::class, 'remove'])->name('cart.remove');



