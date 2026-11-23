<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') | Admin FocusPlay</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800;900&family=Baloo+2:wght@600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/premium.css') }}">
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
</head>
<body class="premium-page admin-page">
    <a class="premium-skip" href="#konten">Lewati navigasi</a>
    <header class="admin-header">
        <a class="admin-brand" href="{{ route('admin.dashboard') }}">
            <img src="{{ asset('images/logo.webp') }}" alt="" width="40" height="40">
            <span>FocusPlay Admin</span>
        </a>
        <nav class="admin-nav" aria-label="Navigasi admin">
            <a href="{{ route('admin.dashboard') }}" @if (request()->routeIs('admin.dashboard')) aria-current="page" @endif>Ringkasan</a>
            <a href="{{ route('admin.payments.index') }}" @if (request()->routeIs('admin.payments.*')) aria-current="page" @endif>Pembayaran</a>
            <a href="{{ route('dashboard') }}">Dashboard orang tua</a>
        </nav>
    </header>

    <main id="konten" class="admin-main">
        @if (session('admin_success'))
            <p class="premium-order-feedback" role="status">{{ session('admin_success') }}</p>
        @endif
        @if ($errors->any())
            <div class="premium-order-feedback premium-order-error" role="alert">
                <strong>Periksa kembali data berikut.</strong>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        @yield('content')
    </main>
</body>
</html>
