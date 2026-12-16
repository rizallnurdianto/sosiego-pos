<?php

use App\Http\Controllers\CartController;
use App\Http\Controllers\MenuCatalogController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\CustomerOrderController;
use App\Http\Controllers\Api\MenuApiController;
use App\Http\Controllers\Api\OrderApiController;

/* ===================== Pembeli ===================== */
Route::get('/', [MenuCatalogController::class, 'index'])->name('menu.index');
Route::get('/menu/{item}', [MenuCatalogController::class, 'show'])->name('menu.show');

Route::get('/keranjang', [CartController::class, 'index'])->name('cart.index');
Route::post('/keranjang/{item}', [CartController::class, 'store'])->name('cart.store');
Route::patch('/keranjang/{key}', [CartController::class, 'update'])->name('cart.update');
Route::delete('/keranjang/{key}', [CartController::class, 'destroy'])->name('cart.destroy');
Route::delete('/keranjang', [CartController::class, 'clear'])->name('cart.clear');
Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
Route::post('/checkout', [CheckoutController::class, 'store'])->middleware('throttle:orders')->name('checkout.store');

Route::get('/pesanan', [CustomerOrderController::class, 'index'])->name('orders.index');
Route::post('/pesanan/cari', [CustomerOrderController::class, 'lookup'])->name('orders.lookup');
Route::get('/pesanan/{order}', [CustomerOrderController::class, 'show'])->name('orders.show');
Route::delete('/pesanan/{order}', [CustomerOrderController::class, 'forget'])->name('orders.forget');

Route::prefix('api')->group(function () {
    Route::get('/menu', [MenuApiController::class, 'index']);
    Route::get('/pesanan/{code}', [OrderApiController::class, 'show']);
});