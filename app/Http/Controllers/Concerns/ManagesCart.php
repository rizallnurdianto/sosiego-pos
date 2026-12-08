<?php

namespace App\Http\Controllers\Concerns;

use App\Models\Category;
use App\Models\MenuItem;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;

/**
 * Keranjang di session, dipakai CartController (pembeli, key "cart") dan Kasir\PosController (key "pos_cart").
 * Satu baris: [key => ['item_id', 'option_ids', 'qty', 'note']]. Menu + varian + catatan yang sama digabung.
 */
trait ManagesCart
{
    abstract protected function cartKey(): string;

    protected function cartLines(Request $request): array
    {
        return $request->session()->get($this->cartKey(), []);
    }

    protected function addToCart(Request $request, MenuItem $item, array $optionIds, int $qty, ?string $note): array
    {
        $note = trim((string) $note) ?: null;
        $optionIds = array_values(array_unique(array_map('intval', $optionIds)));
        sort($optionIds);

        // validasi harga & varian di server sebelum masuk keranjang
        $priced = MenuItem::priceLines(['new' => ['item_id' => $item->id, 'option_ids' => $optionIds, 'qty' => $qty, 'note' => $note]])['new'];

        $key = $item->id.'-'.implode('.', $optionIds).'-'.substr(md5((string) $note), 0, 8);
        $lines = $this->cartLines($request);
        $lines[$key] = [
            'item_id' => $item->id,
            'option_ids' => $optionIds,
            'qty' => min(50, ($lines[$key]['qty'] ?? 0) + $qty),
            'note' => $note,
        ];
        $request->session()->put($this->cartKey(), $lines);

        return $priced;
    }

    protected function updateCartQty(Request $request, string $key, int $qty): void
    {
        $lines = $this->cartLines($request);
        if (isset($lines[$key])) {
            $lines[$key]['qty'] = max(1, min(50, $qty));
            $request->session()->put($this->cartKey(), $lines);
        }
    }

    protected function removeFromCart(Request $request, string $key): void
    {
        $lines = $this->cartLines($request);
        unset($lines[$key]);
        $request->session()->put($this->cartKey(), $lines);
    }

    /** Baris keranjang beserta harga terkini, total, dan ada/tidaknya baris bermasalah. */
    protected function cartData(Request $request): array
    {
        $items = MenuItem::priceLines($this->cartLines($request), strict: false);

        return [
            'items' => $items,
            'total' => array_sum(array_column($items, 'line_total')),
            'count' => array_sum(array_column($items, 'qty')),
            'hasError' => collect($items)->contains(fn ($l) => $l['error'] !== null),
        ];
    }

    /** Cari & filter kategori untuk halaman daftar menu (pembeli & POS). */
    protected function menuCatalog(Request $request): Collection
    {
        $keyword = trim((string) $request->query('q'));

        return Category::with(['items' => fn ($q) => $q
            ->when($keyword !== '', fn ($q) => $q->where('name', 'like', "%{$keyword}%"))
            ->with('optionGroups.options')])
            ->when($request->filled('kategori'), fn ($q) => $q->where('slug', $request->query('kategori')))
            ->orderBy('sort')
            ->orderBy('id')
            ->get()
            ->filter(fn ($c) => $c->items->isNotEmpty());
    }
}
