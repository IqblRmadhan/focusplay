<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Halaman Anak - FocusPlay</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800;900&family=Baloo+2:wght@400;600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/anak-bermain.css') }}">
</head>

<body>
    @php
        $gameImages = [
            'antar-si-domba' => 'images/games/antar-si-domba/icon_antar_si_domba.png',
            'pasang-kartu' => 'images/games/game-pasang-kartu.png',
            'urutkan-angka' => 'images/games/game-urut-angka.png',
        ];

        $avatar = $anak->karakter ?: 'karakter_biru.png';
    @endphp

    <div class="page-bg"></div>

    <nav class="navbar">
        <div class="nav-left"></div>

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
            <a href="{{ route('pilih-peran') }}" class="page-back">&larr; Kembali</a>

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

                <article class="game-card">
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

    @include('layout.footer')
</body>

</html>
