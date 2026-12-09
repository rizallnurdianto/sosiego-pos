@extends('layouts.app')

@section('title', 'Pemesanan')

@section('content')
    <div class="sg-page-head">
        <h1>Pemesanan</h1>
        <p>Isi nama pemesan dan pilih cara pembayaran.</p>
    </div>

    <form method="POST" action="{{ route('checkout.store') }}" class="row g-4">
        @csrf
        <div class="col-lg-8">
            <div class="sg-panel">
                <div class="sg-panel-head"><h2>Data pemesan</h2></div>
                <div class="sg-panel-body">
                    <div class="mb-3">
                        <label class="form-label" for="customer_name">Nama</label>
                        <input class="form-control" id="customer_name" name="customer_name" value="{{ old('customer_name', $savedName) }}" maxlength="60" autocomplete="name" required>
                    </div>

                    <div class="mb-3">
                        <span class="form-label d-block">Jenis pesanan</span>
                        <div class="sg-segment">
                            @foreach(\App\Models\Order::TYPE_LABELS as $value => $label)
                                <input type="radio" class="btn-check" name="order_type" id="type-{{ $value }}" value="{{ $value }}" @checked(old('order_type', 'dine_in') === $value) required>
                                <label class="btn" for="type-{{ $value }}">{{ $label }}</label>
                            @endforeach
                        </div>
                    </div>

                    <div class="row g-3">
                        <div class="col-sm-4">
                            <label class="form-label" for="table_no">No. meja</label>
                            <input class="form-control" id="table_no" name="table_no" value="{{ old('table_no') }}" maxlength="10" inputmode="numeric">
                            <div class="form-text">Untuk makan di tempat.</div>
                        </div>
                        <div class="col-sm-8">
                            <label class="form-label" for="note">Catatan pesanan <span class="text-muted-sg fw-normal">(opsional)</span></label>
                            <input class="form-control" id="note" name="note" value="{{ old('note') }}" maxlength="200">
                        </div>
                    </div>
                </div>
            </div>

            <div class="sg-panel mt-4">
                <div class="sg-panel-head"><h2>Pembayaran</h2></div>
                <div class="sg-panel-body">
                    <div class="sg-segment">
                        <input type="radio" class="btn-check" name="payment_method" id="pay-tunai" value="tunai" @checked(old('payment_method', 'tunai') === 'tunai') required>
                        <label class="btn text-start py-2" for="pay-tunai"><span class="d-block fw-semibold">Tunai</span><span class="small text-muted-sg">Bayar di kasir</span></label>
                        <input type="radio" class="btn-check" name="payment_method" id="pay-qris" value="nontunai" @checked(old('payment_method') === 'nontunai')>
                        <label class="btn text-start py-2" for="pay-qris"><span class="d-block fw-semibold">QRIS</span><span class="small text-muted-sg">Kode QR tampil setelah memesan</span></label>
                    </div>
                </div>
            </div>
        </div>

        <aside class="col-lg-4">
            <div class="sg-panel sg-sticky">
                <div class="sg-panel-head"><h2>Pesanan</h2><span class="small text-muted-sg tabular">{{ $count }} item</span></div>
                <div class="sg-panel-body">
                    <ul class="list-unstyled small mb-3">
                        @foreach($items as $line)
                            <li class="d-flex justify-content-between gap-2 mb-2">
                                <span><span class="tabular fw-semibold">{{ $line['qty'] }}×</span> {{ $line['name'] }}@if($line['variant'])<span class="text-muted-sg">, {{ $line['variant'] }}</span>@endif</span>
                                <span class="tabular">@rupiah($line['line_total'])</span>
                            </li>
                        @endforeach
                    </ul>
                    <div class="sg-row-total mb-3"><span>Total</span><span class="tabular">@rupiah($total)</span></div>
                    <button class="btn btn-primary w-100">Buat pesanan</button>
                    <a href="{{ route('cart.index') }}" class="btn btn-light w-100 mt-2">Kembali ke keranjang</a>
                </div>
            </div>
        </aside>
    </form>
@endsection
