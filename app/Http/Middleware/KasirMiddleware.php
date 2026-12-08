<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/** Pengaman area kasir: wajib sudah masuk dengan PIN dan sesinya belum kedaluwarsa. */
class KasirMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        $until = $request->session()->get('kasir_until');

        if (! $until || $until < now()->timestamp) {
            $request->session()->forget('kasir_until');

            return redirect()->route('kasir.login')->with('error', 'Silakan masuk dengan PIN kasir.');
        }

        return $next($request);
    }
}
