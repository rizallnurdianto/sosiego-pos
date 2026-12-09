<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Masuk · Sosiego POS</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap">
    <link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body class="sg-login">
    <main class="sg-login-card">
        <div class="text-center mb-4">
            <span class="sg-wordmark fs-3">sosiego.</span>
            <p class="text-muted-sg mb-0">Masuk ke kasir</p>
        </div>

        <div class="sg-panel sg-panel-body">
            @include('layouts.flash')

            <form method="POST" action="{{ route('kasir.login.store') }}">
                @csrf
                <label class="form-label" for="pin">PIN kasir</label>
                <input class="form-control sg-pin mb-3" type="password" id="pin" name="pin"
                       inputmode="numeric" autocomplete="current-password" maxlength="20" autofocus required>
                <button class="btn btn-primary w-100">Masuk</button>
            </form>
        </div>

        <p class="text-center small mt-3"><a class="text-muted-sg" href="{{ route('menu.index') }}">Ke halaman pembeli</a></p>
    </main>
</body>
</html>
