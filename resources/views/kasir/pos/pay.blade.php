@extends('layouts.kasir')

@section('title', 'Pembayaran')

@section('actions')
    <a class="btn btn-light btn-sm" href="{{ route('kasir.pos.index') }}">Ubah pesanan</a>
@endsection

@section('content')
    <form method="POST" action="{{ route('kasir.pos.checkout') }}" class="row g-4">
        @csrf

        {{-- Ringkasan pesanan --}}
        <div class="col-lg-5">
            <div class="sg-panel">
                <div class="sg-panel-head">
                    <h2>Ringkasan pesanan</h2>
                    <span class="small text-muted-sg tabular">{{ $count }} item</span>
                </div>
                <table class="table sg-table">
                    <tbody>
                        @foreach($items as $line)
                            <tr>
                                <td>
                                    <span class="tabular fw-semibold">{{ $line['qty'] }}×</span> {{ $line['name'] }}
                                    @if($line['variant'])<div class="small text-muted-sg">{{ $line['variant'] }}</div>@endif
                                    @if($line['note'])<div class="small text-muted-sg">Catatan: {{ $line['note'] }}</div>@endif
                                </td>
                                <td class="num">@rupiah($line['line_total'])</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                <div class="sg-panel-body pt-0">
                    <div class="sg-row-total"><span>Total</span><span class="tabular">@rupiah($total)</span></div>
                </div>
            </div>
        </div>

        {{-- Data pesanan & pembayaran --}}
        <div class="col-lg-7">
            <div class="sg-panel mb-4">
                <div class="sg-panel-head"><h2>Data pesanan</h2></div>
                <div class="sg-panel-body">
                    <div class="row g-3 mb-3">
                        <div class="col-sm-8">
                            <label class="form-label" for="customer_name">Nama pelanggan <span class="text-muted-sg fw-normal">(opsional)</span></label>
                            <input class="form-control" id="customer_name" name="customer_name" value="{{ old('customer_name') }}" maxlength="60" placeholder="Pelanggan">
                        </div>
                        <div class="col-sm-4">
                            <label class="form-label" for="table_no">No. meja</label>
                            <input class="form-control" id="table_no" name="table_no" value="{{ old('table_no') }}" maxlength="10">
                        </div>
                    </div>
                    <span class="form-label d-block">Jenis pesanan</span>
                    <div class="sg-segment">
                        @foreach(\App\Models\Order::TYPE_LABELS as $value => $label)
                            <input type="radio" class="btn-check" name="order_type" id="pos-type-{{ $value }}" value="{{ $value }}" @checked(old('order_type', 'dine_in') === $value) required>
                            <label class="btn" for="pos-type-{{ $value }}">{{ $label }}</label>
                        @endforeach
                    </div>
                </div>
            </div>

            <div class="sg-panel">
                <div class="sg-panel-head"><h2>Pembayaran</h2><span class="fs-5 fw-bold tabular">@rupiah($total)</span></div>
                <div class="sg-panel-body">
                    @include('kasir._payment', ['total' => $total])
                    <button class="btn btn-primary w-100 py-2">Bayar @rupiah($total)</button>
                </div>
            </div>
        </div>
    </form>
@endsection
