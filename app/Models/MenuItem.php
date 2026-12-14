<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Validation\ValidationException;

class MenuItem extends Model
{
    public $timestamps = false;

    protected $guarded = [];

    protected $casts = [
        'is_available' => 'boolean',
        'base_price' => 'integer',
    ];

    protected static function booted(): void
    {
        // Foto lama ikut dihapus saat diganti atau menunya dihapus
        static::updated(function (self $item) {
            if ($item->wasChanged('image')) {
                MenuPhoto::deleteByPath($item->getOriginal('image'));
            }
        });
        static::deleted(fn (self $item) => MenuPhoto::deleteByPath($item->image));
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function optionGroups(): HasMany
    {
        return $this->hasMany(OptionGroup::class, 'item_id')->orderBy('sort')->orderBy('id');
    }

    /** URL foto. Path relatif diubah menjadi URL lengkap. */
    public function getImageUrlAttribute(): ?string
    {
        if (! $this->image) {
            return null;
        }

        return preg_match('#^https?://#i', $this->image) ? $this->image : asset(ltrim($this->image, '/'));
    }

    /** Ada varian wajib yang menambah harga (untuk label "mulai Rp ..."). */
    public function hasUpcharge(): bool
    {
        return $this->optionGroups->contains(fn ($g) => $g->required && $g->options->contains(fn ($o) => $o->price_delta > 0));
    }

        /**
     * Hitung harga keranjang di server (harga dari browser tidak dipercaya).
     * $strict = true  -> gagal total kalau ada masalah (saat membuat pesanan)
     * $strict = false -> baris bermasalah diberi 'error' (saat menampilkan keranjang)
     */
    public static function priceLines(array $lines, bool $strict = true): array
    {
        // 1. Ambil semua menu yang ada di keranjang, sekali query
        $items = static::with('optionGroups.options')
            ->whereIn('id', array_unique(array_column($lines, 'item_id')))
            ->get()
            ->keyBy('id');

        $result = [];
        foreach ($lines as $key => $line) {
            $item = $items->get($line['item_id']);
            $error = null;
            $chosen = collect();

            // 2. Cek menunya
            if (! $item) {
                $error = 'Menu sudah tidak tersedia';
            } elseif (! $item->is_available) {
                $error = "{$item->name} sedang habis";
            } else {
                // 3. Cek pilihan variannya
                $optionIds = array_map('intval', $line['option_ids'] ?? []);
                $allOptions = $item->optionGroups->flatMap->options->keyBy('id');

                if (collect($optionIds)->contains(fn ($id) => ! $allOptions->has($id))) {
                    $error = "{$item->name}: ada varian yang tidak valid";
                }

                foreach ($item->optionGroups as $group) {
                    $picked = $group->options->filter(fn ($o) => in_array($o->id, $optionIds, true));
                    if ($group->required && $picked->isEmpty()) {
                        $error ??= "{$item->name}: pilih {$group->name}";
                    }
                    if ($group->type === 'single' && $picked->count() > 1) {
                        $error ??= "{$item->name}: {$group->name} hanya boleh satu pilihan";
                    }
                    foreach ($picked as $option) {
                        if (! $option->is_available) {
                            $error ??= "{$item->name}: {$option->name} sedang tidak tersedia";
                        }
                        $chosen->push($option);
                    }
                }
            }

            if ($error && $strict) {
                throw ValidationException::withMessages(['cart' => $error]);
            }

            // 4. Hitung harga
            $unitPrice = $item ? $item->base_price + $chosen->sum('price_delta') : 0;
            $qty = (int) $line['qty'];

            $result[$key] = [
                'key' => $key,
                'item' => $item,
                'item_id' => $line['item_id'],
                'name' => $item?->name ?? 'Menu dihapus',
                'option_ids' => $chosen->pluck('id')->all(),
                'variant' => $chosen->pluck('name')->implode(' · ') ?: null,
                'unit_price' => $unitPrice,
                'qty' => $qty,
                'note' => $line['note'] ?? null,
                'line_total' => $error ? 0 : $unitPrice * $qty,
                'error' => $error,
            ];
        }

        return $result;
    }
}