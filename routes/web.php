<?php

use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\CustomerOrderController;
use App\Http\Controllers\Kasir\AuthController as KasirAuthController;
use App\Http\Controllers\Kasir\CategoryController;
use App\Http\Controllers\Kasir\MenuController as KasirMenuController;
use App\Http\Controllers\Kasir\OrderController as KasirOrderController;
use App\Http\Controllers\Kasir\PosController;
use App\Http\Controllers\Kasir\SidebarController;
use App\Http\Controllers\Kasir\TransactionController;
use App\Http\Controllers\MenuCatalogController;
use App\Http\Controllers\MenuPhotoController;
use Illuminate\Support\Facades\Route;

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

// Foto upload; tanpa session/cookie supaya bisa di-cache
Route::get('/foto/{id}', MenuPhotoController::class)->whereNumber('id')->withoutMiddleware('web')->name('menu.photo');

/* ===================== Kasir (dilindungi PIN) ===================== */
Route::prefix('kasir')->name('kasir.')->group(function () {
    Route::get('/login', [KasirAuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [KasirAuthController::class, 'login'])->middleware('throttle:kasir-login')->name('login.store');

    Route::middleware('kasir')->group(function () {
        Route::post('/logout', [KasirAuthController::class, 'logout'])->name('logout');
        Route::post('/sidebar', SidebarController::class)->name('sidebar');

        // Pesanan masuk dan pembayaran
        Route::get('/', [KasirOrderController::class, 'index'])->name('orders.index');
        Route::get('/pesanan/{order}/bayar', [KasirOrderController::class, 'payForm'])->name('orders.pay');
        Route::post('/pesanan/{order}/bayar', [KasirOrderController::class, 'pay'])->name('orders.pay.store');
        Route::patch('/pesanan/{order}/status', [KasirOrderController::class, 'updateStatus'])->name('orders.status');

        // POS
        Route::get('/pos', [PosController::class, 'index'])->name('pos.index');
        Route::get('/pos/menu/{item}', [PosController::class, 'show'])->name('pos.show');
        Route::post('/pos/keranjang/{item}', [PosController::class, 'store'])->name('pos.cart.store');
        Route::patch('/pos/keranjang/{key}', [PosController::class, 'update'])->name('pos.cart.update');
        Route::delete('/pos/keranjang/{key}', [PosController::class, 'destroy'])->name('pos.cart.destroy');
        Route::delete('/pos/keranjang', [PosController::class, 'clear'])->name('pos.cart.clear');
        Route::get('/pos/bayar', [PosController::class, 'payForm'])->name('pos.pay');
        Route::post('/pos/bayar', [PosController::class, 'checkout'])->name('pos.checkout');

        // Kelola menu
        Route::patch('/menu/{item}/ketersediaan', [KasirMenuController::class, 'toggleAvailability'])->name('menu.availability');
        Route::get('/menu/api', [KasirMenuController::class, 'apiIndex'])->name('menu.api');
        Route::resource('menu', KasirMenuController::class)->except('show')->parameters(['menu' => 'item']);

        // Kelola kategori
        Route::resource('kategori', CategoryController::class)
            ->names('categories')
            ->parameters(['kategori' => 'category'])
            ->except('show');

        // Riwayat transaksi
        Route::get('/transaksi', [TransactionController::class, 'index'])->name('transactions.index');
        Route::get('/transaksi/{transaction}', [TransactionController::class, 'show'])->name('transactions.show');
    });
});