<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\ManagesCart;
use App\Http\Requests\AddToCartRequest;
use App\Models\MenuItem;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CartController extends Controller
{
    use ManagesCart;

    protected function cartKey(): string
    {
        return 'cart';
    }

    public function index(Request $request): View
    {
        return view('cart.index', $this->cartData($request));
    }

    public function store(AddToCartRequest $request, MenuItem $item): RedirectResponse
    {
        $line = $this->addToCart($request, $item, $request->input('option_ids', []), $request->integer('qty'), $request->input('note'));

        $label = "{$line['qty']}× {$line['name']}".($line['variant'] ? " ({$line['variant']})" : '');

        return redirect()->route('menu.index')->with('success', "{$label} masuk keranjang.");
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

        return back()->with('success', 'Menu dihapus dari keranjang.');
    }

    public function clear(Request $request): RedirectResponse
    {
        $request->session()->forget('cart');

        return back()->with('success', 'Keranjang dikosongkan.');
    }
}
