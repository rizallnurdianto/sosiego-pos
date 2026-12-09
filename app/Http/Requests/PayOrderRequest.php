<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Pembayaran oleh kasir (pesanan web atau POS).
 * quick_amount = tombol nominal cepat ("Uang pas", "Rp 20.000"); bila ditekan, nilainya dipakai sebagai uang diterima.
 */
class PayOrderRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'payment_method' => ['required', 'in:tunai,nontunai'],
            'paid_amount' => ['nullable', 'integer', 'min:0', 'max:100000000'],
            'quick_amount' => ['nullable', 'integer', 'min:0', 'max:100000000'],
        ];
    }

    /** Tombol nominal cepat selalu berarti pembayaran tunai. */
    public function paymentMethod(): string
    {
        return $this->filled('quick_amount') ? 'tunai' : $this->input('payment_method');
    }

    public function paidAmount(): ?int
    {
        $amount = $this->input('quick_amount') ?? $this->input('paid_amount');

        return $amount === null ? null : (int) $amount;
    }
}
