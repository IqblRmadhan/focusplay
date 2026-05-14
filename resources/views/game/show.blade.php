<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>{{ $game->nama_game }} - FocusPlay</title>
</head>
<body>

    <a href="{{ route('anak.bermain', $anak->id) }}">Kembali</a>

    <h2>{{ $game->nama_game }}</h2>

    <p>Anak yang bermain: <b>{{ $anak->nama }}</b></p>

    <p>{{ $game->deskripsi }}</p>

    <hr>

    <h3>Instruksi</h3>

    @if ($game->slug == 'tap-si-merah')
        <p>Klik lingkaran merah secepat mungkin. Jangan klik warna lain.</p>
    @elseif ($game->slug == 'antar-ke-rumah')
        <p>Seret objek ke rumah atau tempat yang sesuai.</p>
    @elseif ($game->slug == 'pasang-kartu')
        <p>Buka kartu dan cari pasangan gambar yang sama.</p>
    @elseif ($game->slug == 'urutkan-angka')
        <p>Susun angka dari yang paling kecil sampai yang paling besar.</p>
    @elseif ($game->slug == 'tangkap-warna')
        <p>Pilih warna sesuai instruksi yang muncul di layar.</p>
    @else
        <p>Ikuti instruksi permainan dengan baik.</p>
    @endif

    <br>

<a href="{{ route('game.play', [
        'slug' => $game->slug,
        'anak_id' => $anak->id
    ]) }}">
        Mulai
    </a>

</body>
</html>