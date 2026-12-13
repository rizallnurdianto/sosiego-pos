@extends('layouts.kasir')

@section('title', 'Tambah kategori')

@section('actions')
    <a href="{{ route('kasir.categories.index') }}" class="btn btn-light btn-sm">Kembali</a>
@endsection

@section('content')
    <div class="row g-4">
        <div class="col-xl-8">
            <form method="POST" action="{{ route('kasir.categories.store') }}">
                @csrf
                @include('kasir.categories._form', ['submit' => 'Tambah kategori'])
            </form>
        </div>

        <div class="col-xl-4">
            <div class="sg-panel">
                <div class="sg-panel-head"><h2>Kategori yang sudah ada</h2></div>
                <div class="sg-panel-body">
                    @foreach(\App\Models\Category::withCount('items')->orderBy('sort')->orderBy('id')->get() as $existing)
                        <div class="d-flex justify-content-between small mb-2">
                            <span><span class="sg-tag me-2 tabular">{{ $existing->sort }}</span>{{ $existing->name }}</span>
                            <span class="text-muted-sg tabular">{{ $existing->items_count }} menu</span>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
@endsection
