<?php

use App\Http\Controllers\MenuCatalogController;
use Illuminate\Support\Facades\Route;

/* ===================== Pembeli ===================== */
Route::get('/', [MenuCatalogController::class, 'index'])->name('menu.index');
Route::get('/menu/{item}', [MenuCatalogController::class, 'show'])->name('menu.show');