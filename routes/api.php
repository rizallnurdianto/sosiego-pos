<?php

use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\Kasir\AuthController;
use App\Http\Controllers\Api\Kasir\MenuController;
use Illuminate\Support\Facades\Route;

// REST API (GET saja). Alamatnya otomatis diawali /api
Route::get('/categories', [CategoryController::class, 'index']);
Route::get('/categories/{category}', [CategoryController::class, 'show']);

/* ===================== API Kasir (dilindungi token PIN) ===================== */
Route::prefix('kasir')->name('api.kasir.')->group(function () {
    // maksimal 10 percobaan per 15 menit, jawaban otomatis JSON 429
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:10,15')->name('login');

    Route::middleware('kasir.api')->group(function () {
        Route::get('/menu', [MenuController::class, 'index'])->name('menu.index');
    });
});