<?php

namespace App\Http\Controllers\Kasir;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

/** Buka/tutup sidebar kasir. Pilihan disimpan di session agar tetap sama saat pindah halaman. */
class SidebarController extends Controller
{
    public function __invoke(Request $request): RedirectResponse
    {
        $request->session()->put('kasir_sidebar_closed', ! $request->session()->get('kasir_sidebar_closed', false));

        return back();
    }
}
