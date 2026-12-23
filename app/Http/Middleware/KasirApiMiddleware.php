<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Symfony\Component\HttpFoundation\Response;

/** Pengaman API kasir: wajib membawa token Bearer yang belum kedaluwarsa. */
class KasirApiMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        try {
            $until = (int) Crypt::decryptString((string) $request->bearerToken());
        } catch (DecryptException) {
            $until = 0;
        }

        if ($until < now()->timestamp) {
            return response()->json([
                'message' => 'Token tidak valid atau sudah kedaluwarsa. Masuk lagi lewat POST /api/kasir/login.',
            ], 401);
        }

        return $next($request);
    }
}