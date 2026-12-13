<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\JsonResponse;

class CategoryController extends Controller
{
    // GET /api/categories : semua kategori
    public function index(): JsonResponse
    {
        $categories = Category::withCount('items')->orderBy('sort')->get();

        return response()->json(['data' => $categories]);
    }

    // GET /api/categories/{id} : satu kategori beserta menunya (404 kalau tidak ada)
    public function show(Category $category): JsonResponse
    {
        return response()->json(['data' => $category->load('items')]);
    }
}
