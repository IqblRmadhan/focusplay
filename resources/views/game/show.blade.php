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

    <style>
        :root {
            --dark: #25313c;
            --ink: #17406f;
            --blue: #2157d8;
            --blue-soft: #eaf4ff;
            --green: #3f7a4a;
            --green-dark: #2f6138;
            --yellow: #ffdd00;
            --peach: #ff9658;
            --muted: #5f6d78;
            --paper: rgba(255, 255, 255, 0.94);
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            min-height: 100vh;
            font-family: 'Nunito', 'Segoe UI', Arial, sans-serif;
            color: var(--dark);
            background: #9ee7ff url("{{ asset('images/hero-bg-desktop.webp') }}") center top / cover fixed no-repeat;
            overflow-x: hidden;
        }

        a {
            color: inherit;
            text-decoration: none;
        }

        .page {
            min-height: 100vh;
            padding: 20px 24px 56px;
        }

        .shell {
            width: min(760px, 100%);
            margin: 0 auto;
        }

        .navbar {
            width: 82%;
            max-width: 1180px;
            margin: 28px auto 0;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 14px 24px;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.74);
            box-shadow: 0 10px 30px rgba(37, 49, 60, 0.13);
            backdrop-filter: blur(14px);
            -webkit-backdrop-filter: blur(14px);
            position: sticky;
            top: 18px;
            z-index: 100;
            transition: 0.3s ease;
        }

        .nav-left,
        .nav-right {
            display: flex;
            align-items: center;
            gap: 24px;
            font-size: 13px;
            font-weight: 900;
        }

        .nav-left a,
        .nav-right a {
            transition: 0.25s ease;
            letter-spacing: 0.2px;
        }

        .nav-left a:hover,
        .nav-right a:hover {
            color: var(--blue);
            transform: translateY(-2px);
        }

        .brand {
            width: auto;
            min-width: 150px;
            height: 64px;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.82);
            border: 2px solid rgba(33, 87, 216, 0.12);
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            position: absolute;
            left: 50%;
            top: 50%;
            transform: translate(-50%, -50%);
            padding: 8px 18px 8px 10px;
            transition: 0.25s ease;
            box-shadow: 0 8px 20px rgba(37, 49, 60, 0.08);
        }

        .brand:hover {
            transform: translate(-50%, -50%) scale(1.04);
        }

        .brand img {
            width: 44px;
            height: 44px;
            object-fit: contain;
            flex-shrink: 0;
        }

        .brand span {
            font-family: 'Baloo 2', cursive;
            font-size: 17px;
            font-weight: 900;
            color: var(--dark);
            white-space: nowrap;
            letter-spacing: -0.3px;
        }

        .logout-form {
            display: inline-flex;
        }

        .btn-outline {
            padding: 10px 24px;
            border: 2px solid var(--blue);
            color: var(--blue);
            background: rgba(255, 255, 255, 0.7);
            border-radius: 999px;
            font-weight: 900;
            font-family: 'Nunito', sans-serif;
            transition: 0.25s ease;
            letter-spacing: 0.2px;
            cursor: pointer;
        }

        .btn-outline:hover {
            background: var(--blue);
            color: white !important;
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(33, 87, 216, 0.25);
        }

        .hamburger {
            display: none;
            flex-direction: column;
            gap: 5px;
            cursor: pointer;
            padding: 8px;
            border-radius: 12px;
            transition: 0.2s ease;
            background: none;
            border: none;
        }

        .hamburger span {
            display: block;
            width: 24px;
            height: 2.5px;
            background: var(--dark);
            border-radius: 4px;
            transition: 0.3s ease;
        }

        .hamburger.open span:nth-child(1) {
            transform: translateY(7.5px) rotate(45deg);
        }

        .hamburger.open span:nth-child(2) {
            opacity: 0;
            transform: scaleX(0);
        }

        .hamburger.open span:nth-child(3) {
            transform: translateY(-7.5px) rotate(-45deg);
        }

        .mobile-menu {
            display: block;
            position: fixed;
            top: 92px;
            right: max(24px, calc((100vw - 1180px) / 2));
            width: 260px;
            padding: 18px;
            background: rgba(255, 248, 235, 0.96);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            z-index: 9999;
            border-radius: 26px;
            border: 2px solid rgba(255, 255, 255, 0.85);
            box-shadow: 0 18px 40px rgba(37, 49, 60, 0.22);
            opacity: 0;
            visibility: hidden;
            transform: translateY(-12px) scale(0.96);
            transform-origin: top right;
            transition: opacity 0.25s ease, transform 0.25s ease, visibility 0.25s ease;
        }

        .mobile-menu.open {
            opacity: 1;
            visibility: visible;
            transform: translateY(0) scale(1);
        }

        .mobile-menu a,
        .mobile-menu button {
            width: 100%;
            color: var(--dark);
            font-size: 16px;
            font-weight: 900;
            font-family: 'Nunito', sans-serif;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 13px 14px;
            border-radius: 18px;
            transition: 0.2s ease;
            background: transparent;
            border: none;
            cursor: pointer;
            text-align: left;
        }

        .mobile-menu a:hover,
        .mobile-menu button:hover {
            color: var(--blue);
            background: rgba(33, 87, 216, 0.08);
            transform: translateX(4px);
        }

        .mobile-menu .btn-mobile-daftar {
            justify-content: center;
            margin-top: 10px;
            background: linear-gradient(135deg, var(--yellow) 0%, var(--peach) 100%);
            color: #fff;
            box-shadow: 0 8px 18px rgba(255, 150, 88, 0.20);
        }

        .mobile-menu .close-btn {
            display: none;
        }

        .mobile-menu::before {
            content: "";
            position: absolute;
            top: -10px;
            right: 24px;
            width: 20px;
            height: 20px;
            background: rgba(255, 248, 235, 0.96);
            transform: rotate(45deg);
            border-left: 2px solid rgba(255, 255, 255, 0.85);
            border-top: 2px solid rgba(255, 255, 255, 0.85);
        }

        .btn-soft,
        .player-pill {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 44px;
            padding: 11px 18px;
            border-radius: 999px;
            transition: 0.22s ease;
            font-weight: 900;
            white-space: nowrap;
        }

        .btn-soft {
            color: #7a4c22;
            background: rgba(255, 255, 255, 0.86);
            border: 2px solid rgba(201, 123, 42, 0.18);
            box-shadow: 0 8px 22px rgba(113, 73, 38, 0.10);
        }

        .btn-soft:hover {
            transform: translateY(-3px);
        }

        .back-wrap {
            width: min(760px, 100%);
            margin: 22px auto 18px;
        }

        .back-wrap .btn-soft {
            min-height: 34px;
            padding: 8px 14px;
            font-size: 12px;
            box-shadow: 0 5px 14px rgba(113, 73, 38, 0.10);
        }

        .player-pill {
            color: var(--blue);
            background: rgba(255, 255, 255, 0.78);
            border: 2px solid rgba(33, 87, 216, 0.22);
        }

        .hero {
            display: grid;
            gap: 24px;
            border-radius: 30px;
            padding: clamp(24px, 3vw, 34px);
            border: 2px solid rgba(255, 255, 255, 0.76);
            background: var(--paper);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            box-shadow: 10px 12px 0 rgba(33, 87, 216, 0.10), 0 20px 42px rgba(37, 49, 60, 0.14);
        }

        .hero-main {
            display: grid;
            grid-template-columns: 220px 1fr;
            gap: 24px;
            align-items: center;
        }

        .intro {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }

        .eyebrow {
            width: max-content;
            max-width: 100%;
            padding: 5px 12px;
            border-radius: 999px;
            background: var(--blue-soft);
            color: var(--blue);
            border: 2px solid rgba(33, 87, 216, 0.12);
            font-size: 10px;
            font-weight: 900;
            margin-bottom: 12px;
        }

        h1 {
            font-family: 'Baloo 2', cursive;
            font-size: 25px;
            line-height: 1.2;
            color: var(--ink);
            letter-spacing: 0;
            margin-bottom: 10px;
        }

        .description {
            max-width: 100%;
            color: var(--muted);
            font-size: 13px;
            line-height: 1.65;
            font-weight: 700;
            margin-bottom: 0;
        }

        .actions {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 14px;
        }

        .start-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 38px;
            border-radius: 999px;
            padding: 9px 16px;
            font-size: 12px;
            font-weight: 900;
            transition: 0.2s ease;
        }

        .start-btn {
            min-width: 130px;
            background: linear-gradient(135deg, var(--green), var(--green-dark));
            color: white;
            box-shadow: 0 5px 0 rgba(47, 97, 56, 0.22);
        }

        .quick-info {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
        }

        .quick-info div {
            display: flex;
            align-items: center;
            gap: 6px;
            padding: 6px 10px;
            border-radius: 999px;
            background: rgba(234, 244, 255, 0.76);
            border: 2px solid rgba(33, 87, 216, 0.08);
        }

        .quick-info span {
            color: #74808a;
            font-size: 10px;
            font-weight: 900;
        }

        .quick-info strong {
            color: var(--ink);
            font-size: 10px;
        }

        .start-btn:hover {
            transform: translateY(-3px);
        }

        .side {
            display: grid;
            gap: 18px;
        }

        .preview-panel {
            overflow: hidden;
            justify-self: center;
            width: min(220px, 100%);
        }

        .preview-art {
            min-height: 0;
            border-radius: 20px;
            background: linear-gradient(180deg, #f3fbff 0%, #dff3ff 100%);
            display: grid;
            place-items: center;
            padding: 0;
            overflow: hidden;
        }

        .preview-art img {
            width: 100%;
            height: 100%;
            aspect-ratio: 1 / 1;
            object-fit: cover;
            border-radius: 20px;
            filter: none;
        }

        .instruction-panel {
            padding-top: 2px;
        }

        .instruction-panel h2 {
            font-family: 'Baloo 2', cursive;
            color: var(--ink);
            font-size: 20px;
            line-height: 1;
            margin-bottom: 16px;
        }

        .steps {
            display: grid;
            gap: 12px;
            list-style: none;
            font-size: 15px;
        }

        .steps li {
            display: grid;
            grid-template-columns: 34px 1fr;
            align-items: center;
            gap: 12px;
            color: var(--muted);
            font-weight: 600;
            line-height: 1.5;
        }

        .steps span {
            width: 34px;
            height: 34px;
            border-radius: 50%;
            display: grid;
            place-items: center;
            background: var(--yellow);
            color: var(--dark);
            font-weight: 900;
            box-shadow: 0 5px 0 rgba(255, 150, 88, 0.22);
        }

        @media (max-width: 1100px) {
            .navbar {
                width: 90%;
                margin-top: 24px;
            }
        }

        @media (max-width: 900px) {
            body {
                background-image: url("{{ asset('images/hero-bg-mobile.webp') }}");
                background-attachment: scroll;
            }

            .page {
                padding: 18px 14px 42px;
            }

            .navbar {
                width: 90%;
                top: 16px;
                padding: 14px 22px;
                border-radius: 32px;
            }

            .nav-left,
            .nav-right {
                display: none;
            }

            .brand {
                position: static;
                transform: none;
                height: 54px;
                min-width: auto;
                padding: 7px 16px 7px 8px;
            }

            .brand:hover {
                transform: scale(1.03);
            }

            .brand img {
                width: 38px;
                height: 38px;
            }

            .brand span {
                font-size: 16px;
            }

            .hamburger {
                display: flex;
            }

            .hero {
                border-radius: 24px;
            }

            .hero-main {
                grid-template-columns: 170px 1fr;
                gap: 18px;
            }

            .preview-panel {
                width: min(170px, 100%);
            }
        }

        @media (max-width: 620px) {
            .navbar {
                width: 92%;
                margin-top: 14px;
                padding: 14px 18px;
                border-radius: 24px;
            }

            .mobile-menu {
                top: 82px;
                right: 4%;
                width: min(300px, 92vw);
            }

            .back-wrap .btn-soft {
                min-height: 32px;
                padding: 7px 12px;
                font-size: 11px;
            }

            .brand {
                height: 48px;
            }

            .brand img {
                width: 34px;
                height: 34px;
            }

            .brand span {
                font-size: 15px;
            }

            .btn-soft {
                padding-inline: 13px;
            }

            .start-btn {
                width: 100%;
            }

            .intro {
                gap: 20px;
            }

            .hero-main {
                grid-template-columns: 1fr;
            }

            .preview-panel {
                width: min(180px, 100%);
            }

            h1 {
                font-size: 12px;
            }

            .description {
                font-size: 10px;
            }
        }
    </style>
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
