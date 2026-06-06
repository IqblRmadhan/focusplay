@php
    $gameImages = [
        'antar-si-domba' => 'images/games/antar-si-domba/icon_antar_si_domba.png',
        'pasang-kartu' => 'images/games/game-pasang-kartu.png',
        'urutkan-angka' => 'images/games/game-urut-angka.png',
    ];

    $gameInstructions = [
        'antar-si-domba' => [
            'Amati warna domba yang muncul di layar.',
            'Seret domba ke rumah dengan warna yang sama.',
            'Jawaban benar menambah skor dan membantu naik fase.',
        ],
        'pasang-kartu' => [
            'Buka dua kartu dalam satu giliran.',
            'Cari pasangan gambar yang sama.',
            'Ingat posisi kartu agar lebih cepat menemukan pasangan.',
        ],
        'urutkan-angka' => [
            'Perhatikan angka yang muncul di layar.',
            'Klik angka dari yang paling kecil ke paling besar.',
            'Tetap tenang agar urutan tidak terlewat.',
        ],
    ];

    $gameFocus = [
        'antar-si-domba' => 'Fokus warna dan koordinasi gerak',
        'pasang-kartu' => 'Memori visual dan konsentrasi',
        'urutkan-angka' => 'Urutan angka dan ketelitian',
    ];

    $previewImage = $gameImages[$game->slug] ?? 'images/games/antar-si-domba/icon_antar_si_domba.png';
    $instructions = $gameInstructions[$game->slug] ?? ['Ikuti instruksi permainan dengan baik.', 'Selesaikan tantangan sampai waktu habis.', 'Minta pendampingan orang tua bila diperlukan.'];
    $focusText = $gameFocus[$game->slug] ?? 'Latihan atensi dan ketelitian';
@endphp

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $game->nama_game }} - FocusPlay</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;700;800;900&family=Baloo+2:wght@600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/game-show.css') }}">
</head>

<body>
    <div class="mobile-menu" id="mobileMenu">
        <span class="close-btn" id="closeMenu">x</span>
        <a href="{{ route('home') }}#home" onclick="closeMenu()">Home</a>
        <a href="{{ route('home') }}#fitur" onclick="closeMenu()">Fitur</a>
        <a href="{{ route('home') }}#faq" onclick="closeMenu()">FAQ</a>
        <a href="{{ route('dashboard') }}" onclick="closeMenu()">Dashboard</a>
        <a href="{{ route('anak.bermain', $anak->id) }}" class="btn-mobile-daftar" onclick="closeMenu()">Kembali</a>
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit">Logout</button>
        </form>
    </div>

    <nav class="navbar" aria-label="Navigasi halaman game">
        <div class="nav-left">
            <a href="{{ route('home') }}#home">Home</a>
            <a href="{{ route('home') }}#fitur">Fitur</a>
            <a href="{{ route('home') }}#faq">FAQ</a>
        </div>

        <a class="brand" href="{{ route('home') }}">
            <img src="{{ asset('images/logo.webp') }}" alt="Logo FocusPlay">
            <span>FocusPlay</span>
        </a>

        <div class="nav-right">
            <a href="{{ route('dashboard') }}">Dashboard</a>
            <form class="logout-form" action="{{ route('logout') }}" method="POST">
                @csrf
                <button class="btn-outline" type="submit">Logout</button>
            </form>
        </div>

        <button class="hamburger" id="hamburger" aria-label="Menu">
            <span></span><span></span><span></span>
        </button>
    </nav>

    <div class="back-wrap">
        <a class="btn-soft" href="{{ route('anak.bermain', $anak->id) }}">&larr; Kembali</a>
    </div>

    <main class="page">
        <div class="shell">
            <section class="hero">
                <div class="hero-main">
                    <div class="side">
                        <div class="preview-panel">
                            <div class="preview-art">
                                <img src="{{ asset($previewImage) }}" alt="Preview {{ $game->nama_game }}">
                            </div>
                        </div>
                    </div>

                    <div class="intro">
                        <div>
                            <div class="eyebrow">{{ $focusText }}</div>
                            <h1>{{ $game->nama_game }}</h1>
                            <p class="description">{{ $game->deskripsi }}</p>
                        </div>

                        <div class="quick-info">
                            <div>
                                <span>Latihan</span>
                                <strong>{{ $focusText }}</strong>
                            </div>
                            <div>
                                <span>Panduan</span>
                                <strong>{{ count($instructions) }} langkah bermain</strong>
                            </div>
                        </div>

                        <div class="actions">
                            <a class="start-btn" href="{{ route('game.play', ['slug' => $game->slug, 'anak_id' => $anak->id]) }}">
                                Mulai Bermain
                            </a>
                        </div>
                    </div>
                </div>

                <div class="instruction-panel">
                    <h2>Cara Bermain</h2>
                    <ol class="steps">
                        @foreach ($instructions as $instruction)
                        <li>
                            <span>{{ $loop->iteration }}</span>
                            <p>{{ $instruction }}</p>
                        </li>
                        @endforeach
                    </ol>
                </div>
            </section>
        </div>
    </main>

    @include('layout.footer')

    <script>
        const hamburger = document.getElementById('hamburger');
        const mobileMenu = document.getElementById('mobileMenu');
        const closeMenuBtn = document.getElementById('closeMenu');

        if (hamburger && mobileMenu) {
            hamburger.addEventListener('click', () => {
                hamburger.classList.toggle('open');
                mobileMenu.classList.toggle('open');
                document.body.style.overflow = '';
            });
        }

        if (closeMenuBtn) {
            closeMenuBtn.addEventListener('click', closeMenu);
        }

        function closeMenu() {
            if (hamburger) hamburger.classList.remove('open');
            if (mobileMenu) mobileMenu.classList.remove('open');
            document.body.style.overflow = '';
        }

        document.addEventListener('click', (event) => {
            if (!mobileMenu || !hamburger) return;

            if (!mobileMenu.contains(event.target) && !hamburger.contains(event.target)) {
                closeMenu();
            }
        });

        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape') closeMenu();
        });
    </script>
</body>

</html>
