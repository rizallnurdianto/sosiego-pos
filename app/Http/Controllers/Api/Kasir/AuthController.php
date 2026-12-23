<?php

namespace App\Http\Controllers\Api\Kasir;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;

/** Masuk API kasir dengan PIN yang sama seperti di web. Hasilnya token Bearer. */
class AuthController extends Controller
{
    public function login(Request $request): JsonResponse
    {
        $data = $request->validate(['pin' => ['required', 'string', 'max:20']]);

        if (! hash_equals(hash('sha256', config('sosiego.kasir.pin')), hash('sha256', $data['pin']))) {
            return response()->json(['message' => 'PIN salah.'], 401);
        }

        $until = now()->addHours(config('sosiego.kasir.session_hours'));

        return response()->json([
            'token' => Crypt::encryptString((string) $until->timestamp),
            'token_type' => 'Bearer',
            'expires_at' => $until->toIso8601String(),
        ]);
    }
}