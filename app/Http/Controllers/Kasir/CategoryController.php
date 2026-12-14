<?php

namespace App\Http\Controllers\Kasir;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class CategoryController extends Controller
{
    // READ: daftar kategori beserta jumlah menunya
    public function index()
    {
        $categories = Category::withCount('items')->orderBy('sort')->orderBy('id')->get();

        return view('kasir.categories.index', compact('categories'));
    }

    // Form tambah
    public function create()
    {
        // nomor urutan diisi otomatis dengan posisi paling akhir
        return view('kasir.categories.create', ['category' => new Category(['sort' => Category::count() + 1])]);
    }

    // CREATE
    public function store(Request $request)
    {
        $data = $this->validated($request);

        DB::transaction(fn () => $this->reorder(Category::create($data)));

        return redirect()->route('kasir.categories.index')->with('success', 'Kategori ditambahkan.');
    }

    // Form edit
    public function edit(Category $category)
    {
        return view('kasir.categories.edit', compact('category'));
    }

    // UPDATE
    public function update(Request $request, Category $category)
    {
        $data = $this->validated($request, $category);

        DB::transaction(function () use ($category, $data) {
            $category->update($data);
            $this->reorder($category);
        });

        return redirect()->route('kasir.categories.index')->with('success', 'Kategori disimpan.');
    }

    // DELETE: menu di dalam kategori ikut terhapus (varian ikut lewat cascade di database).
    // Riwayat pesanan & transaksi tetap ada.
    public function destroy(Category $category)
    {
        $count = DB::transaction(function () use ($category) {
            $count = $category->items()->count();
            $category->items()->delete();
            $category->delete();
            $this->reorder();

            return $count;
        });

        $message = $count ? "Kategori beserta {$count} menu dihapus." : 'Kategori dihapus.';

        return redirect()->route('kasir.categories.index')->with('success', $message);
    }

    // Nomor urutan selalu 1, 2, 3, ... tanpa kembar.
    // Kategori yang baru disimpan diletakkan di nomor pilihannya, yang lain bergeser.
    private function reorder(?Category $moved = null): void
    {
        $list = Category::when($moved, fn ($q) => $q->whereKeyNot($moved->id))
            ->orderBy('sort')->orderBy('id')->get()->all();

        if ($moved) {
            array_splice($list, $moved->sort - 1, 0, [$moved]);
        }

        foreach ($list as $index => $category) {
            $category->update(['sort' => $index + 1]);
        }
    }

    // Validasi server-side, dipakai tambah dan edit
    private function validated(Request $request, ?Category $category = null): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:50', Rule::unique('categories', 'name')->ignore($category)],
            'note' => ['nullable', 'string', 'max:150'],
            'sort' => ['required', 'integer', 'min:1', 'max:1000'],
        ]);

        // slug dibuat otomatis dari nama, mis. "Kopi Susu" -> "kopi-susu"
        $data['slug'] = Str::slug($data['name']);

        return $data;
    }
}