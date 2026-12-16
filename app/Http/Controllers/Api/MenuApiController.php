<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Concerns\ManagesCart;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class MenuApiController extends Controller
{
    use ManagesCart;

    protected function cartKey(): string
    {
        return 'cart';
    }

    public function index(Request $request): JsonResponse
    {
        return response()->json([
            'success' => true,
            'data' => $this->menuCatalog($request),
        ], 200);
    }
}