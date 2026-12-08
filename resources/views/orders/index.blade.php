@extends('layouts.app')

@section('title', 'Pesanan saya')

{{-- Muat ulang halaman tiap 15 detik agar status terbaru tampil (tanpa JavaScript) --}}
@push('head')
    <meta http-equiv="refresh" content="15">
@endpush

@section('content')
    <div class="sg-page-head d-flex flex-wrap justify-content-between align-items-end gap-3">
        <div>
            <h1>Pesanan saya</h1>
            <p>Pesanan dari perangkat ini. Halaman diperbarui otomatis.</p>
        </div>
        <form method="POST" action="{{ route('orders.lookup') }}" class="d-flex gap-2">
            @csrf
            <input class="form-control" name="code" value="{{ old('code') }}" placeholder="Kode pesanan" aria-label="Kode pesanan" required>
            <button class="btn btn-light">Cari</button>
        </form>
    </div>

    @if($orders->isEmpty())
        <div class="sg-panel sg-panel-body text-center py-5">
            <p class="fw-semibold mb-1">Belum ada pesanan</p>
            <p class="text-muted-sg">Pesanan yang kamu buat akan muncul di sini.</p>
            <a href="{{ route('menu.index') }}" class="btn btn-primary">Lihat menu</a>
        </div>
    @else
        <div class="sg-panel table-responsive">
            <table class="table sg-table align-middle">
                <thead>
                    <tr><th>Kode</th><th>Waktu</th><th>Status</th><th>Pembayaran</th><th class="num">Total</th><th></th></tr>
                </thead>
                <tbody>
                    @foreach($orders as $order)
                        <tr>
                            <td class="fw-semibold tabular">{{ $order->code }}</td>
                            <td class="text-muted-sg">{{ $order->created_at->translatedFormat('j M, H.i') }}</td>
                            <td><span class="sg-status sg-status-{{ $order->status }}">{{ \App\Models\Order::STATUS_LABELS[$order->status] }}</span></td>
                            <td>
                                @if($order->payment_status === 'lunas')
                                    <span class="sg-status sg-pay-paid">Lunas</span>
                                @elseif($order->isUnpaid())
                                    <span class="sg-status sg-pay-unpaid">Belum bayar</span>
                                @else
                                    <span class="text-muted-sg">-</span>
                                @endif
                            </td>
                            <td class="num">@rupiah($order->total)</td>
                            <td class="text-end text-nowrap">
                                <a class="btn btn-light btn-sm" href="{{ route('orders.show', $order) }}">Detail</a>
                                @unless($order->isActive())
                                    <form method="POST" action="{{ route('orders.forget', $order) }}" class="d-inline">
                                        @csrf @method('DELETE')
                                        <button class="btn btn-link btn-sm text-muted-sg">Hapus</button>
                                    </form>
                                @endunless
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
@endsection
