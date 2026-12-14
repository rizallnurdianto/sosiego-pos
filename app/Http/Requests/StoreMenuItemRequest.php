<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Tambah menu beserta grup varian & opsinya.
 * Form menyediakan beberapa baris kosong (tanpa JavaScript): baris yang tidak diisi
 * atau grup yang dicentang "hapus" dibuang sebelum divalidasi.
 */
class StoreMenuItemRequest extends FormRequest
{
    protected function prepareForValidation(): void
    {
        $groups = [];
        foreach ((array) $this->input('groups', []) as $group) {
            $options = array_values(array_filter(
                (array) ($group['options'] ?? []),
                fn ($o) => trim((string) ($o['name'] ?? '')) !== ''
            ));

            $isBlank = trim((string) ($group['name'] ?? '')) === '' && $options === [];
            if ($isBlank || ! empty($group['remove'])) {
                continue;
            }

            $groups[] = [
                'id' => $group['id'] ?? null,
                'name' => trim((string) ($group['name'] ?? '')),
                'type' => $group['type'] ?? 'single',
                'required' => ! empty($group['required']),
                'options' => array_map(fn ($o) => [
                    'id' => $o['id'] ?? null,
                    'name' => trim((string) $o['name']),
                    'price_delta' => (int) ($o['price_delta'] ?? 0),
                    'available' => ! empty($o['available']),
                ], $options),
            ];
        }

        $this->merge(['groups' => $groups, 'is_available' => $this->boolean('is_available')]);
    }

    public function rules(): array
    {
        return [
            'category_id' => ['required', 'integer', 'exists:categories,id'],
            'name' => ['required', 'string', 'max:120'],
            'description' => ['nullable', 'string', 'max:200'],
            'base_price' => ['required', 'integer', 'min:0', 'max:10000000'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'remove_photo' => ['boolean'],
            'is_available' => ['boolean'],
            'groups' => ['array', 'max:10'],
            'groups.*.id' => ['nullable', 'integer'],
            'groups.*.name' => ['required', 'string', 'max:60'],
            'groups.*.type' => ['required', 'in:single,multi'],
            'groups.*.required' => ['boolean'],
            'groups.*.options' => ['required', 'array', 'min:1', 'max:30'],
            'groups.*.options.*.id' => ['nullable', 'integer'],
            'groups.*.options.*.name' => ['required', 'string', 'max:80'],
            'groups.*.options.*.price_delta' => ['integer', 'min:-1000000', 'max:1000000'],
            'groups.*.options.*.available' => ['boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'groups.*.name.required' => 'Grup varian yang punya opsi wajib diberi nama.',
            'groups.*.options.required' => 'Setiap grup varian minimal punya 1 opsi.',
            'photo.image' => 'Foto harus berupa gambar JPG, PNG, atau WEBP.',
            'photo.mimes' => 'Foto harus berupa gambar JPG, PNG, atau WEBP.',
            'photo.max' => 'Ukuran foto maksimal 2 MB.',
            'photo.uploaded' => 'Foto gagal diunggah. Coba file yang lebih kecil.',
        ];
    }

    public function attributes(): array
    {
        return [
            'groups.*.options.*.name' => 'nama opsi',
            'groups.*.options.*.price_delta' => 'tambahan harga',
        ];
    }
}