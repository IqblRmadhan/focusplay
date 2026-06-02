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

    $previewImage = $gameImages[$game->slug] ?? 'images/games/game-antar-rumah.png';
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
            padding: 112px 24px 56px;
        }

        .shell {
            width: min(760px, 100%);
            margin: 0 auto;
        }

        .navbar {
            width: 82%;
            max-width: 1180px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 14px 24px;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.76);
            box-shadow: 0 10px 30px rgba(37, 49, 60, 0.13);
            backdrop-filter: blur(14px);
            -webkit-backdrop-filter: blur(14px);
            position: fixed;
            top: 28px;
            left: 50%;
            transform: translateX(-50%);
            z-index: 50;
        }

        .nav-left,
        .nav-right {
            display: flex;
            align-items: center;
            gap: 16px;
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
            gap: 22px;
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

        @media (max-width: 860px) {
            body {
                background-image: url("{{ asset('images/hero-bg-mobile.webp') }}");
                background-attachment: scroll;
            }

            .page {
                padding: 112px 14px 42px;
            }

            .navbar {
                width: 92%;
                top: 18px;
                border-radius: 28px;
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

        @media (max-width: 560px) {
            .page {
                padding-top: 96px;
            }

            .navbar {
                top: 14px;
                padding: 12px 14px;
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

            .btn-soft {
                padding-inline: 13px;
            }

            .start-btn {
                width: 100%;
            }

            .intro {
                gap: 22px;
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
    <nav class="navbar" aria-label="Navigasi halaman game">
        <div class="nav-left">
            <a class="btn-soft" href="{{ route('anak.bermain', $anak->id) }}">&larr; Kembali</a>
        </div>

        <a class="brand" href="{{ route('home') }}">
            <img src="{{ asset('images/logo.webp') }}" alt="Logo FocusPlay">
            <span>FocusPlay</span>
        </a>

        <div class="nav-right">
            <div class="player-pill">{{ $anak->nama }}</div>
        </div>
    </nav>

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
</body>

</html>
