<?php

namespace App\Http\Controllers\Kasir;

use App\Http\Controllers\Concerns\ManagesCart;
use App\Http\Controllers\Controller;
use App\Http\Requests\AddToCartRequest;
use App\Http\Requests\PosCheckoutRequest;
use App\Models\Category;
use App\Models\MenuItem;
use App\Models\Order;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

/** Penjualan langsung di kasir (POS). Keranjang POS disimpan di session "pos_cart". */
class PosController extends Controller
{
    use ManagesCart;

    protected function cartKey(): string
    {
        return 'pos_cart';
    }

    public function index(Request $request): View
    {
        return view('kasir.pos.index', $this->cartData($request) + [
            'categories' => $this->menuCatalog($request),
            'allCategories' => Category::orderBy('sort')->orderBy('id')->get(),
        ]);
    }

    /** Langkah 2: data pesanan & pembayaran (dipisah agar panel pesanan di POS tidak sempit). */
    public function payForm(Request $request): View|RedirectResponse
    {
        $cart = $this->cartData($request);

        if ($cart['items'] === []) {
            return redirect()->route('kasir.pos.index')->with('error', 'Pesanan masih kosong.');
        }
        if ($cart['hasError']) {
            return redirect()->route('kasir.pos.index')->with('error', 'Hapus dulu item yang tidak tersedia.');
        }

        return view('kasir.pos.pay', $cart);
    }

    /** Pilih varian untuk menu yang punya grup varian. */
    public function show(MenuItem $item): View
    {
        return view('kasir.pos.show', ['item' => $item->load('optionGroups.options')]);
    }

    public function store(AddToCartRequest $request, MenuItem $item): RedirectResponse
    {
        $this->addToCart($request, $item, $request->input('option_ids', []), $request->integer('qty'), $request->input('note'));

        return redirect()->route('kasir.pos.index', $request->only('kategori', 'q'));
    }

    public function update(Request $request, string $key): RedirectResponse
    {
        $data = $request->validate(['qty' => ['required', 'integer', 'min:1', 'max:50']]);
        $this->updateCartQty($request, $key, $data['qty']);

        return back();
    }

    public function destroy(Request $request, string $key): RedirectResponse
    {
        $this->removeFromCart($request, $key);

        return back();
    }

    public function clear(Request $request): RedirectResponse
    {
        $request->session()->forget('pos_cart');

        return back();
    }

    /** Bayar: pesanan (langsung "diproses") + transaksi dalam satu transaksi database. */
    public function checkout(PosCheckoutRequest $request): RedirectResponse
    {
        $lines = $this->cartLines($request);

        $transaction = DB::transaction(function () use ($request, $lines) {
            $order = Order::createWithItems([
                'customer_name' => trim((string) $request->input('customer_name')) ?: 'Pelanggan',
                'order_type' => $request->input('order_type'),
                'table_no' => trim((string) $request->input('table_no')) ?: null,
                'payment_method' => $request->paymentMethod(),
            ], MenuItem::priceLines($lines), 'kasir', 'diproses');

            return Order::whereKey($order->id)->lockForUpdate()->firstOrFail()
                ->recordPayment($request->paymentMethod(), $request->paidAmount());
        });

        $request->session()->forget('pos_cart');

        return redirect()->route('kasir.transactions.show', $transaction)
            ->with('success', "Transaksi {$transaction->receipt_no} berhasil.");
    }
}
