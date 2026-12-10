@extends('layouts.kasir')

@php $newCount = $columns['diterima']['orders']->count(); @endphp

{{-- Jumlah pesanan baru tampil di tab browser, mis. "(2) Pesanan masuk" --}}
@section('title', ($newCount ? "($newCount) " : '').'Pesanan masuk')
@section('heading', 'Pesanan masuk')

{{-- Muat ulang tiap 10 detik supaya pesanan baru langsung terlihat (tanpa JavaScript) --}}
@push('head')
    <meta http-equiv="refresh" content="10">
@endpush

@section('actions')
    <form method="GET" action="{{ route('kasir.orders.index') }}" class="d-flex align-items-center gap-2">
        <input class="form-control form-control-sm" type="date" name="date" value="{{ $date }}" max="{{ today()->toDateString() }}" aria-label="Tanggal">
        <button class="btn btn-light btn-sm">Tampilkan</button>
    </form>
    <a class="btn btn-primary btn-sm" href="{{ route('kasir.pos.index') }}">Transaksi baru</a>
@endsection

@section('content')
    <div class="row g-3 mb-4">
        <div class="col-6 col-md-3"><div class="sg-metric"><span>Baru</span><b>{{ $newCount }}</b></div></div>
        <div class="col-6 col-md-3"><div class="sg-metric"><span>Diproses</span><b>{{ $columns['diproses']['orders']->count() }}</b></div></div>
        <div class="col-6 col-md-3"><div class="sg-metric"><span>Selesai</span><b>{{ $columns['selesai']['orders']->count() }}</b></div></div>
        <div class="col-6 col-md-3"><div @class(['sg-metric', 'is-attention' => $unpaidCount])><span>Belum dibayar</span><b>{{ $unpaidCount }}</b></div></div>
    </div>

    <div class="sg-board">
        @foreach($columns as $status => $column)
            <section class="sg-lane">
                <div class="sg-lane-head">
                    <h2>{{ $column['title'] }}</h2>
                    <span class="sg-lane-count">{{ $column['orders']->count() }}</span>
                </div>
                <p class="sg-lane-hint">{{ $column['hint'] }}</p>
                <div class="sg-lane-body">
                    @forelse($column['orders'] as $order)
                        @include('kasir.orders._card')
                    @empty
                        <p class="sg-lane-none">{{ $column['empty'] }}</p>
                    @endforelse
                </div>
            </section>
        @endforeach
    </div>

    <p class="small text-muted-sg mt-3 mb-0">Halaman ini diperbarui otomatis setiap 10 detik.</p>
@endsection
