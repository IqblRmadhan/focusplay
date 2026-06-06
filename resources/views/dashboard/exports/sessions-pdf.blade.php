<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Riwayat Sesi {{ $anak->nama }}</title>
    <link rel="stylesheet" href="{{ 'file:///' . str_replace('\\', '/', public_path('css/dashboard-sessions-pdf.css')) }}">
</head>

<body>
    <h1>Riwayat Sesi {{ $anak->nama }}</h1>
    <div class="summary">
        Total sesi: {{ $sessions->count() }} |
        Rata-rata akurasi: {{ number_format($averageAccuracy, 1) }}% |
        Dicetak: {{ now()->timezone('Asia/Makassar')->format('d M Y H:i') }} WITA
    </div>

    @if ($sessions->count() > 0)
        <table>
            <thead>
                <tr>
                    <th>Tanggal</th>
                    <th>Permainan</th>
                    <th>Akurasi</th>
                    <th>Skor</th>
                    <th>Durasi</th>
                    <th>Fase</th>
                    <th>Respons</th>
                    <th>Catatan AI</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($sessions as $session)
                    <tr>
                        <td>{{ $session->created_at->timezone('Asia/Makassar')->format('d M Y H:i') }} WITA</td>
                        <td>{{ $session->game->nama_game ?? '-' }}</td>
                        <td>{{ number_format((float) $session->akurasi, 1) }}%</td>
                        <td>{{ $session->skor }}</td>
                        <td>{{ $session->durasi }} detik</td>
                        <td>{{ $session->fase }}</td>
                        <td>{{ $session->response_time ? number_format((float) $session->response_time, 1) . ' detik' : '-' }}</td>
                        <td>{{ $session->ai_message ?: 'Belum ada catatan AI untuk sesi ini.' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <div class="empty">Belum ada sesi untuk diekspor.</div>
    @endif
</body>

</html>
