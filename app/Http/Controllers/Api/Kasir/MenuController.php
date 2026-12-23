<?php

namespace App\Http\Controllers\Api\Kasir;

use App\Http\Controllers\Controller;
use App\Models\MenuItem;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/** API daftar menu (JSON), butuh token kasir. */
class MenuController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $keyword = trim((string) $request->query('q'));

        $items = MenuItem::when($keyword !== '', fn ($q) => $q->where('name', 'like', "%{$keyword}%"))
            ->orderBy('category_id')->orderBy('sort')
            ->get()
            ->map(fn ($item) => [
                'id' => $item->id,
                'slug' => $item->slug,
                'name' => $item->name,
                'price' => $item->base_price,
                'is_available' => $item->is_available,
                'image_url' => $item->image_url,
            ]);

        return response()->json(['data' => $items]);
    }
}