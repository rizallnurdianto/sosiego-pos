@extends('layouts.kasir')

@section('title', 'Kategori')

@section('actions')
    <a href="{{ route('kasir.categories.create') }}" class="btn btn-primary btn-sm">Tambah kategori</a>
@endsection

@section('content')
    {{-- Ringkasan --}}
    <div class="row g-3 mb-4">
        <div class="col-md-4"><div class="sg-metric"><span>Jumlah kategori</span><b>{{ $categories->count() }}</b></div></div>
        <div class="col-md-4"><div class="sg-metric"><span>Total menu</span><b>{{ $categories->sum('items_count') }}</b></div></div>
        <div class="col-md-4"><div class="sg-metric"><span>Kategori kosong</span><b>{{ $categories->where('items_count', 0)->count() }}</b></div></div>
    </div>

    {{-- LIST: semua kategori beserta jumlah menunya --}}
    <div class="sg-panel table-responsive">
        <table class="table sg-table align-middle">
            <thead>
                <tr><th style="width:6rem">Urutan</th><th>Nama</th><th>Catatan</th><th class="num">Jumlah menu</th><th></th></tr>
            </thead>
            <tbody>
                @forelse($categories as $category)
                    <tr>
                        <td><span class="sg-tag tabular">{{ $category->sort }}</span></td>
                        <td class="fw-semibold">{{ $category->name }}</td>
                        <td class="text-muted-sg small">{{ $category->note ?: '-' }}</td>
                        <td class="num">{{ $category->items_count }}</td>
                        <td class="text-end">
                            <a href="{{ route('kasir.categories.edit', $category) }}" class="btn btn-light btn-sm">Ubah</a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center text-muted-sg">Belum ada kategori.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
