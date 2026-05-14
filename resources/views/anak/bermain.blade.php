<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Halaman Anak - FocusPlay</title>
</head>
<body>

    <a href="{{ route('anak.index') }}">Kembali</a>

    <h2>Halo, {{ $anak->nama }}</h2>
    <p>Pilih permainan yang ingin dimainkan.</p>

    <hr>

    @forelse ($games as $game)
        <div>
            <h3>{{ $game->nama_game }}</h3>
            <p>{{ $game->deskripsi }}</p>

            <a href="{{ route('game.show', ['slug' => $game->slug, 'anak_id' => $anak->id]) }}">
                Mainkan
            </a>
        </div>

        <hr>
    @empty
        <p>Belum ada data permainan.</p>
    @endforelse

</body>
</html>