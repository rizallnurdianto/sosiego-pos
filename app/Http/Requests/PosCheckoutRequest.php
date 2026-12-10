<?php

namespace App\Http\Requests;

/** Penjualan langsung di kasir: data pesanan + pembayaran sekaligus. */
class PosCheckoutRequest extends PayOrderRequest
{
    public function rules(): array
    {
        return parent::rules() + [
            'customer_name' => ['nullable', 'string', 'max:60'],
            'order_type' => ['required', 'in:dine_in,takeaway'],
            'table_no' => ['nullable', 'string', 'max:10'],
        ];
    }
}
