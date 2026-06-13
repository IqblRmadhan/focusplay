<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Halaman Anak - FocusPlay</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800;900&family=Baloo+2:wght@400;600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/anak-bermain.css') }}">
    <link rel="stylesheet" href="{{ asset('css/navbar.css') }}">
    <link rel="stylesheet" href="{{ asset('css/buttons.css') }}">
</head>

<body class="site-navbar-page">
    @php
        $gameImages = [
            'antar-si-domba' => 'images/games/antar-si-domba/icon_antar_si_domba.webp',
            'pasang-kartu' => 'images/games/game-pasang-kartu.webp',
            'urutkan-angka' => 'images/games/game-urut-angka.webp',
        ];

        $avatar = $anak->karakter ?: 'karakter_biru.png';
    @endphp

    <div class="page-bg"></div>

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

        <div class="nav-right"></div>

        <button class="hamburger" id="hamburger" aria-label="Menu">
            <span></span><span></span><span></span>
        </button>
    </nav>

    <div class="mobile-menu" id="mobileMenu">
        <a href="{{ route('home') }}#home">Home</a>
        <a href="{{ route('home') }}#fitur">Fitur</a>
        <a href="{{ route('home') }}#faq">FAQ</a>
    </div>

    <main class="page">
        <div class="container">
            <a href="{{ route('pilih-peran') }}" class="btn-kembali">Kembali</a>

            <section class="hero">
                <div>
                    <h1>Halo, {{ $anak->nama }}! Mau <span>main apa?</span></h1>
                    <p>
                        Pilih permainan yang kamu suka. Setiap permainan akan menyimpan skor,
                        durasi, akurasi, dan fase agar orang tua bisa melihat perkembanganmu.
                    </p>
                </div>

                <aside class="player-panel">
                    <div class="avatar">
                        <img src="{{ asset('images/karakter/' . $avatar) }}" alt="Karakter {{ $anak->nama }}">
                    </div>
                    <div>
                        <span>Profil aktif</span>
                        <strong>{{ $anak->nama }}</strong>
                    </div>
                </aside>
            </section>

            @forelse ($games as $game)
                @if ($loop->first)
                    <section class="game-grid" aria-label="Daftar permainan">
                @endif

                <article class="game-card" data-url="{{ route('game.show', ['slug' => $game->slug, 'anak_id' => $anak->id]) }}">
                    <div class="game-thumb">
                        <img
                            src="{{ asset($gameImages[$game->slug] ?? 'images/games/game-antar-rumah.png') }}"
                            alt="{{ $game->nama_game }}">
                    </div>

                    <div class="game-head">
                        <h2>{{ $game->nama_game }}</h2>
                    </div>

                    <div class="game-body">
                        <p>{{ $game->deskripsi }}</p>

                        <a href="{{ route('game.show', ['slug' => $game->slug, 'anak_id' => $anak->id]) }}" class="btn-play">
                            Mainkan Sekarang
                        </a>
                    </div>
                </article>

                @if ($loop->last)
                    </section>
                @endif
            @empty
                <section class="empty-box">
                    <h2>Belum ada permainan</h2>
                    <p>Permainan belum tersedia. Coba kembali lagi setelah data game ditambahkan.</p>
                </section>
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

            document.addEventListener('click', (event) => {
                if (!hamburger.contains(event.target) && !mobileMenu.contains(event.target)) {
                    hamburger.classList.remove('open');
                    mobileMenu.classList.remove('open');
                }
            });
        }

        // Make game cards clickable
        const gameCards = document.querySelectorAll('.game-card');
        gameCards.forEach(card => {
            card.addEventListener('click', (e) => {
                if (!e.target.closest('.btn-play')) {
                    const url = card.dataset.url;
                    if (url) window.location.href = url;
                }
            });
        });
    </script>

    @include('layout.footer')
</body>

</html>
