{{-- Cari & tab kategori (form GET biasa). Dipakai halaman menu pembeli dan POS kasir. $route = nama route tujuan.
     $anchor (opsional): id yang dituju setelah halaman dimuat, supaya tidak kembali ke paling atas. --}}
@php $hash = isset($anchor) ? '#'.$anchor : ''; @endphp
<form method="GET" action="{{ route($route).$hash }}" class="d-flex gap-2 mb-3" role="search">
    @if(request('kategori'))<input type="hidden" name="kategori" value="{{ request('kategori') }}">@endif
    <input class="form-control" type="search" name="q" value="{{ request('q') }}" placeholder="Cari menu" aria-label="Cari menu">
    <button class="btn btn-light px-3">Cari</button>
</form>

<nav class="sg-tabs" aria-label="Kategori menu">
    <a href="{{ route($route, array_filter(['q' => request('q')])).$hash }}" @class(['active' => ! request('kategori')])>Semua</a>
    @foreach($allCategories as $c)
        <a href="{{ route($route, array_filter(['kategori' => $c->slug, 'q' => request('q')])).$hash }}" @class(['active' => request('kategori') === $c->slug])>{{ $c->name }}</a>
    @endforeach
</nav>
