<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <meta name="theme-color" content="#2b1b12">
    @stack('head')

    <title>@yield('title', 'Kasir') · Sosiego POS</title>

    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap">
    <link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
    @php $sidebarClosed = session('kasir_sidebar_closed', false); @endphp
    <div @class(['sg-app', 'is-collapsed' => $sidebarClosed])>
        <aside class="sg-sidebar">
            <a class="sg-wordmark" href="{{ route('kasir.orders.index') }}">sosiego.</a>

            @foreach([
                ['kasir.orders.index', 'kasir.orders.*', 'Pesanan masuk'],
                ['kasir.pos.index', 'kasir.pos.*', 'Kasir (POS)'],
                ['kasir.transactions.index', 'kasir.transactions.*', 'Transaksi'],
                ['kasir.menu.index', 'kasir.menu.*', 'Menu & harga'],
                ['kasir.categories.index', 'kasir.categories.*', 'Kategori'],
            ] as [$route, $active, $label])
            @continue(! Route::has($route))
                <a href="{{ route($route) }}" @class(['sg-sidelink', 'active' => request()->routeIs($active)])>{{ $label }}</a>
            @endforeach

            <div class="sg-sidebar-foot">
                <a class="sg-sidelink" href="{{ route('menu.index') }}" target="_blank" rel="noreferrer">Buka halaman pembeli</a>
                <form method="POST" action="{{ route('kasir.logout') }}">
                    @csrf
                    <button class="sg-sidelink">Keluar</button>
                </form>
            </div>
        </aside>

        <div class="sg-main">
            <header class="sg-topbar">
                <div class="d-flex align-items-center gap-3">
                    {{-- Buka/tutup sidebar (form biasa, tanpa JavaScript) --}}
                    <form method="POST" action="{{ route('kasir.sidebar') }}" class="no-print">
                        @csrf
                        <button class="sg-burger" title="{{ $sidebarClosed ? 'Buka menu' : 'Tutup menu' }}" aria-label="{{ $sidebarClosed ? 'Buka menu' : 'Tutup menu' }}" aria-expanded="{{ $sidebarClosed ? 'false' : 'true' }}">
                            <span></span><span></span><span></span>
                        </button>
                    </form>
                    <h1>@hasSection('heading')@yield('heading')@else @yield('title', 'Kasir')@endif</h1>
                </div>
                <div class="d-flex align-items-center gap-2">@yield('actions')</div>
            </header>
            <div class="sg-content @yield('content-class')">
                @if(session('success') || session('error') || $errors->any())
                    <div class="no-print sg-flash">@include('layouts.flash')</div>
                @endif
                @yield('content')
            </div>
        </div>
    </div>
</body>
</html>
