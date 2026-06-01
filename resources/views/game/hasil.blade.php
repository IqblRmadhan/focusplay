<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hasil Game - FocusPlay</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Baloo+2:wght@600;700;800&family=Nunito:wght@400;700;800;900&display=swap" rel="stylesheet">

    <style>
        :root {
            --dark: #25313c;
            --muted: #6b7280;
            --brown: #7a4c22;
            --paper: rgba(255, 255, 255, 0.94);
            --blue: #2157d8;
            --green: #4b7f52;
            --peach: #ff9658;
            --yellow: #ffdd00;
            --line: rgba(37, 49, 60, 0.10);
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
            background: #f7d6a8;
            overflow-x: hidden;
        }

        a {
            color: inherit;
            text-decoration: none;
        }

        .page-bg {
            position: fixed;
            inset: 0;
            z-index: -1;
            background-color: #f7d6a8;
            background-image: url("{{ asset('images/support-room-bg.webp') }}");
            background-size: cover;
            background-position: center top;
        }

        .page-bg::after {
            content: "";
            position: absolute;
            inset: 0;
            background: linear-gradient(to bottom, rgba(255, 248, 232, 0.18), rgba(255, 236, 195, 0.72));
        }

        .page {
            width: min(1120px, calc(100% - 32px));
            margin: 0 auto;
            padding: 42px 0 72px;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 16px;
            margin-bottom: 28px;
        }

        .brand {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 10px 16px 10px 10px;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.86);
            border: 2px solid rgba(255, 255, 255, 0.74);
            box-shadow: 0 12px 28px rgba(121, 80, 42, 0.12);
            font-family: 'Baloo 2', cursive;
            font-size: 20px;
            font-weight: 800;
        }

        .brand img {
            width: 42px;
            height: 42px;
            object-fit: contain;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 48px;
            padding: 13px 20px;
            border: 0;
            border-radius: 999px;
            font: inherit;
            font-size: 15px;
            font-weight: 900;
            cursor: pointer;
            transition: transform 0.2s ease, box-shadow 0.2s ease, background 0.2s ease;
        }

        .btn:hover {
            transform: translateY(-2px);
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--yellow), var(--peach));
            color: var(--dark);
            box-shadow: 0 8px 0 rgba(255, 150, 88, 0.22), 0 14px 24px rgba(121, 80, 42, 0.14);
        }

        .btn-secondary {
            background: rgba(255, 255, 255, 0.88);
            color: var(--blue);
            border: 2px solid rgba(33, 87, 216, 0.18);
        }

        .hero {
            display: grid;
            grid-template-columns: minmax(0, 1fr) minmax(260px, 360px);
            gap: 24px;
            align-items: stretch;
            margin-bottom: 24px;
        }

        .hero-main,
        .summary-panel,
        .metric-card,
        .ai-panel {
            background: var(--paper);
            border: 2px solid rgba(255, 255, 255, 0.78);
            box-shadow: 8px 10px 0 rgba(255, 150, 88, 0.14), 0 16px 30px rgba(121, 80, 42, 0.11);
            backdrop-filter: blur(8px);
            -webkit-backdrop-filter: blur(8px);
        }

        .hero-main {
            padding: 34px;
            border-radius: 28px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            min-height: 300px;
        }

        .badge {
            display: inline-flex;
            width: max-content;
            padding: 8px 18px;
            border-radius: 999px;
            background: #fff4de;
            color: #c97b2a;
            font-size: 13px;
            font-weight: 900;
            margin-bottom: 16px;
        }

        h1 {
            max-width: 680px;
            font-family: 'Baloo 2', cursive;
            font-size: clamp(36px, 5vw, 58px);
            line-height: 1.02;
            color: var(--brown);
            margin-bottom: 14px;
        }

        .hero-main p,
        .summary-panel p,
        .ai-panel p {
            color: #6d523b;
            font-size: 16px;
            line-height: 1.75;
            font-weight: 800;
        }

        .hero-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            margin-top: 26px;
        }

        .summary-panel {
            border-radius: 28px;
            padding: 28px;
            display: grid;
            align-content: center;
            gap: 18px;
        }

        .player-card {
            display: flex;
            align-items: center;
            gap: 14px;
            padding-bottom: 18px;
            border-bottom: 1px solid var(--line);
        }

        .avatar {
            width: 62px;
            height: 62px;
            border-radius: 20px;
            display: grid;
            place-items: center;
            background: linear-gradient(135deg, #edf6ff, #fff4de);
            border: 2px solid rgba(33, 87, 216, 0.12);
            font-family: 'Baloo 2', cursive;
            font-size: 30px;
            font-weight: 800;
            color: var(--blue);
        }

        .player-card span {
            display: block;
            color: var(--muted);
            font-size: 13px;
            font-weight: 900;
            margin-bottom: 2px;
        }

        .player-card strong {
            display: block;
            font-family: 'Baloo 2', cursive;
            font-size: 26px;
            line-height: 1.05;
            color: var(--brown);
        }

        .summary-list {
            display: grid;
            gap: 12px;
        }

        .summary-row {
            display: flex;
            justify-content: space-between;
            gap: 16px;
            color: #6d523b;
            font-weight: 900;
        }

        .summary-row strong {
            color: var(--dark);
            text-align: right;
        }

        .metrics {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 16px;
            margin-bottom: 24px;
        }

        .metric-card {
            min-height: 150px;
            border-radius: 24px;
            padding: 22px;
            position: relative;
            overflow: hidden;
        }

        .metric-card::after {
            content: "";
            position: absolute;
            width: 116px;
            height: 116px;
            right: -42px;
            top: -42px;
            border-radius: 50%;
            background: rgba(255, 221, 0, 0.22);
        }

        .metric-label {
            position: relative;
            z-index: 1;
            color: #7b5b42;
            font-size: 13px;
            font-weight: 900;
            margin-bottom: 18px;
        }

        .metric-value {
            position: relative;
            z-index: 1;
            font-family: 'Baloo 2', cursive;
            font-size: 40px;
            line-height: 1;
            font-weight: 800;
            color: var(--brown);
        }

        .metric-note {
            position: relative;
            z-index: 1;
            margin-top: 8px;
            color: var(--muted);
            font-size: 13px;
            font-weight: 800;
        }

        .ai-panel {
            border-radius: 28px;
            padding: 28px;
            margin-bottom: 26px;
        }

        .ai-panel h2 {
            font-family: 'Baloo 2', cursive;
            color: var(--brown);
            font-size: 32px;
            line-height: 1.1;
            margin-bottom: 10px;
        }

        .result-footer {
            display: flex;
            justify-content: center;
            gap: 12px;
            flex-wrap: wrap;
        }

        @media (max-width: 900px) {
            .hero {
                grid-template-columns: 1fr;
            }

            .metrics {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 620px) {
            .page {
                width: min(100% - 24px, 1120px);
                padding-top: 24px;
            }

            .topbar {
                align-items: flex-start;
                flex-direction: column;
            }

            .hero-main,
            .summary-panel,
            .ai-panel {
                padding: 22px;
                border-radius: 24px;
            }

            .metrics {
                grid-template-columns: 1fr;
            }

            .metric-card {
                min-height: 128px;
            }

            .hero-actions,
            .result-footer {
                display: grid;
            }

            .btn {
                width: 100%;
            }
        }
    </style>
</head>

<body>
    @php
        $akurasi = (float) ($sesi->akurasi ?? 0);
        $responseTime = $sesi->response_time !== null ? number_format((float) $sesi->response_time, 2) : '-';
        $initial = mb_strtoupper(mb_substr($sesi->anak->nama, 0, 1));
        $tanggalSesi = $sesi->created_at
            ? $sesi->created_at->timezone('Asia/Makassar')->format('d M Y, H:i')
            : '-';
    @endphp

    <div class="page-bg"></div>

    <main class="page">
        <header class="topbar">
            <a href="{{ route('home') }}" class="brand">
                <img src="{{ asset('images/logo.webp') }}" alt="Logo FocusPlay">
                <span>FocusPlay</span>
            </a>

            <a href="{{ route('dashboard', ['anak_id' => $sesi->anak->id]) }}" class="btn btn-secondary">
                Kembali ke Dashboard
            </a>
        </header>

        <section class="hero">
            <div class="hero-main">
                <div>
                    <span class="badge">Hasil Permainan</span>
                    <h1>{{ $sesi->anak->nama }} selesai bermain.</h1>
                    <p>
                        Ringkasan sesi {{ $sesi->game->nama_game }} sudah tersimpan. Gunakan hasil ini
                        untuk melihat skor, akurasi, fase akhir, dan catatan pendampingan.
                    </p>
                </div>

                <div class="hero-actions">
                    <a href="{{ route('game.show', ['slug' => $sesi->game->slug, 'anak_id' => $sesi->anak->id]) }}" class="btn btn-primary">
                        Main Game Ini Lagi
                    </a>
                    <a href="{{ route('game.index', ['anak_id' => $sesi->anak->id]) }}" class="btn btn-secondary">
                        Pilih Game Lain
                    </a>
                </div>
            </div>

            <aside class="summary-panel">
                <div class="player-card">
                    <div class="avatar">{{ $initial }}</div>
                    <div>
                        <span>Profil anak</span>
                        <strong>{{ $sesi->anak->nama }}</strong>
                    </div>
                </div>

                <div class="summary-list">
                    <div class="summary-row">
                        <span>Game</span>
                        <strong>{{ $sesi->game->nama_game }}</strong>
                    </div>
                    <div class="summary-row">
                        <span>Tanggal</span>
                        <strong>{{ $tanggalSesi }}</strong>
                    </div>
                    <div class="summary-row">
                        <span>Status</span>
                        <strong>Tersimpan</strong>
                    </div>
                </div>
            </aside>
        </section>

        <section class="metrics">
            <article class="metric-card">
                <div class="metric-label">Skor</div>
                <div class="metric-value">{{ $sesi->skor }}</div>
                <div class="metric-note">Total poin sesi ini</div>
            </article>

            <article class="metric-card">
                <div class="metric-label">Akurasi</div>
                <div class="metric-value">{{ number_format($akurasi, 0) }}%</div>
                <div class="metric-note">Perbandingan jawaban benar</div>
            </article>

            <article class="metric-card">
                <div class="metric-label">Durasi</div>
                <div class="metric-value">{{ $sesi->durasi }}s</div>
                <div class="metric-note">Lama bermain</div>
            </article>

            <article class="metric-card">
                <div class="metric-label">Fase Akhir</div>
                <div class="metric-value">{{ $sesi->fase }}</div>
                <div class="metric-note">Level adaptif terakhir</div>
            </article>
        </section>

        <section class="ai-panel">
            <h2>Catatan AI</h2>
            <p>{{ $sesi->ai_message ?? 'Belum ada catatan AI untuk sesi ini.' }}</p>
        </section>

        <section class="metrics">
            <article class="metric-card">
                <div class="metric-label">Response Time</div>
                <div class="metric-value">{{ $responseTime }}</div>
                <div class="metric-note">Rata-rata detik per respons</div>
            </article>

            <article class="metric-card">
                <div class="metric-label">Rekomendasi Lanjut</div>
                <div class="metric-value">{{ $akurasi >= 80 ? 'Naik' : 'Ulang' }}</div>
                <div class="metric-note">{{ $akurasi >= 80 ? 'Coba tantangan berikutnya' : 'Latih lagi dengan tempo santai' }}</div>
            </article>

            <article class="metric-card">
                <div class="metric-label">Fokus</div>
                <div class="metric-value">{{ $akurasi >= 70 ? 'Baik' : 'Perlu' }}</div>
                <div class="metric-note">{{ $akurasi >= 70 ? 'Pertahankan ritme bermain' : 'Dampingi dan beri jeda singkat' }}</div>
            </article>

            <article class="metric-card">
                <div class="metric-label">Sesi</div>
                <div class="metric-value">#{{ $sesi->id }}</div>
                <div class="metric-note">Nomor riwayat permainan</div>
            </article>
        </section>

        <div class="result-footer">
            <a href="{{ route('game.index', ['anak_id' => $sesi->anak->id]) }}" class="btn btn-primary">
                Main Lagi
            </a>
            <a href="{{ route('dashboard', ['anak_id' => $sesi->anak->id]) }}" class="btn btn-secondary">
                Lihat Dashboard
            </a>
        </div>
    </main>

    @include('layout.footer')
</body>

</html>
