@php
    $gameImages = [
        'antar-si-domba' => 'images/games/game-antar-rumah.png',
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
            padding: 34px 24px 56px;
        }

        .shell {
            width: min(1120px, 100%);
            margin: 0 auto;
        }

        .topbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 18px;
            margin-bottom: 34px;
        }

        .back-link,
        .player-pill {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 48px;
            padding: 12px 18px;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.88);
            border: 2px solid rgba(33, 87, 216, 0.14);
            box-shadow: 0 10px 26px rgba(37, 49, 60, 0.12);
            font-weight: 900;
        }

        .back-link {
            color: var(--ink);
            transition: 0.2s ease;
        }

        .back-link:hover {
            transform: translateY(-2px);
            color: var(--blue);
        }

        .player-pill {
            color: var(--blue);
            background: rgba(234, 244, 255, 0.92);
        }

        .hero {
            display: grid;
            grid-template-columns: minmax(0, 1.05fr) minmax(320px, 0.95fr);
            gap: 28px;
            align-items: stretch;
        }

        .intro,
        .preview-panel,
        .instruction-panel {
            border: 2px solid rgba(255, 255, 255, 0.76);
            background: var(--paper);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            box-shadow: 10px 12px 0 rgba(33, 87, 216, 0.10), 0 20px 42px rgba(37, 49, 60, 0.14);
        }

        .intro {
            border-radius: 30px;
            padding: clamp(28px, 4vw, 46px);
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .eyebrow {
            width: max-content;
            max-width: 100%;
            padding: 9px 18px;
            border-radius: 999px;
            background: var(--blue-soft);
            color: var(--blue);
            border: 2px solid rgba(33, 87, 216, 0.12);
            font-size: 13px;
            font-weight: 900;
            margin-bottom: 18px;
        }

        h1 {
            font-family: 'Baloo 2', cursive;
            font-size: clamp(38px, 6vw, 66px);
            line-height: 0.98;
            color: var(--ink);
            letter-spacing: 0;
            margin-bottom: 18px;
        }

        .description {
            max-width: 640px;
            color: var(--muted);
            font-size: 17px;
            line-height: 1.75;
            font-weight: 800;
            margin-bottom: 28px;
        }

        .actions {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 14px;
        }

        .start-btn,
        .secondary-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 56px;
            border-radius: 999px;
            padding: 15px 24px;
            font-weight: 900;
            transition: 0.2s ease;
        }

        .start-btn {
            min-width: 190px;
            background: linear-gradient(135deg, var(--green), var(--green-dark));
            color: white;
            box-shadow: 0 8px 0 rgba(47, 97, 56, 0.22);
        }

        .secondary-btn {
            background: rgba(255, 255, 255, 0.86);
            color: var(--blue);
            border: 2px solid rgba(33, 87, 216, 0.16);
        }

        .start-btn:hover,
        .secondary-btn:hover {
            transform: translateY(-3px);
        }

        .side {
            display: grid;
            gap: 22px;
        }

        .preview-panel {
            border-radius: 30px;
            padding: 22px;
            overflow: hidden;
        }

        .preview-art {
            min-height: 270px;
            border-radius: 22px;
            background: linear-gradient(180deg, #f3fbff 0%, #dff3ff 100%);
            display: grid;
            place-items: center;
            padding: 18px;
            overflow: hidden;
        }

        .preview-art img {
            width: min(100%, 360px);
            max-height: 260px;
            object-fit: contain;
            filter: drop-shadow(0 16px 18px rgba(37, 49, 60, 0.16));
        }

        .meta-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 12px;
            margin-top: 16px;
        }

        .meta-item {
            min-height: 78px;
            padding: 14px;
            border-radius: 18px;
            background: #f8fbff;
            border: 2px solid rgba(33, 87, 216, 0.08);
        }

        .meta-item span {
            display: block;
            color: #74808a;
            font-size: 12px;
            font-weight: 900;
            margin-bottom: 6px;
        }

        .meta-item strong {
            color: var(--ink);
            font-size: 15px;
            line-height: 1.35;
        }

        .instruction-panel {
            border-radius: 26px;
            padding: 22px;
        }

        .instruction-panel h2 {
            font-family: 'Baloo 2', cursive;
            color: var(--ink);
            font-size: 28px;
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
            font-weight: 800;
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
                padding: 20px 14px 42px;
            }

            .topbar {
                margin-bottom: 18px;
            }

            .hero {
                grid-template-columns: 1fr;
            }

            .intro,
            .preview-panel,
            .instruction-panel {
                border-radius: 24px;
            }

            .preview-art {
                min-height: 220px;
            }
        }

        @media (max-width: 560px) {
            .topbar {
                align-items: stretch;
                flex-direction: column;
            }

            .back-link,
            .player-pill,
            .start-btn,
            .secondary-btn {
                width: 100%;
            }

            .intro {
                padding: 26px 20px;
            }

            h1 {
                font-size: 38px;
            }

            .description {
                font-size: 15px;
            }

            .meta-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>
    <main class="page">
        <div class="shell">
            <div class="topbar">
                <a class="back-link" href="{{ route('anak.bermain', $anak->id) }}">&larr; Kembali ke pilihan game</a>
                <div class="player-pill">Pemain: {{ $anak->nama }}</div>
            </div>

            <section class="hero">
                <div class="intro">
                    <div class="eyebrow">{{ $focusText }}</div>
                    <h1>{{ $game->nama_game }}</h1>
                    <p class="description">{{ $game->deskripsi }}</p>

                    <div class="actions">
                        <a class="start-btn" href="{{ route('game.play', ['slug' => $game->slug, 'anak_id' => $anak->id]) }}">
                            Mulai Bermain
                        </a>
                        <a class="secondary-btn" href="{{ route('dashboard', ['anak_id' => $anak->id]) }}">
                            Lihat Dashboard
                        </a>
                    </div>
                </div>

                <div class="side">
                    <div class="preview-panel">
                        <div class="preview-art">
                            <img src="{{ asset($previewImage) }}" alt="Preview {{ $game->nama_game }}">
                        </div>

                        <div class="meta-grid">
                            <div class="meta-item">
                                <span>Profil</span>
                                <strong>{{ $anak->nama }}</strong>
                            </div>
                            <div class="meta-item">
                                <span>Latihan</span>
                                <strong>{{ $focusText }}</strong>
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
                </div>
            </section>
        </div>
    </main>

    @include('layout.footer')
</body>

</html>
