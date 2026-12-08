<?php

use App\Http\Controllers\Kasir\AuthController as KasirAuthController;
use App\Http\Controllers\Kasir\SidebarController;
use App\Http\Controllers\Kasir\MenuController as KasirMenuController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\MenuCatalogController;
use Illuminate\Support\Facades\Route;

/* ===================== Pembeli ===================== */
Route::get('/', [MenuCatalogController::class, 'index'])->name('menu.index');
Route::get('/menu/{item}', [MenuCatalogController::class, 'show'])->name('menu.show');

Route::get('/keranjang', [CartController::class, 'index'])->name('cart.index');
Route::post('/keranjang/{item}', [CartController::class, 'store'])->name('cart.store');
Route::patch('/keranjang/{key}', [CartController::class, 'update'])->name('cart.update');
Route::delete('/keranjang/{key}', [CartController::class, 'destroy'])->name('cart.destroy');
Route::delete('/keranjang', [CartController::class, 'clear'])->name('cart.clear');

/* ===================== Kasir (dilindungi PIN) ===================== */
Route::prefix('kasir')->name('kasir.')->group(function () {
    Route::get('/login', [KasirAuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [KasirAuthController::class, 'login'])->name('login.store');

    Route::middleware('kasir')->group(function () {
        Route::post('/logout', [KasirAuthController::class, 'logout'])->name('logout');
        Route::post('/sidebar', SidebarController::class)->name('sidebar');

        // SEMENTARA, diganti Orang 3
        Route::patch('/menu/{item}/ketersediaan', [KasirMenuController::class, 'toggleAvailability'])->name('menu.availability');
        Route::resource('menu', KasirMenuController::class)->except('show')->parameters(['menu' => 'item']);
        
        Route::get('/', fn () => redirect()->route('kasir.menu.index'))->name('orders.index');
    });
});