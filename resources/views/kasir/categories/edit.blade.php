@extends('layouts.kasir')

@section('title', 'Ubah kategori')

@section('actions')
    <a href="{{ route('kasir.categories.index') }}" class="btn btn-light btn-sm">Kembali</a>
@endsection

@section('content')
    <div class="row g-4">
        <div class="col-xl-8">
            <form method="POST" action="{{ route('kasir.categories.update', $category) }}">
                @csrf @method('PUT')
                @include('kasir.categories._form', ['submit' => 'Simpan perubahan'])
            </form>

            {{-- DELETE: menu di dalamnya ikut terhapus, jadi wajib centang konfirmasi --}}
            <div class="sg-panel">
                <div class="sg-panel-head"><h2>Hapus kategori</h2></div>
                <form method="POST" action="{{ route('kasir.categories.destroy', $category) }}" class="sg-panel-body">
                    @csrf @method('DELETE')
                    @if($category->items->isNotEmpty())
                        <p class="small text-danger">{{ $category->items->count() }} menu di kategori ini ikut terhapus permanen. Riwayat pesanan dan transaksi tetap tersimpan.</p>
                    @endif
                    <div class="form-check mb-3">
                        <input class="form-check-input" type="checkbox" id="confirm-delete" required>
                        <label class="form-check-label" for="confirm-delete">
                            Saya yakin menghapus "{{ $category->name }}"{{ $category->items->isNotEmpty() ? ' beserta semua menunya' : '' }}
                        </label>
                    </div>
                    <button class="btn btn-outline-danger btn-sm">Hapus kategori</button>
                </form>
            </div>
        </div>

        <div class="col-xl-4">
            <div class="sg-panel">
                <div class="sg-panel-head"><h2>Menu di kategori ini</h2><span class="small text-muted-sg tabular">{{ $category->items->count() }} menu</span></div>
                @forelse($category->items as $item)
                    <div class="sg-menu-row">
                        @if($item->image_url)<img class="sg-thumb" src="{{ $item->image_url }}" alt="">@endif
                        <div class="flex-grow-1 min-w-0">
                            <div class="sg-menu-name">{{ $item->name }}</div>
                            <div class="sg-menu-meta">{{ $item->is_available ? 'Tersedia' : 'Habis' }}</div>
                        </div>
                        <div class="sg-menu-price small">@rupiah($item->base_price)</div>
                    </div>
                @empty
                    <div class="sg-panel-body small text-muted-sg">Belum ada menu.</div>
                @endforelse
            </div>
        </div>
    </div>
@endsection
