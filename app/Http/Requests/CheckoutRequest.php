<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/** Data pemesan saat pembeli membuat pesanan dari web. */
class CheckoutRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'customer_name' => ['required', 'string', 'max:60'],
            'order_type' => ['required', 'in:dine_in,takeaway'],
            'table_no' => ['nullable', 'string', 'max:10'],
            'note' => ['nullable', 'string', 'max:200'],
            'payment_method' => ['required', 'in:tunai,nontunai'],
        ];
    }
}
