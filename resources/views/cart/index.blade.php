@extends('layouts.app')

@section('title', 'Keranjang')

@section('content')
    <div class="sg-shop">
    <div class="sg-page-head">
        <h1>Keranjang</h1>
        <p>Periksa pesananmu sebelum lanjut ke pembayaran.</p>
    </div>

    @if($items === [])
        <div class="sg-panel sg-panel-body sg-empty">
            <p class="fs-5 fw-bold mb-1">Keranjang masih kosong</p>
            <p class="text-muted-sg">Pilih menu terlebih dahulu.</p>
            <a href="{{ route('menu.index') }}" class="btn btn-primary">Lihat menu</a>
        </div>
    @else
        <div class="row g-4">
            <div class="col-lg-8">
                @foreach($items as $line)
                    <article class="sg-cart-item">
                        <div class="sg-cart-photo">
                            @if($line['item']?->image_url)
                                <img src="{{ $line['item']->image_url }}" alt="">
                            @else
                                <span>{{ mb_substr($line['name'], 0, 1) }}</span>
                            @endif
                        </div>
                        <div class="flex-grow-1 min-w-0">
                            <div class="d-flex justify-content-between gap-3">
                                <div>
                                    <div class="sg-cart-name">{{ $line['name'] }}</div>
                                    @if($line['variant'])<div class="sg-menu-meta">{{ $line['variant'] }}</div>@endif
                                    @if($line['note'])<div class="sg-menu-meta">Catatan: {{ $line['note'] }}</div>@endif
                                    @if($line['error'])<div class="small text-danger fw-semibold mt-1">{{ $line['error'] }}</div>@endif
                                </div>
                                <div class="sg-cart-price tabular">@rupiah($line['line_total'])</div>
                            </div>

                            <div class="d-flex align-items-center justify-content-between gap-3 mt-3">
                                <form method="POST" action="{{ route('cart.update', $line['key']) }}" class="sg-qty" aria-label="Ubah jumlah">
                                    @csrf @method('PATCH')
                                    <button name="qty" value="{{ $line['qty'] - 1 }}" @disabled($line['qty'] <= 1) aria-label="Kurangi">−</button>
                                    <span>{{ $line['qty'] }}</span>
                                    <button name="qty" value="{{ $line['qty'] + 1 }}" @disabled($line['qty'] >= 50) aria-label="Tambah">+</button>
                                </form>
                                <form method="POST" action="{{ route('cart.destroy', $line['key']) }}">
                                    @csrf @method('DELETE')
                                    <button class="sg-remove">Hapus</button>
                                </form>
                            </div>
                        </div>
                    </article>
                @endforeach

                <form method="POST" action="{{ route('cart.clear') }}" class="mt-3">
                    @csrf @method('DELETE')
                    <button class="sg-remove">Kosongkan keranjang</button>
                </form>
            </div>

            <aside class="col-lg-4">
                <div class="sg-panel sg-sticky">
                    <div class="sg-panel-head"><h2>Ringkasan</h2></div>
                    <div class="sg-panel-body">
                        <div class="d-flex justify-content-between mb-3"><span class="text-muted-sg">Jumlah item</span><span class="tabular">{{ $count }}</span></div>
                        <div class="sg-row-total mb-3"><span>Total</span><span class="tabular">@rupiah($total)</span></div>

                        @if($hasError)
                            <div class="alert alert-warning small mb-0">Hapus menu yang tidak tersedia untuk melanjutkan.</div>
                        @else
                            @if(Route::has('checkout.index'))
                                <a href="{{ route('checkout.index') }}" class="btn btn-primary w-100 sg-pill">Lanjut ke pemesanan</a>
                            @endif
                        @endif
                        <a href="{{ route('menu.index') }}" class="btn btn-light w-100 sg-pill mt-2">Tambah menu lain</a>
                    </div>
                </div>
            </aside>
        </div>
    @endif
    </div>
@endsection
