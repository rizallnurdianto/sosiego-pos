@extends('layouts.app')

@section('title', 'Pesanan '.$order->code)

{{-- Muat ulang halaman tiap 15 detik selama pesanan masih berjalan (tanpa JavaScript) --}}
@push('head')
    @if($order->isActive())
        <meta http-equiv="refresh" content="15">
    @endif
@endpush

@section('content')
    <div class="sg-page-head">
        <a class="small text-muted-sg" href="{{ route('orders.index') }}">Pesanan saya</a>
        <span class="small text-muted-sg"> / {{ $order->code }}</span>
    </div>

    @if(session('placed'))
        <div class="alert alert-success">
            <strong>Pesanan diterima.</strong> Kode pesananmu <strong class="tabular">{{ $order->code }}</strong>, sebutkan kode ini saat di kasir.
        </div>
    @endif

    <div class="row g-4">
        <div class="col-lg-7">
            <div class="sg-panel">
                <div class="sg-panel-head">
                    <div>
                        <h2 class="tabular">{{ $order->code }}</h2>
                        <div class="small text-muted-sg">{{ $order->created_at->translatedFormat('j F Y, H.i') }} · {{ $order->customer_name }}</div>
                    </div>
                    <span class="sg-status sg-status-{{ $order->status }}">{{ \App\Models\Order::STATUS_LABELS[$order->status] }}</span>
                </div>
                <div class="sg-panel-body">
                    @include('orders._tracker')
                </div>
                <div class="border-top">
                    <table class="table sg-table">
                        <tbody>
                            @foreach($order->items as $item)
                                <tr>
                                    <td>
                                        <span class="tabular fw-semibold">{{ $item->qty }}×</span> {{ $item->item_name }}
                                        @if($item->variant_summary)<div class="small text-muted-sg">{{ $item->variant_summary }}</div>@endif
                                        @if($item->note)<div class="small text-muted-sg">Catatan: {{ $item->note }}</div>@endif
                                    </td>
                                    <td class="num">@rupiah($item->line_total)</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="sg-panel-body pt-0">
                    <div class="sg-row-total"><span>Total</span><span class="tabular">@rupiah($order->total)</span></div>
                    <p class="small text-muted-sg mt-2 mb-0">
                        {{ \App\Models\Order::TYPE_LABELS[$order->order_type] }}@if($order->table_no), meja {{ $order->table_no }}@endif
                        · {{ \App\Models\Order::PAYMENT_LABELS[$order->payment_method] }}
                        @if($order->note) · Catatan: {{ $order->note }}@endif
                    </p>
                </div>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="sg-panel">
                <div class="sg-panel-head"><h2>Pembayaran</h2>
                    @if($order->payment_status === 'lunas')
                        <span class="sg-status sg-pay-paid">Lunas</span>
                    @elseif($order->isUnpaid())
                        <span class="sg-status sg-pay-unpaid">Belum bayar</span>
                    @endif
                </div>
                <div class="sg-panel-body">
                    @if($order->payment_status === 'lunas')
                        <p class="mb-0">Pembayaran sudah diterima kasir.</p>
                    @elseif(! $order->isUnpaid())
                        <p class="mb-0 text-muted-sg">Pesanan dibatalkan.</p>
                    @elseif($order->payment_method === 'tunai')
                        <p class="mb-0">Bayar di kasir dengan menyebutkan kode <strong class="tabular">{{ $order->code }}</strong> atas nama {{ $order->customer_name }}. Pesanan diproses setelah pembayaran diterima.</p>
                    @else
                        @php $qris = config('sosiego.qris_image'); @endphp
                        <p class="small text-muted-sg mb-1">Scan QRIS dan bayar sebesar</p>
                        <p class="fs-4 fw-bold tabular mb-3">@rupiah($order->total)</p>
                        <img src="{{ asset($qris) }}" alt="Kode QRIS Sosiego" class="sg-qris mb-3">
                        <div>
                            <a class="btn btn-light btn-sm" href="{{ asset($qris) }}" download="QRIS-Sosiego.{{ pathinfo($qris, PATHINFO_EXTENSION) }}">Unduh QRIS</a>
                        </div>
                        <p class="small text-muted-sg mt-3 mb-0">Kasir akan mengonfirmasi setelah dana masuk.</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection
