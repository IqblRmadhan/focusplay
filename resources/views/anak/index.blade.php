<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Pilih Anak - FocusPlay</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800;900&family=Baloo+2:wght@400;600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/anak-index.css') }}">
    <link rel="stylesheet" href="{{ asset('css/navbar.css') }}">
    <link rel="stylesheet" href="{{ asset('css/buttons.css') }}">
</head>

<body class="site-navbar-page">
    <nav class="navbar">
        <div class="nav-left">
            <a href="{{ route('home') }}#home">Home</a>
            <a href="{{ route('home') }}#fitur">Fitur</a>
            <a href="{{ route('home') }}#faq">FAQ</a>
            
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
        <a href="{{ route('home') }}#home" onclick="closeMenu()">Home</a>
        <a href="{{ route('home') }}#fitur" onclick="closeMenu()">Fitur</a>
        <a href="{{ route('home') }}#faq" onclick="closeMenu()">FAQ</a>
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit">Logout</button>
        </form>
    </div>

    <main class="page">
        <div class="page-bg"></div>

        <div class="container">
            <a href="{{ route('pilih-peran') }}" class="btn-kembali">Kembali</a>

            @if (session('success'))
            <div class="success-alert">
                {{ session('success') }}
            </div>
            @endif

            <section class="hero">
                <span class="badge">Pilih Profil Anak</span>

                <h1>Siapa yang akan <span>bermain hari ini?</span></h1>

                <p>
                    Pilih profil anak terlebih dahulu agar hasil permainan, skor, durasi, akurasi,
                    dan perkembangan sesi dapat tersimpan di dashboard orang tua.
                </p>
            </section>

            @forelse ($anaks as $anak)
            @if ($loop->first)
            <div class="child-grid">
                @endif

                <a href="{{ route('anak.bermain', $anak->id) }}" class="child-card">
                    <div>
                        <div class="avatar">
                            <img
                                src="{{ asset('images/karakter/' . ($anak->karakter ?: 'karakter_biru.png')) }}"
                                alt="Karakter {{ $anak->nama }}">
                        </div>
                        <h3>{{ $anak->nama }}</h3>
                        <p>Usia: {{ $anak->usia ?? '-' }} tahun</p>
                    </div>

                    <div class="play-label">
                        Mulai Bermain
                    </div>
                </a>

                @if ($loop->last)
            </div>
            @endif
            @empty
            <div class="empty-box">
                <div class="icon">👧</div>
                <h3>Belum ada profil anak</h3>
                <p>
                    Tambahkan profil anak terlebih dahulu agar permainan dapat dimulai
                    dan hasil sesi bisa tersimpan dengan rapi.
                </p>
                <a href="{{ route('anak.create') }}" class="btn-peach">+ Tambah Anak</a>
            </div>
            @endforelse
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

            mobileMenu.querySelectorAll('a, button').forEach(item => {
                item.addEventListener('click', () => {
                    hamburger.classList.remove('open');
                    mobileMenu.classList.remove('open');
                });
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
