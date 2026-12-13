<?php

use App\Http\Controllers\Api\CategoryController;
use Illuminate\Support\Facades\Route;

// REST API (GET saja). Alamatnya otomatis diawali /api
Route::get('/categories', [CategoryController::class, 'index']);
Route::get('/categories/{category}', [CategoryController::class, 'show']);
