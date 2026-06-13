<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Daftar Game - FocusPlay</title>
</head>

<body>

    <h2>Daftar Game</h2>

    <p>Anak yang bermain: <b>{{ $anak->nama }}</b></p>

    <a href="{{ route('dashboard', ['anak_id' => $anak->id]) }}">Kembali ke Dashboard</a>

    <hr>

    @foreach ($games as $game)
    <div>
        <h3>{{ $game->nama_game }}</h3>
        <p>{{ $game->deskripsi }}</p>

        <a href="{{ route('game.show', ['slug' => $game->slug, 'anak_id' => $anak->id]) }}">
            Lihat Game
        </a>
    </div>

    <hr>
    @endforeach

    @include('layout.footer')
</body>

</html>
