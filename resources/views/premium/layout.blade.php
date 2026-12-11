<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    @hasSection('description')
        <meta name="description" content="@yield('description')">
    @endif
    <title>@yield('title') | FocusPlay Premium</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800;900&family=Baloo+2:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/navbar.css') }}">
    <link rel="stylesheet" href="{{ asset('css/buttons.css') }}">
    <link rel="stylesheet" href="{{ asset('css/premium.css') }}">
    <script src="{{ asset('js/premium.js') }}" defer></script>
</head>
<body class="site-navbar-page premium-page">
    <a class="premium-skip" href="#konten">Lewati navigasi</a>
    <div class="premium-background" aria-hidden="true"></div>

    <nav class="navbar" aria-label="Navigasi utama">
        <div class="nav-left">
            <a href="{{ route('dashboard') }}">Dashboard</a>
            <a href="{{ route('premium.index') }}" @if (request()->routeIs('premium.index')) aria-current="page" @endif>Premium</a>
        </div>
        <a href="{{ route('home') }}" class="brand">
            <img src="{{ asset('images/logo.webp') }}" alt="" width="44" height="44">
            <span>FocusPlay</span>
        </a>
        <div class="nav-right">
            <a href="{{ route('premium.index') }}#paket">Pilihan paket</a>
            <a href="{{ route('premium.index') }}#faq">FAQ</a>
        </div>
        <button type="button" class="hamburger" id="premium-menu-toggle" aria-label="Buka menu" aria-expanded="false" aria-controls="premium-mobile-menu">
            <span></span><span></span><span></span>
        </button>
    </nav>
    <div class="mobile-menu" id="premium-mobile-menu" inert>
        <a href="{{ route('dashboard') }}">Dashboard</a>
        <a href="{{ route('premium.index') }}" @if (request()->routeIs('premium.index')) aria-current="page" @endif>Premium</a>
        <a href="{{ route('premium.index') }}#paket">Pilihan paket</a>
        <a href="{{ route('premium.index') }}#faq">FAQ</a>
    </div>

    <main class="premium-main" id="konten" tabindex="-1">
        @yield('content')
    </main>

    @include('layout.footer', ['footerSectionUrl' => route('premium.index')])
</body>
</html>
