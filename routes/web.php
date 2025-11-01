<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;

// Home redirect to products
Route::get('/', function(){ return redirect()->route('products.index'); });

// Public product pages
Route::get('/products', [ProductController::class,'index'])->name('products.index');
Route::get('/products/{slug}', [ProductController::class,'show'])->name('products.show');

// Cart
Route::get('/cart', [CartController::class,'index'])->name('cart.index');
Route::post('/cart/add/{id}', [CartController::class,'add'])->name('cart.add');
Route::post('/cart/update/{id}', [CartController::class,'update'])->name('cart.update');
Route::post('/cart/remove/{id}', [CartController::class,'remove'])->name('cart.remove');

// Checkout
Route::get('/checkout', [CheckoutController::class,'index'])->name('checkout.index')->middleware('auth');
Route::post('/checkout', [CheckoutController::class,'store'])->name('checkout.store')->middleware('auth');

// Auth (Breeze routes)
require __DIR__.'/auth.php';

// Admin routes
Route::middleware(['auth','admin'])->prefix('admin')->name('admin.')->group(function(){
    Route::resource('products', AdminProductController::class);
    // future: orders, users etc
});
