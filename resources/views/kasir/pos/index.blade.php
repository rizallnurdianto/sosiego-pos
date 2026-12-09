@extends('layouts.kasir')

@section('title', 'Kasir (POS)')

{{-- Daftar menu bergulir sendiri, panel pesanan tetap diam (lihat .is-pos di app.css) --}}
@section('content-class', 'is-pos')

@section('content')
    <div class="sg-pos">
        {{-- Daftar menu --}}
        <section class="sg-pos-menu">
            <div class="sg-pos-filter">
                @include('menu._filter', ['route' => 'kasir.pos.index'])
            </div>

            @forelse($categories as $category)
                <div class="sg-pos-group">
                    <h2>{{ $category->name }}</h2>
                    <div class="sg-tile-grid">
                        @foreach($category->items as $menu)
                            @if(! $menu->is_available)
                                <button class="sg-tile" disabled>
                                    <span class="sg-tile-name">{{ $menu->name }}</span>
                                    <span class="sg-tile-price"><span>Habis</span></span>
                                </button>
                            @elseif($menu->optionGroups->isNotEmpty())
                                <a class="sg-tile" href="{{ route('kasir.pos.show', $menu) }}">
                                    <span class="sg-tile-name">{{ $menu->name }}</span>
                                    <span class="sg-tile-price"><span>@rupiah($menu->base_price)</span><em>Pilih varian</em></span>
                                </a>
                            @else
                                <form method="POST" action="{{ route('kasir.pos.cart.store', $menu) }}" class="sg-tile-form">
                                    @csrf
                                    <input type="hidden" name="qty" value="1">
                                    @foreach(request()->only('kategori', 'q') as $name => $value)
                                        <input type="hidden" name="{{ $name }}" value="{{ $value }}">
                                    @endforeach
                                    <button class="sg-tile">
                                        <span class="sg-tile-name">{{ $menu->name }}</span>
                                        <span class="sg-tile-price"><span>@rupiah($menu->base_price)</span></span>
                                    </button>
                                </form>
                            @endif
                        @endforeach
                    </div>
                </div>
            @empty
                <div class="sg-lane-empty">Tidak ada menu yang cocok.</div>
            @endforelse
        </section>

        {{-- Pesanan (langkah 1). Data pelanggan & pembayaran ada di halaman berikutnya agar panel ini lega. --}}
        <aside class="sg-panel sg-order-panel">
            <div class="sg-panel-head">
                <div>
                    <h2>Pesanan baru</h2>
                    <div class="small text-muted-sg tabular">{{ $count }} item</div>
                </div>
                @if($items !== [])
                    <form method="POST" action="{{ route('kasir.pos.cart.clear') }}">
                        @csrf @method('DELETE')
                        <button class="sg-remove">Kosongkan</button>
                    </form>
                @endif
            </div>

            @if($items === [])
                <div class="sg-order-empty">
                    <p class="fw-semibold mb-1">Belum ada item</p>
                    <p class="small text-muted-sg mb-0">Pilih menu di sebelah kiri untuk memulai pesanan.</p>
                </div>
            @else
                <div class="sg-order-lines">
                    @foreach($items as $line)
                        <div class="sg-order-line">
                            <div class="d-flex justify-content-between gap-3">
                                <div class="min-w-0">
                                    <div @class(['fw-semibold', 'text-danger' => $line['error']])>{{ $line['name'] }}</div>
                                    @if($line['variant'])<div class="small text-muted-sg">{{ $line['variant'] }}</div>@endif
                                    @if($line['note'])<div class="small text-muted-sg">Catatan: {{ $line['note'] }}</div>@endif
                                    @if($line['error'])<div class="small text-danger">{{ $line['error'] }}</div>@endif
                                </div>
                                <div class="fw-semibold tabular text-nowrap">@rupiah($line['line_total'])</div>
                            </div>
                            <div class="d-flex align-items-center gap-3 mt-2">
                                <form method="POST" action="{{ route('kasir.pos.cart.update', $line['key']) }}" class="sg-qty" aria-label="Ubah jumlah">
                                    @csrf @method('PATCH')
                                    <button name="qty" value="{{ $line['qty'] - 1 }}" @disabled($line['qty'] <= 1) aria-label="Kurangi">−</button>
                                    <span>{{ $line['qty'] }}</span>
                                    <button name="qty" value="{{ $line['qty'] + 1 }}" @disabled($line['qty'] >= 50) aria-label="Tambah">+</button>
                                </form>
                                <span class="small text-muted-sg tabular">× @rupiah($line['unit_price'])</span>
                                <form method="POST" action="{{ route('kasir.pos.cart.destroy', $line['key']) }}" class="ms-auto">
                                    @csrf @method('DELETE')
                                    <button class="sg-remove">Hapus</button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="sg-order-foot">
                    <div class="d-flex justify-content-between small text-muted-sg mb-1"><span>Jumlah item</span><span class="tabular">{{ $count }}</span></div>
                    <div class="d-flex justify-content-between align-items-baseline mb-3">
                        <span class="fw-semibold">Total</span>
                        <span class="fs-4 fw-bold tabular">@rupiah($total)</span>
                    </div>
                    @if($hasError)
                        <div class="alert alert-warning small mb-0">Hapus item yang tidak tersedia untuk melanjutkan.</div>
                    @else
                        <a class="btn btn-primary w-100 py-2" href="{{ route('kasir.pos.pay') }}">Lanjut ke pembayaran</a>
                    @endif
                </div>
            @endif
        </aside>
    </div>
@endsection
