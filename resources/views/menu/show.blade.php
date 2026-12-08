@extends('layouts.app')

@section('title', $item->name)

@section('content')
    <div class="sg-page-head">
        <a class="small text-muted-sg" href="{{ route('menu.index') }}">Menu</a>
        <span class="small text-muted-sg"> / {{ $item->name }}</span>
    </div>

    <div class="row justify-content-center">
        <div class="col-lg-7">
            <div class="sg-panel">
                @if($item->image_url)
                    <img src="{{ $item->image_url }}" alt="{{ $item->name }}" class="w-100 rounded-top" style="aspect-ratio:16/9;object-fit:cover">
                @endif
                <div class="sg-panel-body">
                    <div class="d-flex justify-content-between align-items-start gap-3 mb-1">
                        <h1 class="h4 fw-bold mb-0">{{ $item->name }}</h1>
                        <span class="fs-5 fw-semibold tabular">@rupiah($item->base_price)</span>
                    </div>
                    @if($item->description)<p class="text-muted-sg mb-0">{{ $item->description }}</p>@endif
                    <hr class="my-4">

                    @if($item->is_available)
                        <form method="POST" action="{{ route('cart.store', $item) }}">
                            @csrf
                            @include('menu._options')
                            <button class="btn btn-primary w-100 py-2">Tambah ke keranjang</button>
                        </form>
                    @else
                        <div class="alert alert-secondary mb-0">Menu ini sedang habis.</div>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection
