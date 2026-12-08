<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/** Menu + varian yang ditambahkan ke keranjang pembeli atau keranjang POS. */
class AddToCartRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'option_ids' => ['nullable', 'array', 'max:30'],
            'option_ids.*' => ['integer', 'min:1'],
            'qty' => ['required', 'integer', 'min:1', 'max:50'],
            'note' => ['nullable', 'string', 'max:120'],
        ];
    }
}
