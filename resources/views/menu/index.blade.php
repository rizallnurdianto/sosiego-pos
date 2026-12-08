@extends('layouts.app')

@section('title', 'Menu')

@section('content')
    <div class="sg-page-head">
        <h1>Menu</h1>
        <p>Pesan dari meja, lalu bayar tunai di kasir atau lewat QRIS.</p>
    </div>

    <div class="row g-4">
        <div class="col-lg-8">
            @include('menu._filter', ['route' => 'menu.index'])

            @forelse($categories as $category)
                <section class="sg-menu-group">
                    <h2>{{ $category->name }}</h2>
                    <div class="sg-panel">
                        @foreach($category->items as $item)
                            <div @class(['sg-menu-row', 'is-soldout' => ! $item->is_available])>
                                @if($item->image_url)<img class="sg-thumb" src="{{ $item->image_url }}" alt="" loading="lazy">@endif
                                <div class="flex-grow-1 min-w-0">
                                    <a class="sg-menu-name" href="{{ route('menu.show', $item) }}">{{ $item->name }}</a>
                                    <div class="sg-menu-meta">
                                        @if(! $item->is_available)
                                            Habis
                                        @else
                                            {{-- mis. "Hot / Cold", "Goreng / Rebus · Telor", atau "Cold" --}}
                                            {{ collect([$item->description])->merge($item->optionGroups->map(fn ($g) => $g->options->pluck('name')->implode(' / ')))->filter()->implode(' · ') }}
                                        @endif
                                    </div>
                                </div>
                                <div class="sg-menu-price">
                                    @if($item->hasUpcharge())<span class="sg-menu-meta fw-normal">mulai</span>@endif
                                    @rupiah($item->base_price)
                                </div>
                                <div class="sg-menu-action">
                                    @if(! $item->is_available)
                                        <button class="btn btn-light btn-sm w-100" disabled>Habis</button>
                                    @elseif($item->optionGroups->isNotEmpty())
                                        <a class="btn btn-outline-primary btn-sm w-100" href="{{ route('menu.show', $item) }}">Pilih</a>
                                    @else
                                        <form method="POST" action="{{ route('cart.store', $item) }}">
                                            @csrf
                                            <input type="hidden" name="qty" value="1">
                                            <button class="btn btn-outline-primary btn-sm w-100">Tambah</button>
                                        </form>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                </section>
            @empty
                <div class="sg-panel sg-panel-body text-center text-muted-sg">Tidak ada menu yang cocok dengan pencarian.</div>
            @endforelse
        </div>

        <aside class="col-lg-4">
            <div class="sg-panel sg-sticky">
                <div class="sg-panel-head"><h2>Keranjang</h2><span class="text-muted-sg small tabular">{{ $cart['count'] }} item</span></div>
                <div class="sg-panel-body">
                    @if($cart['items'] === [])
                        <p class="text-muted-sg mb-0">Belum ada menu yang dipilih.</p>
                    @else
                        <ul class="list-unstyled small mb-3">
                            @foreach($cart['items'] as $line)
                                <li class="d-flex justify-content-between gap-2 mb-2">
                                    <span><span class="tabular fw-semibold">{{ $line['qty'] }}×</span> {{ $line['name'] }}@if($line['variant'])<span class="text-muted-sg">, {{ $line['variant'] }}</span>@endif</span>
                                    <span class="tabular">@rupiah($line['line_total'])</span>
                                </li>
                            @endforeach
                        </ul>
                        <div class="sg-row-total mb-3"><span>Total</span><span class="tabular">@rupiah($cart['total'])</span></div>
                        <a class="btn btn-primary w-100" href="{{ route('cart.index') }}">Lihat keranjang</a>
                    @endif
                </div>
            </div>
        </aside>
    </div>
@endsection
