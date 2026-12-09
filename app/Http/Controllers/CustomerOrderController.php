<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;
use Illuminate\View\View;

/**
 * Status pesanan pembeli. Pembeli tidak punya akun, jadi kode pesanannya
 * disimpan di cookie perangkat (maks. 30 kode, berlaku 1 tahun).
 */
class CustomerOrderController extends Controller
{
    private const COOKIE = 'sg_orders';

    public function index(Request $request): View
    {
        $codes = self::trackedCodes($request);
        $orders = $codes ? Order::with('items')->whereIn('code', $codes)->latest('id')->get() : collect();

        return view('orders.index', compact('orders'));
    }

    public function show(Request $request, Order $order): View
    {
        self::track($request, $order->code);

        return view('orders.show', ['order' => $order->load('items')]);
    }

    public function lookup(Request $request): RedirectResponse
    {
        $data = $request->validate(['code' => ['required', 'string', 'min:3', 'max:20']]);
        $order = Order::where('code', strtoupper(trim($data['code'])))->first();

        if (! $order) {
            return back()->withInput()->with('error', 'Pesanan dengan kode itu tidak ditemukan.');
        }

        return redirect()->route('orders.show', $order);
    }

    public function forget(Request $request, Order $order): RedirectResponse
    {
        self::store(array_values(array_diff(self::trackedCodes($request), [$order->code])));

        return redirect()->route('orders.index')->with('success', "Pesanan {$order->code} dihapus dari daftar.");
    }

    /** Simpan kode pesanan ke cookie perangkat ini (paling atas). */
    public static function track(Request $request, string $code): void
    {
        self::store(array_slice(array_values(array_unique([$code, ...self::trackedCodes($request)])), 0, 30));
    }

    private static function trackedCodes(Request $request): array
    {
        $codes = json_decode((string) $request->cookie(self::COOKIE), true);

        return is_array($codes) ? array_values(array_filter($codes, 'is_string')) : [];
    }

    private static function store(array $codes): void
    {
        Cookie::queue(self::COOKIE, json_encode($codes), 60 * 24 * 365);
    }
}
