@extends('layouts.kasir')

@section('title', 'Terima pembayaran')

@section('actions')
    <a class="btn btn-light btn-sm" href="{{ route('kasir.orders.index') }}">Kembali</a>
@endsection

@section('content')
    <div class="row g-4">
        <div class="col-lg-6">
            <div class="sg-panel">
                <div class="sg-panel-head">
                    <div>
                        <h2 class="tabular">{{ $order->code }}</h2>
                        <div class="small text-muted-sg">{{ $order->customer_name }} · {{ \App\Models\Order::TYPE_LABELS[$order->order_type] }}@if($order->table_no), meja {{ $order->table_no }}@endif</div>
                    </div>
                    <span class="sg-tag">Dipilih: {{ \App\Models\Order::PAYMENT_LABELS[$order->payment_method] }}</span>
                </div>
                <table class="table sg-table">
                    <tbody>
                        @foreach($order->items as $item)
                            <tr>
                                <td><span class="tabular fw-semibold">{{ $item->qty }}×</span> {{ $item->item_name }}@if($item->variant_summary)<div class="small text-muted-sg">{{ $item->variant_summary }}</div>@endif</td>
                                <td class="num">@rupiah($item->line_total)</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                <div class="sg-panel-body pt-0">
                    <div class="sg-row-total"><span>Total</span><span class="tabular">@rupiah($order->total)</span></div>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <form method="POST" action="{{ route('kasir.orders.pay.store', $order) }}" class="sg-panel">
                @csrf
                <div class="sg-panel-head"><h2>Pembayaran</h2><span class="fs-5 fw-bold tabular">@rupiah($order->total)</span></div>
                <div class="sg-panel-body">
                    @include('kasir._payment', ['total' => $order->total, 'defaultMethod' => $order->payment_method])
                    <button class="btn btn-primary w-100 py-2">Catat pembayaran</button>
                </div>
            </form>
        </div>
    </div>
@endsection
