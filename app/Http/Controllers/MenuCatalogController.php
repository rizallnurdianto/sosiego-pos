<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\ManagesCart;
use App\Models\Category;
use App\Models\MenuItem;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MenuCatalogController extends Controller
{
    use ManagesCart;

    protected function cartKey(): string
    {
        return 'cart';
    }

    /** Daftar menu + cari (?q=) + filter kategori (?kategori=) + ringkasan keranjang. */
    public function index(Request $request): View
    {
        return view('menu.index', [
            'categories' => $this->menuCatalog($request),
            'allCategories' => Category::orderBy('sort')->orderBy('id')->get(),
            'cart' => $this->cartData($request),
        ]);
    }

    /** Detail menu: pilih varian, jumlah, dan catatan. */
    public function show(MenuItem $item): View
    {
        return view('menu.show', ['item' => $item->load('optionGroups.options')]);
    }
}
