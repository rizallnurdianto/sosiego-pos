@extends('layouts.kasir')

@section('title', 'Tambah menu')

@section('actions')
    <a class="btn btn-light btn-sm" href="{{ route('kasir.menu.index') }}">Batal</a>
@endsection

@section('content')
    <form method="POST" action="{{ route('kasir.menu.store') }}" enctype="multipart/form-data" style="max-width:56rem">
        @csrf
        @include('kasir.menu._form')
        <div class="d-flex justify-content-end gap-2">
            <a href="{{ route('kasir.menu.index') }}" class="btn btn-light">Batal</a>
            <button class="btn btn-primary">Simpan menu</button>
        </div>
    </form>
@endsection