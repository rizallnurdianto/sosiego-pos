@extends('layouts.kasir')

@section('title', $item->name)

@section('actions')
    <a class="btn btn-light btn-sm" href="{{ route('kasir.pos.index') }}">Kembali ke POS</a>
@endsection

@section('content')
    <div class="row">
        <div class="col-lg-7 col-xl-6">
            <form method="POST" action="{{ route('kasir.pos.cart.store', $item) }}" class="sg-panel">
                @csrf
                <div class="sg-panel-head"><h2>{{ $item->name }}</h2><span class="fw-semibold tabular">@rupiah($item->base_price)</span></div>
                <div class="sg-panel-body">
                    @include('menu._options')
                    <button class="btn btn-primary w-100 py-2">Tambah ke pesanan</button>
                </div>
            </form>
        </div>
    </div>
@endsection
