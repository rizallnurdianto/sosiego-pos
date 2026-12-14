@extends('layouts.kasir')

@section('title', 'Ubah menu')

@section('actions')
    <a class="btn btn-light btn-sm" href="{{ route('kasir.menu.index') }}">Batal</a>
@endsection

@section('content')
    <div style="max-width:56rem">
        <form method="POST" action="{{ route('kasir.menu.update', $item) }}" enctype="multipart/form-data">
            @csrf @method('PUT')
            @include('kasir.menu._form')
            <div class="d-flex justify-content-end gap-2 mb-4">
                <a href="{{ route('kasir.menu.index') }}" class="btn btn-light">Batal</a>
                <button class="btn btn-primary">Simpan perubahan</button>
            </div>
        </form>

        {{-- Hapus menu: wajib centang konfirmasi (validasi bawaan browser, tanpa JavaScript) --}}
        <div class="sg-panel">
            <div class="sg-panel-head"><h2>Hapus menu</h2></div>
            <form method="POST" action="{{ route('kasir.menu.destroy', $item) }}" class="sg-panel-body">
                @csrf @method('DELETE')
                <p class="small text-muted-sg">Menu hilang dari daftar, riwayat pesanan lama tetap aman. Bila hanya habis sementara, cukup tandai habis.</p>
                <div class="form-check mb-3">
                    <input class="form-check-input" type="checkbox" id="confirm-delete" required>
                    <label class="form-check-label" for="confirm-delete">Saya yakin menghapus "{{ $item->name }}"</label>
                </div>
                <button class="btn btn-outline-danger btn-sm">Hapus menu</button>
            </form>
        </div>
    </div>
@endsection