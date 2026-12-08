{{-- Cari & tab kategori (form GET biasa). Dipakai halaman menu pembeli dan POS kasir. $route = nama route tujuan. --}}
<form method="GET" action="{{ route($route) }}" class="d-flex gap-2 mb-3" role="search">
    @if(request('kategori'))<input type="hidden" name="kategori" value="{{ request('kategori') }}">@endif
    <input class="form-control" type="search" name="q" value="{{ request('q') }}" placeholder="Cari menu" aria-label="Cari menu">
    <button class="btn btn-light px-3">Cari</button>
    @if(request('q'))
        <a class="btn btn-link text-muted-sg" href="{{ route($route, array_filter(['kategori' => request('kategori')])) }}">Hapus</a>
    @endif
</form>

<nav class="sg-tabs" aria-label="Kategori menu">
    <a href="{{ route($route, array_filter(['q' => request('q')])) }}" @class(['active' => ! request('kategori')])>Semua</a>
    @foreach($allCategories as $c)
        <a href="{{ route($route, array_filter(['kategori' => $c->slug, 'q' => request('q')])) }}" @class(['active' => request('kategori') === $c->slug])>{{ $c->name }}</a>
    @endforeach
</nav>
