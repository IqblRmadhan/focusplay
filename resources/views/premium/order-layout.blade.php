<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') | FocusPlay Premium</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800;900&family=Baloo+2:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/navbar.css') }}">
    <link rel="stylesheet" href="{{ asset('css/premium.css') }}">
    <script src="{{ asset('js/premium.js') }}" defer></script>
</head>
<body class="site-navbar-page premium-page">
    <a class="premium-skip" href="#konten">Lewati navigasi</a>
    <nav class="navbar" aria-label="Navigasi utama">
        <a href="{{ route('home') }}" class="brand">
            <img src="{{ asset('images/logo.webp') }}" alt="" width="44" height="44">
            <span>FocusPlay</span>
        </a>
    </nav>

    <main class="premium-main premium-order-page" id="konten">
        @yield('content')
    </main>
</body>
</html>
