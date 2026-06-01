<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Halaman Anak - FocusPlay</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800;900&family=Baloo+2:wght@400;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --dark: #25313c;
            --yellow: #ffdd00;
            --peach: #ff9658;
            --green: #4b7f52;
            --blue: #2157d8;
            --brown: #7a4c22;
            --soft-brown: #7b5b42;
            --paper: rgba(255, 255, 255, 0.94);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            min-height: 100vh;
            font-family: 'Nunito', 'Segoe UI', Arial, sans-serif;
            color: var(--dark);
            background: #9ee7ff;
            overflow-x: hidden;
        }

        a {
            color: inherit;
            text-decoration: none;
        }

        img {
            display: block;
            max-width: 100%;
        }

        .page-bg {
            position: fixed;
            inset: 0;
            z-index: -2;
            background-color: #9ee7ff;
            background-image: url("{{ asset('images/hero-bg-desktop.webp') }}");
            background-size: cover;
            background-position: center top;
            background-repeat: no-repeat;
        }

        .page-bg::after {
            content: "";
            position: absolute;
            inset: 0;
            background:
                linear-gradient(to bottom, rgba(158, 231, 255, 0.04) 0%, rgba(255, 247, 232, 0.20) 54%, rgba(116, 199, 73, 0.16) 100%);
        }

        .navbar {
            width: 82%;
            max-width: 1180px;
            padding: 14px 24px;
            background: rgba(255, 255, 255, 0.76);
            backdrop-filter: blur(14px);
            -webkit-backdrop-filter: blur(14px);
            border-radius: 999px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            box-shadow: 0 10px 30px rgba(37, 49, 60, 0.13);
            position: fixed;
            top: 28px;
            left: 50%;
            transform: translateX(-50%);
            z-index: 50;
        }

        .nav-left,
        .nav-right {
            display: flex;
            gap: 16px;
            align-items: center;
            font-size: 13px;
            font-weight: 900;
        }

        .brand {
            min-width: 150px;
            height: 64px;
            padding: 8px 18px 8px 10px;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.84);
            border: 2px solid rgba(33, 87, 216, 0.12);
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            position: absolute;
            left: 50%;
            top: 50%;
            transform: translate(-50%, -50%);
            box-shadow: 0 8px 20px rgba(37, 49, 60, 0.08);
        }

        .brand img {
            width: 44px;
            height: 44px;
            object-fit: contain;
        }

        .brand span {
            font-family: 'Baloo 2', cursive;
            font-size: 17px;
            font-weight: 900;
            white-space: nowrap;
        }

        .btn,
        .btn-outline,
        .btn-play,
        .btn-soft {
            min-height: 44px;
            border: 0;
            border-radius: 999px;
            padding: 11px 18px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font: inherit;
            font-size: 14px;
            font-weight: 900;
            cursor: pointer;
            transition: transform 0.22s ease, box-shadow 0.22s ease, background 0.22s ease;
            white-space: nowrap;
        }

        .btn:hover,
        .btn-outline:hover,
        .btn-play:hover,
        .btn-soft:hover {
            transform: translateY(-3px);
        }

        .btn-outline {
            color: var(--blue);
            background: rgba(255, 255, 255, 0.78);
            border: 2px solid rgba(33, 87, 216, 0.22);
        }

        .btn-soft {
            color: var(--brown);
            background: rgba(255, 255, 255, 0.86);
            border: 2px solid rgba(201, 123, 42, 0.18);
            box-shadow: 0 8px 22px rgba(113, 73, 38, 0.10);
        }

        .btn-play {
            width: 100%;
            color: var(--dark);
            background: linear-gradient(135deg, var(--yellow), var(--peach));
            box-shadow: 0 8px 0 rgba(255, 150, 88, 0.22), 0 16px 26px rgba(121, 80, 42, 0.12);
        }

        .page {
            width: 100%;
            min-height: 100vh;
            padding: 132px 24px 76px;
            position: relative;
            z-index: 1;
        }

        .container {
            width: min(1080px, 100%);
            margin: 0 auto;
        }

        .hero {
            display: grid;
            grid-template-columns: minmax(0, 1fr) minmax(220px, 310px);
            gap: 24px;
            align-items: end;
            margin-bottom: 28px;
        }

        .badge {
            display: inline-flex;
            padding: 9px 22px;
            margin-bottom: 16px;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.88);
            border: 2px solid rgba(201, 123, 42, 0.18);
            color: #c97b2a;
            font-size: 13px;
            font-weight: 900;
            box-shadow: 0 8px 22px rgba(113, 73, 38, 0.10);
        }

        .hero h1 {
            max-width: 680px;
            font-family: 'Baloo 2', cursive;
            font-size: clamp(36px, 6vw, 62px);
            line-height: 1.02;
            font-weight: 800;
            color: var(--brown);
            text-shadow: 0 2px 12px rgba(255, 255, 255, 0.64);
            margin-bottom: 12px;
        }

        .hero h1 span {
            color: #ff8a3d;
            font-weight: 900;
        }

        .hero p {
            max-width: 650px;
            color: var(--soft-brown);
            line-height: 1.8;
            font-weight: 900;
            text-shadow: 0 2px 10px rgba(255, 255, 255, 0.48);
        }

        .player-panel {
            padding: 18px;
            border-radius: 28px;
            background: var(--paper);
            border: 2px solid rgba(255, 255, 255, 0.78);
            box-shadow: 8px 10px 0 rgba(255, 150, 88, 0.16), 0 16px 30px rgba(121, 80, 42, 0.12);
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .avatar {
            width: 78px;
            height: 78px;
            flex: 0 0 auto;
            border-radius: 26px;
            background-color: #fff4de;
            background-image: var(--avatar-url);
            background-position: center;
            background-repeat: no-repeat;
            background-size: contain;
            box-shadow: inset 0 -5px 0 rgba(122, 76, 34, 0.08);
        }

        .player-panel span {
            display: block;
            color: var(--soft-brown);
            font-size: 13px;
            font-weight: 900;
            margin-bottom: 3px;
        }

        .player-panel strong {
            display: block;
            font-family: 'Baloo 2', cursive;
            color: var(--brown);
            font-size: 30px;
            line-height: 1;
        }

        .game-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 22px;
            align-items: stretch;
        }

        .game-card {
            min-height: 440px;
            border-radius: 32px;
            background: var(--paper);
            border: 2px solid rgba(255, 255, 255, 0.82);
            box-shadow: 8px 10px 0 rgba(255, 150, 88, 0.16), 0 18px 34px rgba(121, 80, 42, 0.13);
            overflow: hidden;
            display: flex;
            flex-direction: column;
            transition: transform 0.24s ease, box-shadow 0.24s ease;
        }

        .game-card:hover {
            transform: translateY(-8px);
            box-shadow: 10px 14px 0 rgba(255, 150, 88, 0.15), 0 24px 42px rgba(121, 80, 42, 0.18);
        }

        .game-head {
            padding: 22px 22px 12px;
        }

        .game-head h2 {
            font-family: 'Baloo 2', cursive;
            color: var(--brown);
            font-size: clamp(25px, 2.4vw, 30px);
            line-height: 1.05;
            font-weight: 900;
            margin-bottom: 10px;
        }

        .game-meta {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
        }

        .chip {
            padding: 7px 11px;
            border-radius: 999px;
            background: #edf6ff;
            color: var(--blue);
            font-size: 12px;
            font-weight: 900;
        }

        .game-thumb {
            height: clamp(165px, 16vw, 200px);
            margin: 0 22px;
            border-radius: 24px;
            overflow: hidden;
            padding: clamp(14px, 1.6vw, 18px);
            background: linear-gradient(180deg, #ddf7ff, #fff4de);
            display: grid;
            place-items: center;
        }

        .game-thumb img {
            width: auto;
            max-width: 88%;
            height: auto;
            max-height: 88%;
            object-fit: contain;
            object-position: center;
            filter: drop-shadow(0 14px 18px rgba(37, 49, 60, 0.14));
        }

        .game-body {
            flex: 1;
            padding: 22px;
            display: flex;
            flex-direction: column;
        }

        .game-body p {
            color: var(--soft-brown);
            line-height: 1.65;
            font-size: 15px;
            font-weight: 800;
            min-height: 74px;
            margin-top: auto;
            margin-bottom: 16px;
        }

        .empty-box {
            max-width: 650px;
            margin: 34px auto 0;
            padding: 42px;
            border-radius: 34px;
            background: var(--paper);
            border: 2px solid rgba(255, 255, 255, 0.82);
            box-shadow: 8px 10px 0 rgba(255, 150, 88, 0.16), 0 18px 34px rgba(121, 80, 42, 0.13);
            text-align: center;
        }

        .empty-box h2 {
            font-family: 'Baloo 2', cursive;
            color: var(--brown);
            font-size: 34px;
            line-height: 1.1;
            margin-bottom: 10px;
        }

        .empty-box p {
            color: var(--soft-brown);
            line-height: 1.75;
            font-weight: 800;
        }

        @media (max-width: 1060px) {
            .navbar {
                width: 90%;
            }

            .container {
                width: min(820px, 100%);
            }

            .game-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .game-card {
                min-height: 430px;
            }

            .game-thumb {
                height: 190px;
            }
        }

        @media (max-width: 820px) {
            .navbar {
                width: 92%;
                top: 18px;
                border-radius: 28px;
            }

            .page-bg {
                background-image: url("{{ asset('images/hero-bg-mobile.webp') }}");
            }

            .nav-left,
            .nav-right {
                gap: 10px;
            }

            .brand {
                position: static;
                transform: none;
                height: 54px;
                min-width: auto;
            }

            .brand img {
                width: 38px;
                height: 38px;
            }

            .brand span {
                font-size: 16px;
            }

            .page {
                padding-top: 112px;
            }

            .hero {
                grid-template-columns: 1fr;
                gap: 18px;
            }

            .player-panel {
                max-width: 420px;
            }

            .game-grid {
                gap: 18px;
            }
        }

        @media (max-width: 640px) {
            .page {
                padding: 96px 14px 54px;
            }

            .navbar {
                top: 14px;
                padding: 12px 14px;
            }

            .nav-left .btn-soft {
                padding-inline: 13px;
            }

            .nav-right {
                display: none;
            }

            .brand {
                height: 48px;
                padding: 6px 13px 6px 7px;
            }

            .brand img {
                width: 34px;
                height: 34px;
            }

            .brand span {
                font-size: 15px;
            }

            .hero h1 {
                font-size: 34px;
            }

            .hero p {
                font-size: 14px;
            }

            .game-grid {
                grid-template-columns: 1fr;
                max-width: 390px;
                margin: 0 auto;
            }

            .game-card {
                min-height: 0;
                border-radius: 28px;
            }

            .game-thumb {
                height: 176px;
                margin-inline: 18px;
                border-radius: 22px;
            }

            .game-thumb img {
                max-width: 84%;
                max-height: 84%;
            }

            .game-head,
            .game-body {
                padding-inline: 18px;
            }

            .game-body p {
                min-height: 0;
            }

            .empty-box {
                padding: 34px 22px;
                border-radius: 28px;
            }
        }

        @media (max-width: 430px) {
            .navbar {
                width: 94%;
                border-radius: 22px;
            }

            .nav-left .btn-soft {
                min-height: 40px;
                padding: 9px 12px;
                font-size: 13px;
            }

            .brand {
                min-width: 0;
            }

            .brand span {
                display: none;
            }

            .hero h1 {
                font-size: 31px;
            }

            .player-panel {
                padding: 14px;
                border-radius: 24px;
            }

            .avatar {
                width: 64px;
                height: 64px;
                border-radius: 22px;
            }

            .player-panel strong {
                font-size: 26px;
            }

            .game-head {
                padding-top: 19px;
            }

            .game-head h2 {
                font-size: 25px;
            }

            .game-thumb {
                height: 155px;
            }
        }
    </style>
</head>

<body>
    @php
        $gameImages = [
            'antar-si-domba' => 'images/games/game-antar-rumah.png',
            'pasang-kartu' => 'images/games/game-pasang-kartu.png',
            'urutkan-angka' => 'images/games/game-urut-angka.png',
        ];

        $gameFocus = [
            'antar-si-domba' => ['Warna', 'Koordinasi'],
            'pasang-kartu' => ['Memori', 'Konsentrasi'],
            'urutkan-angka' => ['Logika', 'Urutan'],
        ];

        $avatar = $anak->karakter ?: 'karakter_biru.png';
    @endphp

    <div class="page-bg"></div>

    <nav class="navbar">
        <div class="nav-left">
            <a href="{{ route('pilih-peran') }}" class="btn-soft">&larr; Kembali</a>
        </div>

        <a href="{{ route('home') }}" class="brand">
            <img src="{{ asset('images/logo.webp') }}" alt="Logo FocusPlay">
            <span>FocusPlay</span>
        </a>

        <div class="nav-right">
            <a href="{{ route('dashboard', ['anak_id' => $anak->id]) }}" class="btn-outline">Dashboard</a>
        </div>
    </nav>

    <main class="page">
        <div class="container">
            <section class="hero">
                <div>
                    <span class="badge">Pilih Permainan</span>
                    <h1>Halo, {{ $anak->nama }}! Mau <span>main apa?</span></h1>
                    <p>
                        Pilih permainan yang kamu suka. Setiap permainan akan menyimpan skor,
                        durasi, akurasi, dan fase agar orang tua bisa melihat perkembanganmu.
                    </p>
                </div>

                <aside class="player-panel">
                    <div class="avatar" style="--avatar-url: url('{{ asset('images/karakter/' . $avatar) }}')"></div>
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

                <article class="game-card">
                    <div class="game-head">
                        <h2>{{ $game->nama_game }}</h2>

                        <div class="game-meta">
                            @foreach (($gameFocus[$game->slug] ?? ['Fokus', 'Latihan']) as $focus)
                                <span class="chip">{{ $focus }}</span>
                            @endforeach
                        </div>
                    </div>

                    <div class="game-thumb">
                        <img
                            src="{{ asset($gameImages[$game->slug] ?? 'images/games/game-antar-rumah.png') }}"
                            alt="{{ $game->nama_game }}">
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

    @include('layout.footer')
</body>

</html>
