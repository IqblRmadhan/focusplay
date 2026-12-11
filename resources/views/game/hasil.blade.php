<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hasil Game - FocusPlay</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Baloo+2:wght@600;700;800&family=Nunito:wght@400;700;800;900&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/game-hasil.css') }}">
</head>

<body>
    @php
        $akurasi = (float) ($sesi->akurasi ?? 0);
        $responseTime = $sesi->response_time !== null ? number_format((float) $sesi->response_time, 2) : '-';
        $initial = mb_strtoupper(mb_substr($sesi->anak->nama, 0, 1));
        $aiStatus = $sesi->aiStatus();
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
                    <a href="{{ route('anak.bermain', $sesi->anak->id) }}" class="btn btn-secondary">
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

        @if ($sesi->adaptive_note)
            <p class="result-adaptive-note">{{ $sesi->adaptive_note }}</p>
        @endif

        <section class="ai-panel" id="analisis-ai" aria-labelledby="ai-title">
            <h2 id="ai-title">Analisis Hasil dengan AI</h2>
            <p>Saldo kredit AI Anda <strong>{{ number_format($aiCreditBalance, 0, ',', '.') }} kredit</strong>.</p>

            @if ($sesi->hasAiReport())
                <p class="ai-report">{{ $sesi->ai_message }}</p>
            @elseif ($aiStatus === 'processing')
                <p role="status">Analisis sedang diproses. Periksa kembali sebentar lagi.</p>
                <div class="ai-actions">
                    <a href="{{ route('game.hasil', $sesi->id) }}#analisis-ai" class="btn btn-secondary">Periksa status</a>
                </div>
            @else
                @if ($aiStatus === 'failed')
                    <p role="status">Analisis belum berhasil. Kredit sudah dikembalikan. Silakan coba lagi.</p>
                @elseif ($aiStatus === 'expired')
                    <p role="status">Analisis terhenti. Reservasi kredit sebelumnya akan dipulihkan saat Anda mencoba lagi.</p>
                @endif

                @if ($aiCreditBalance > 0 || $aiStatus === 'expired')
                    <p>Gunakan 1 kredit untuk mendapatkan analisis dan saran pendampingan.</p>
                    <form method="POST" action="{{ route('game.analysis.store', $sesi->id) }}" class="ai-actions" data-ai-form>
                        @csrf
                        <input type="hidden" name="attempt_version" value="{{ $sesi->latestAiAttempt?->id ?? 0 }}">
                        <button type="submit" class="btn btn-primary">{{ in_array($aiStatus, ['failed', 'expired'], true) ? 'Coba Analisis Lagi' : 'Analisis Hasil dengan AI' }}</button>
                        <span role="status" data-ai-progress></span>
                    </form>
                @else
                    <p>Saldo kredit AI Anda habis. Beli paket kredit untuk melanjutkan analisis.</p>
                    <div class="ai-actions">
                        <a href="{{ route('premium.index') }}#paket" class="btn btn-primary">Beli Kredit AI</a>
                    </div>
                @endif
            @endif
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
    <script src="{{ asset('js/game-analysis.js') }}" defer></script>
</body>

</html>
