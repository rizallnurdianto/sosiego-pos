@extends('layouts.app')

@section('title', 'Menu')

@section('content')
    <div class="sg-shop">
    <section class="sg-hero" aria-label="Sapaan">
        <div class="sg-hero-text">
            <h1>Selamat datang di Sosiego</h1>
            <p>Nikmati kopi favoritmu dan waktu santai bersama kami</p>
            <div class="sg-hero-info">
                <span>Plaza Soedirman, Cilacap</span>
            </div>
        </div>
        <img class="sg-hero-photo" src="{{ asset('images/booth-sosiego.jpg') }}" alt="Booth kopi Sosiego buka setiap hari pukul 16.00 sampai 00.00" width="597" height="398">
    </section>

    <div id="daftar-menu" class="sg-anchor"></div>
    @include('menu._filter', ['route' => 'menu.index', 'anchor' => 'daftar-menu'])

        @forelse($categories as $category)
            <section class="sg-menu-group">
                <h2>{{ $category->name }} <span>{{ $category->items->count() }} menu</span></h2>
                <div class="sg-card-grid">
                    @foreach($category->items as $item)
                        <article @class(['sg-card', 'is-soldout' => ! $item->is_available])>
                            <a class="sg-card-photo" href="{{ route('menu.show', $item) }}" tabindex="-1" aria-hidden="true">
                                @if($item->image_url)
                                    <img src="{{ $item->image_url }}" alt="" loading="lazy">
                                @else
                                    {{-- belum ada foto: tampilkan huruf awal --}}
                                    <span>{{ mb_substr($item->name, 0, 1) }}</span>
                                @endif
                                @if(! $item->is_available)<b class="sg-badge">Habis</b>@endif
                            </a>
                            <div class="sg-card-body">
                                <a class="sg-menu-name" href="{{ route('menu.show', $item) }}">{{ $item->name }}</a>
                                <div class="sg-menu-meta">
                                    @if(! $item->is_available)
                                        Habis
                                    @else
                                        {{-- mis. "Hot / Cold", "Goreng / Rebus · Telor", atau "Cold" --}}
                                        {{ collect([$item->description])->merge($item->optionGroups->map(fn ($g) => $g->options->pluck('name')->implode(' / ')))->filter()->implode(' · ') }}
                                    @endif
                                </div>
                                <div class="sg-card-foot">
                                    <div class="sg-menu-price">
                                        @if($item->hasUpcharge())<span class="sg-menu-meta fw-normal">mulai</span>@endif
                                        @rupiah($item->base_price)
                                    </div>
                                    @if(! $item->is_available)
                                        <button class="btn btn-light btn-sm" disabled>Habis</button>
                                    @elseif($item->optionGroups->isNotEmpty())
                                        <a class="btn btn-outline-primary btn-sm" href="{{ route('menu.show', $item) }}">Pilih</a>
                                    @else
                                        <form method="POST" action="{{ route('cart.store', $item) }}">
                                            @csrf
                                            <input type="hidden" name="qty" value="1">
                                            <button class="btn btn-outline-primary btn-sm">Tambah</button>
                                        </form>
                                    @endif
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            </section>
        @empty
            <div class="sg-panel sg-panel-body text-center text-muted-sg">Tidak ada menu yang cocok dengan pencarian.</div>
        @endforelse
    </div>
@endsection
