@extends('layouts.app')

@section('title', 'Keranjang')

@section('content')
    <div class="sg-page-head">
        <h1>Keranjang</h1>
        <p>Periksa pesananmu sebelum lanjut ke pembayaran.</p>
    </div>

    @if($items === [])
        <div class="sg-panel sg-panel-body text-center py-5">
            <p class="fw-semibold mb-1">Keranjang masih kosong</p>
            <p class="text-muted-sg">Pilih menu terlebih dahulu.</p>
            <a href="{{ route('menu.index') }}" class="btn btn-primary">Lihat menu</a>
        </div>
    @else
        <div class="row g-4">
            <div class="col-lg-8">
                <div class="sg-panel">
                    @foreach($items as $line)
                        <div class="sg-line">
                            @if($line['item']?->image_url)<img class="sg-thumb" src="{{ $line['item']->image_url }}" alt="">@endif
                            <div class="flex-grow-1">
                                <div class="fw-semibold">{{ $line['name'] }}</div>
                                @if($line['variant'])<div class="small text-muted-sg">{{ $line['variant'] }}</div>@endif
                                @if($line['note'])<div class="small text-muted-sg">Catatan: {{ $line['note'] }}</div>@endif
                                @if($line['error'])<div class="small text-danger fw-semibold mt-1">{{ $line['error'] }}</div>@endif

                                <div class="d-flex align-items-center gap-3 mt-2">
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
                            <div class="fw-semibold tabular text-end">@rupiah($line['line_total'])</div>
                        </div>
                    @endforeach
                </div>

                <form method="POST" action="{{ route('cart.clear') }}" class="mt-2">
                    @csrf @method('DELETE')
                    <button class="sg-remove">Kosongkan keranjang</button>
                </form>
            </div>

            <aside class="col-lg-4">
                <div class="sg-panel sg-sticky">
                    <div class="sg-panel-head"><h2>Ringkasan</h2></div>
                    <div class="sg-panel-body">
                        <div class="d-flex justify-content-between mb-2"><span class="text-muted-sg">Jumlah item</span><span class="tabular">{{ $count }}</span></div>
                        <div class="sg-row-total mb-3"><span>Total</span><span class="tabular">@rupiah($total)</span></div>

                        @if($hasError)
                            <div class="alert alert-warning small mb-0">Hapus menu yang tidak tersedia untuk melanjutkan.</div>
                        @else
                            @if(Route::has('checkout.index'))
                                <a href="{{ route('checkout.index') }}" class="btn btn-primary w-100">Lanjut ke pemesanan</a>
                            @endif
                        @endif
                        <a href="{{ route('menu.index') }}" class="btn btn-light w-100 mt-2">Tambah menu lain</a>
                    </div>
                </div>
            </aside>
        </div>
    @endif
@endsection
