<!DOCTYPE html>
<html lang="id">
{{-- HEAD: pengaturan halaman (judul tab, ikon, CSS) --}}
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <meta name="theme-color" content="#ffffff">
    @stack('head')

    <title>@yield('title', 'Menu') · Sosiego</title>

    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap">
    <link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
    {{-- Jumlahkan semua qty di keranjang (disimpan di session) --}}
    @php $cartCount = array_sum(array_column(session('cart', []), 'qty')); @endphp

    {{-- HEADER: logo dan navigasi, menu yang sedang dibuka diberi class "active" --}}
    <header class="sg-header">
        <div class="container d-flex align-items-center justify-content-between flex-wrap">
            <a class="sg-wordmark" href="{{ route('menu.index') }}">sosiego.</a>
            <nav class="sg-nav" aria-label="Navigasi utama">
                <a href="{{ route('menu.index') }}" @class(['active' => request()->routeIs('menu.*')])>Menu</a>
                @if(Route::has('orders.index'))
                    <a href="{{ route('orders.index') }}" @class(['active' => request()->routeIs('orders.*')])>Pesanan saya</a>
                @endif
                <a href="{{ route('cart.index') }}" @class(['active' => request()->routeIs('cart.*', 'checkout.*')])>
                    Keranjang
                    @if($cartCount)<span class="sg-count tabular">{{ $cartCount }}</span>@endif
                </a>
            </nav>
        </div>
    </header>

    {{-- MAIN: pesan sukses/error, lalu isi tiap halaman (yield content) --}}
    <main class="container pb-4">
        @if(session('success') || session('error') || $errors->any())
            <div class="pt-3">@includeIf('layouts.flash')</div>
        @endif
        @yield('content')
    </main>

    {{-- FOOTER: bagian bawah halaman --}}
    <footer class="container sg-footer d-flex justify-content-between flex-wrap gap-2">
        <span>Sosiego</span>
        <a class="text-muted-sg" href="https://instagram.com/sosiego.id" target="_blank" rel="noreferrer">instagram.com/sosiego.id</a>
    </footer>
</body>
</html>
