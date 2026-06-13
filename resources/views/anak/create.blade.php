<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Tambah Anak - FocusPlay</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800;900&family=Baloo+2:wght@400;600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/anak-create.css') }}">
    <link rel="stylesheet" href="{{ asset('css/navbar.css') }}">
    <link rel="stylesheet" href="{{ asset('css/buttons.css') }}">
</head>

<body class="site-navbar-page">
    <div class="page-bg"></div>

    <nav class="navbar">
        <div class="nav-left">
            <a href="{{ route('anak.index') }}">Pilih Anak</a>
            <a href="{{ route('dashboard') }}">Dashboard</a>
        </div>

        <a href="{{ route('home') }}" class="brand">
            <img src="{{ asset('images/logo.webp') }}" alt="Logo FocusPlay">
            <span>FocusPlay</span>
        </a>

        <div class="nav-right">
            <form action="{{ route('logout') }}" method="POST" class="logout-form">
                @csrf
                <button type="submit" class="btn-outline">Logout</button>
            </form>
        </div>

        <button class="hamburger" id="hamburger" aria-label="Menu">
            <span></span><span></span><span></span>
        </button>
    </nav>

    <div class="mobile-menu" id="mobileMenu">
        <a href="{{ route('anak.index') }}">Pilih Anak</a>
        <a href="{{ route('dashboard') }}">Dashboard</a>
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit">Logout</button>
        </form>
    </div>

    <main class="page">
        <div class="container">
            <a href="{{ route('pilih-peran') }}" class="btn-kembali">Kembali</a>

            <div class="form-shell">
                <section class="side">
                    <div>
                        <h1>Tambahkan profil <span>anak</span>.</h1>
                        <p>
                            Pilih karakter favorit anak, lalu simpan profilnya agar setiap sesi bermain
                            tersimpan sesuai nama dan avatar masing-masing.
                        </p>
                    </div>
                </section>

                <section class="form-card">
                    <span class="badge">Profil Anak</span>
                    <h2>Tambah Anak</h2>
                    <p class="subtitle">Masukkan data sederhana anak sebelum memulai permainan FocusPlay.</p>

                    <form action="{{ route('anak.store') }}" method="POST">
                        @csrf

                        <div class="form-group">
                            <label for="nama">Nama Anak</label>
                            <input type="text" id="nama" name="nama" value="{{ old('nama') }}" placeholder="Contoh: Aira" required>
                            <p class="hint">Nama akan tampil pada halaman pilih anak.</p>
                            @error('nama')
                                <p class="error">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="usia">Usia</label>
                            <input type="number" id="usia" name="usia" value="{{ old('usia') }}" placeholder="Contoh: 7" min="1" required>
                            <p class="hint">Masukkan usia anak dalam tahun.</p>
                            @error('usia')
                                <p class="error">{{ $message }}</p>
                            @enderror
                        </div>

                        @if ($karakterOptions->count() > 0)
                            <div class="form-group">
                                <label>Pilih Karakter</label>
                                <div class="character-grid">
                                    @foreach ($karakterOptions as $karakter)
                                        <label class="character-option">
                                            <input
                                                 type="radio"
                                                 name="karakter"
                                                 value="{{ $karakter['file'] }}"
                                                 required
                                                 {{ old('karakter') === $karakter['file'] ? 'checked' : '' }}>
                                            <span class="character-card">
                                                <img src="{{ asset('images/karakter/' . $karakter['file']) }}" alt="Karakter {{ $karakter['label'] }}">
                                            </span>
                                        </label>
                                    @endforeach
                                </div>
                                @error('karakter')
                                    <p class="error">{{ $message }}</p>
                                @enderror
                            </div>
                        @endif

                        <div class="actions">
                            <a href="{{ route('pilih-peran') }}" class="btn-kembali">Kembali</a>
                            <button type="submit" class="btn btn-green">Simpan Profil</button>
                        </div>
                    </form>
                </section>
            </div>
        </div>
    </main>

    <script>
        const hamburger = document.getElementById('hamburger');
        const mobileMenu = document.getElementById('mobileMenu');

        if (hamburger && mobileMenu) {
            hamburger.addEventListener('click', () => {
                hamburger.classList.toggle('open');
                mobileMenu.classList.toggle('open');
            });

            document.addEventListener('click', (event) => {
                if (!hamburger.contains(event.target) && !mobileMenu.contains(event.target)) {
                    hamburger.classList.remove('open');
                    mobileMenu.classList.remove('open');
                }
            });
        }
    </script>

    @include('layout.footer')
</body>

</html>
