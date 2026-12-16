<?php

namespace App\Http\Controllers\Kasir;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreMenuItemRequest;
use App\Http\Requests\UpdateMenuItemRequest;
use App\Models\Category;
use App\Models\MenuItem;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;

/** Kelola menu: tambah, ubah, hapus, dan tandai habis/tersedia. */
class MenuController extends Controller
{
    public function index(Request $request): View
    {
        $keyword = trim((string) $request->query('q'));

        $categories = Category::with(['items' => fn ($q) => $q
            ->when($keyword !== '', fn ($q) => $q->where('name', 'like', "%{$keyword}%"))
            ->withCount('optionGroups')])
            ->orderBy('sort')->orderBy('id')
            ->get()
            ->filter(fn ($c) => $c->items->isNotEmpty());

        return view('kasir.menu.index', compact('categories'));
    }

    public function create(): View
    {
        return view('kasir.menu.create', [
            'item' => new MenuItem(['is_available' => true]),
            'categories' => Category::orderBy('sort')->get(),
            'groups' => [],
        ]);
    }

    public function store(StoreMenuItemRequest $request): RedirectResponse
    {
        $item = DB::transaction(function () use ($request) {
            $item = MenuItem::create($this->fields($request) + [
                'slug' => $this->uniqueSlug($request->string('name')->toString()),
                'sort' => (int) MenuItem::where('category_id', $request->integer('category_id'))->max('sort') + 1,
            ]);
            $this->syncGroups($item, $request->input('groups', []));

            return $item;
        });

        return redirect()->route('kasir.menu.index')->with('success', "Menu \"{$item->name}\" ditambahkan.");
    }

    public function edit(MenuItem $item): View
    {
        $item->load('optionGroups.options');

        return view('kasir.menu.edit', [
            'item' => $item,
            'categories' => Category::orderBy('sort')->get(),
            'groups' => $item->optionGroups->map(fn ($g) => [
                'id' => $g->id,
                'name' => $g->name,
                'type' => $g->type,
                'required' => $g->required,
                'options' => $g->options->map(fn ($o) => [
                    'id' => $o->id, 'name' => $o->name, 'price_delta' => $o->price_delta, 'available' => $o->is_available,
                ])->all(),
            ])->all(),
        ]);
    }

    public function update(UpdateMenuItemRequest $request, MenuItem $item): RedirectResponse
    {
        DB::transaction(function () use ($request, $item) {
            $item->update($this->fields($request));
            $this->syncGroups($item, $request->input('groups', []));
        });

        return redirect()->route('kasir.menu.index')->with('success', "Menu \"{$item->name}\" disimpan.");
    }

    /** Riwayat pesanan aman: nama & harga sudah disalin ke order_items. */
    public function destroy(MenuItem $item): RedirectResponse
    {
        $item->delete();

        return redirect()->route('kasir.menu.index')->with('success', "Menu \"{$item->name}\" dihapus.");
    }

    public function toggleAvailability(MenuItem $item): RedirectResponse
    {
        $item->update(['is_available' => ! $item->is_available]);

        return back()->with('success', "{$item->name} sekarang ".($item->is_available ? 'tersedia.' : 'ditandai habis.'));
    }

    /** API: daftar menu dalam bentuk JSON (butuh login kasir). */
    public function apiIndex(Request $request): \Illuminate\Http\JsonResponse
    {
    $keyword = trim((string) $request->query('q'));

    $items = MenuItem::when($keyword !== '', fn ($q) => $q->where('name', 'like', "%{$keyword}%"))
        ->orderBy('category_id')->orderBy('sort')
        ->get()
        ->map(fn ($item) => [
            'id' => $item->id,
            'name' => $item->name,
            'price' => $item->base_price,
            'is_available' => $item->is_available,
            'image_url' => $item->image_url,
        ]);

    return response()->json(['data' => $items]);
    }

    private function fields(Request $request): array
    {
        $data = [
            'category_id' => $request->integer('category_id'),
            'name' => $request->string('name')->trim()->toString(),
            'description' => $request->filled('description') ? $request->string('description')->trim()->toString() : null,
            'base_price' => $request->integer('base_price'),
            'is_available' => $request->boolean('is_available'),
        ];

        // kolom foto hanya diubah kalau ada foto baru atau "Hapus foto" dicentang
        if ($request->hasFile('photo')) {
            $data['image'] = $this->storePhoto($request);
        } elseif ($request->boolean('remove_photo')) {
            $data['image'] = null;
        }

        return $data;
    }

    /** Simpan foto ke public/images/menu dan kembalikan alamatnya. */
    private function storePhoto(Request $request): string
    {
        $file = $request->file('photo');
        $name = (Str::slug($request->string('name')->toString()) ?: 'menu').'-'.time().'.'.$file->extension();
        $file->move(public_path('images/menu'), $name);

        return "images/menu/{$name}";
    }

    /** Samakan grup & opsi di database dengan isian form: ubah yang ada, tambah yang baru, hapus yang hilang. */
    private function syncGroups(MenuItem $item, array $groups): void
    {
        $existingGroups = $item->optionGroups()->pluck('id')->all();
        $keepGroups = [];

        foreach (array_values($groups) as $gi => $g) {
            $groupFields = ['name' => $g['name'], 'type' => $g['type'], 'required' => $g['required'], 'sort' => $gi];

            if (! empty($g['id']) && in_array((int) $g['id'], $existingGroups, true)) {
                $group = $item->optionGroups()->find($g['id']);
                $group->update($groupFields);
            } else {
                $group = $item->optionGroups()->create($groupFields);
            }
            $keepGroups[] = $group->id;

            $existingOptions = $group->options()->pluck('id')->all();
            $keepOptions = [];
            foreach (array_values($g['options']) as $oi => $o) {
                $optionFields = ['name' => $o['name'], 'price_delta' => $o['price_delta'], 'is_available' => $o['available'], 'sort' => $oi];

                if (! empty($o['id']) && in_array((int) $o['id'], $existingOptions, true)) {
                    $group->options()->whereKey($o['id'])->update($optionFields);
                    $keepOptions[] = (int) $o['id'];
                } else {
                    $group->options()->create($optionFields);
                }
            }
            $group->options()->whereIn('id', array_diff($existingOptions, $keepOptions))->delete();
        }

        $item->optionGroups()->whereIn('id', array_diff($existingGroups, $keepGroups))->delete();
    }

    private function uniqueSlug(string $name): string
    {
        $base = Str::slug($name) ?: 'menu';
        $slug = $base;
        for ($n = 2; MenuItem::where('slug', $slug)->exists(); $n++) {
            $slug = "{$base}-{$n}";
        }

        return $slug;
    }
}