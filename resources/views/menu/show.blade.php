@extends('layouts.app')

@section('title', $item->name)

@section('content')
    <div class="sg-shop">
        <div class="sg-page-head">
            <a class="btn btn-light btn-sm" href="{{ route('menu.index') }}">Kembali ke menu</a>
        </div>

        <div class="sg-detail">
            {{-- Kiri: foto menu, rasio 3:4 supaya terlihat utuh --}}
            <figure class="sg-detail-photo">
                @if($item->image_url)
                    <img src="{{ $item->image_url }}" alt="{{ $item->name }}">
                @else
                    <span>{{ mb_substr($item->name, 0, 1) }}</span>
                @endif
            </figure>

            {{-- Kanan: nama, harga, dan pilihan --}}
            <div class="sg-detail-body">
                <h1>{{ $item->name }}</h1>
                @if($item->description)<p class="text-muted-sg mb-0">{{ $item->description }}</p>@endif
                <div class="sg-detail-price tabular">
                    @if($item->hasUpcharge())<small>mulai</small>@endif
                    @rupiah($item->base_price)
                </div>

                @if($item->is_available)
                    <form method="POST" action="{{ route('cart.store', $item) }}">
                        @csrf
                        @include('menu._options')
                        <button class="btn btn-primary w-100 sg-detail-add">Tambah ke keranjang</button>
                    </form>
                @else
                    <div class="alert alert-secondary mb-0">Menu ini sedang habis.</div>
                @endif
            </div>
        </div>
    </div>
@endsection
