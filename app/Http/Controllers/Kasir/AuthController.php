<?php

namespace App\Http\Controllers\Kasir;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/** Masuk/keluar kasir dengan PIN (diatur di .env: KASIR_PIN). */
class AuthController extends Controller
{
    public function showLogin(Request $request): View|RedirectResponse
    {
        if ($request->session()->get('kasir_until', 0) > now()->timestamp) {
            return redirect()->route('kasir.orders.index');
        }

        return view('auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $data = $request->validate(['pin' => ['required', 'string', 'max:20']]);

        // Bandingkan hash agar lama pemeriksaan tidak membocorkan isi PIN
        if (! hash_equals(hash('sha256', config('sosiego.kasir.pin')), hash('sha256', $data['pin']))) {
            return back()->with('error', 'PIN salah.');
        }

        $request->session()->regenerate();
        $request->session()->put('kasir_until', now()->addHours(config('sosiego.kasir.session_hours'))->timestamp);

        return redirect()->route('kasir.orders.index');
    }

    public function logout(Request $request): RedirectResponse
    {
        $request->session()->forget(['kasir_until', 'pos_cart']);
        $request->session()->regenerate();

        return redirect()->route('kasir.login')->with('success', 'Anda sudah keluar.');
    }
}
