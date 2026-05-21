<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Hasil Game - FocusPlay</title>
</head>

<body>

    <hr>

    <h3>Catatan AI</h3>

    <p>{{ $sesi->ai_message ?? 'Belum ada catatan AI.' }}</p>

    <h2>Hasil Permainan</h2>

    <p>Nama Anak: <b>{{ $sesi->anak->nama }}</b></p>
    <p>Game: {{ $sesi->game->nama_game }}</p>
    <p>Durasi: {{ $sesi->durasi }} detik</p>
    <p>Skor: {{ $sesi->skor }}</p>
    <p>Akurasi: {{ $sesi->akurasi }}%</p>
    <p>Fase Akhir: {{ $sesi->fase }}</p>
    <p>Response Time: {{ $sesi->response_time }}</p>

    <hr>

    <a href="{{ route('game.index', ['anak_id' => $sesi->anak->id]) }}">
        Main Lagi
    </a>

    <br><br>

    <a href="{{ route('dashboard', ['anak_id' => $sesi->anak->id]) }}">
        Kembali ke Dashboard
    </a>

</body>

</html>