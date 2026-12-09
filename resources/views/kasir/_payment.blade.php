{{--
    Isian pembayaran (halaman bayar pesanan & POS). Tanpa JavaScript:
    - tombol nominal cepat adalah tombol submit (name="quick_amount") dan otomatis dicatat tunai
    - kembalian dihitung server dan tampil di struk
    $total = total tagihan, $defaultMethod = metode awal (opsional).
--}}
<span class="form-label d-block">Metode pembayaran</span>
<div class="sg-segment mb-3">
    @foreach(\App\Models\Order::PAYMENT_LABELS as $value => $label)
        <input type="radio" class="btn-check" name="payment_method" id="pm-{{ $value }}" value="{{ $value }}" @checked(old('payment_method', $defaultMethod ?? 'tunai') === $value) required>
        <label class="btn" for="pm-{{ $value }}">{{ $label }}</label>
    @endforeach
</div>

<label class="form-label" for="paid_amount">Uang diterima <span class="text-muted-sg fw-normal">(tunai)</span></label>
<div class="input-group mb-2">
    <span class="input-group-text">Rp</span>
    <input class="form-control form-control-lg text-end tabular" type="number" id="paid_amount" name="paid_amount" min="0" value="{{ old('paid_amount') }}" placeholder="0">
</div>

@php
    $quick = collect([$total])
        ->merge(collect([5000, 10000, 20000, 50000, 100000])->map(fn ($step) => (int) ceil($total / $step) * $step))
        ->filter(fn ($v) => $v >= $total && $v > 0)->unique()->sort()->take(4);
@endphp
@if($total > 0)
    <div class="sg-quick d-flex flex-wrap gap-2 mb-2">
        @foreach($quick as $amount)
            <button class="btn btn-light btn-sm" name="quick_amount" value="{{ $amount }}">{{ $amount === $total ? 'Uang pas' : 'Rp '.number_format($amount, 0, ',', '.') }}</button>
        @endforeach
    </div>
    <p class="form-text mt-0 mb-3">Tombol nominal langsung mencatat pembayaran tunai. Untuk QRIS, pastikan dana sudah masuk sebelum konfirmasi.</p>
@endif
