@extends('layouts.kasir')

@section('title', 'Menu & harga')

@section('actions')
    <form method="GET" action="{{ route('kasir.menu.index') }}" class="d-flex gap-2" role="search">
        <input class="form-control form-control-sm" type="search" name="q" value="{{ request('q') }}" placeholder="Cari menu" aria-label="Cari menu">
        <button class="btn btn-light btn-sm">Cari</button>
    </form>
    <a href="{{ route('kasir.menu.create') }}" class="btn btn-primary btn-sm">Tambah menu</a>
@endsection

@section('content')
    @forelse($categories as $category)
        <div class="sg-panel table-responsive mb-4">
            <div class="sg-panel-head"><h2>{{ $category->name }}</h2><span class="small text-muted-sg tabular">{{ $category->items->count() }} menu</span></div>
            <table class="table sg-table align-middle" style="table-layout:fixed;min-width:720px">
                {{-- lebar kolom sama di semua kategori supaya harga & status lurus --}}
                <colgroup><col style="width:38%"><col style="width:12%"><col style="width:14%"><col style="width:12%"><col style="width:24%"></colgroup>
                <thead>
                    <tr><th>Nama</th><th>Varian</th><th class="num">Harga</th><th>Status</th><th></th></tr>
                </thead>
                <tbody>
                    @foreach($category->items as $item)
                        <tr>
                            <td class="fw-semibold">{{ $item->name }}@if($item->description)<div class="small fw-normal text-muted-sg">{{ $item->description }}</div>@endif</td>
                            <td class="text-muted-sg small">{{ $item->option_groups_count ? $item->option_groups_count.' grup' : '-' }}</td>
                            <td class="num">@rupiah($item->base_price)</td>
                            <td>
                                <span @class(['sg-status', 'sg-pay-paid' => $item->is_available, 'sg-status-dibatalkan' => ! $item->is_available])>{{ $item->is_available ? 'Tersedia' : 'Habis' }}</span>
                            </td>
                            <td class="text-end text-nowrap">
                                <form method="POST" action="{{ route('kasir.menu.availability', $item) }}" class="d-inline">
                                    @csrf @method('PATCH')
                                    <button class="btn btn-light btn-sm">{{ $item->is_available ? 'Tandai habis' : 'Tandai tersedia' }}</button>
                                </form>
                                <a href="{{ route('kasir.menu.edit', $item) }}" class="btn btn-light btn-sm">Ubah</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @empty
        <div class="sg-lane-empty">Tidak ada menu yang cocok.</div>
    @endforelse
@endsection
