<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Orang Tua</title>
</head>
<body>

    <a href="{{ route('anak.index') }}">Kembali</a>

    <h2>Dashboard Orang Tua</h2>

    <a href="{{ route('parent-pin.edit') }}">Ganti PIN</a>

<form action="{{ route('parent-pin.lock') }}" method="POST" style="display:inline;">
    @csrf
    <button type="submit">Kunci Dashboard</button>
</form>

    <hr>

    <form action="{{ route('dashboard') }}" method="GET">
        <label>Anak:</label>

        <select name="anak_id" onchange="this.form.submit()">
            @foreach ($anaks as $anak)
                <option value="{{ $anak->id }}"
                    {{ $anakDipilih && $anakDipilih->id == $anak->id ? 'selected' : '' }}>
                    {{ $anak->nama }}
                </option>
            @endforeach
        </select>
    </form>

    <hr>

    @if ($anakDipilih)

    <hr>

<h3>Kelola Profil Anak</h3>

<p>Profil aktif: <b>{{ $anakDipilih->nama }}</b></p>

<form action="{{ route('anak.destroy', $anakDipilih->id) }}" method="POST"
      onsubmit="return confirm('Yakin ingin menghapus profil anak ini? Semua riwayat permainan anak ini juga akan terhapus.')">
    @csrf
    @method('DELETE')

    <button type="submit" style="background:red;color:white;">
        Hapus Profil Anak
    </button>
</form>

        <h3>Waktu Bermain Hari Ini</h3>

<p>
    {{ floor($waktuHariIni / 60) }} menit
    {{ $waktuHariIni % 60 }} detik
</p>

        <h3>Rata-rata Akurasi</h3>
        <p>{{ number_format($rataAkurasi, 0) }}%</p>

        <hr>

        <h3>Pengaturan Permainan</h3>

        @if (session('success'))
            <p>{{ session('success') }}</p>
        @endif

        <form action="{{ route('game-setting.update') }}" method="POST">
            @csrf

            <input type="hidden" name="anak_id" value="{{ $anakDipilih->id }}">

            <label>Total waktu permainan</label>
            <br>
            <input type="number" name="batas_waktu" value="{{ $setting->batas_waktu ?? 60 }}" min="30" max="300">
            <small>detik</small>
            <br><br>

            <button type="submit">Simpan Pengaturan</button>
        </form>
        <br>

        <hr>

        <h3>Riwayat Sesi</h3>

        @if ($riwayat->count() > 0)
            <table border="1" cellpadding="8">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Game</th>
                        <th>Durasi</th>
                        <th>Skor</th>
                        <th>Akurasi</th>
                        <th>Fase</th>
                        <th>Response Time</th>
                        <th>Catatan AI</th>
                        <th>Tanggal</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($riwayat as $index => $sesi)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $sesi->game->nama_game ?? '-' }}</td>
                            <td>{{ $sesi->durasi }} detik</td>
                            <td>{{ $sesi->skor }}</td>
                            <td>{{ $sesi->akurasi }}%</td>
                            <td>{{ $sesi->fase }}</td>
                            <td>{{ $sesi->response_time ?? '-' }}</td>
                            <td>{{ $sesi->ai_message ?? '-' }}</td>
                            <td>{{ $sesi->created_at->timezone('Asia/Makassar')->format('d-m-Y H:i') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <p>Belum ada sesi. Ajak anak bermain dulu ya!</p>
        @endif

    @else
        <p>Belum ada profil anak. Tambahkan profil anak terlebih dahulu.</p>
    @endif

</body>
</html>