<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\ManagesCart;
use App\Http\Requests\CheckoutRequest;
use App\Models\MenuItem;
use App\Models\Order;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class CheckoutController extends Controller
{
    use ManagesCart;

    protected function cartKey(): string
    {
        return 'cart';
    }

    public function index(Request $request): View|RedirectResponse
    {
        $cart = $this->cartData($request);

        if ($cart['items'] === []) {
            return redirect()->route('cart.index')->with('error', 'Keranjang masih kosong.');
        }
        if ($cart['hasError']) {
            return redirect()->route('cart.index')->with('error', 'Ada menu di keranjang yang tidak tersedia. Hapus dulu menu tersebut.');
        }

        return view('checkout.index', $cart + ['savedName' => (string) $request->cookie('sg_name')]);
    }

    public function store(CheckoutRequest $request): RedirectResponse
    {
        $lines = $this->cartLines($request);

        if ($lines === []) {
            return redirect()->route('cart.index')->with('error', 'Keranjang masih kosong.');
        }

        // Harga dihitung ulang di server dalam satu transaksi database
        $order = DB::transaction(fn () => Order::createWithItems([
            'customer_name' => trim($request->string('customer_name')->toString()),
            'order_type' => $request->input('order_type'),
            'table_no' => trim((string) $request->input('table_no')) ?: null,
            'note' => trim((string) $request->input('note')) ?: null,
            'payment_method' => $request->input('payment_method'),
        ], MenuItem::priceLines($lines), 'web', 'diterima'));

        $request->session()->forget('cart');
        CustomerOrderController::track($request, $order->code);
        Cookie::queue('sg_name', $order->customer_name, 60 * 24 * 365);

        return redirect()->route('orders.show', $order)->with('placed', true);
    }
}
