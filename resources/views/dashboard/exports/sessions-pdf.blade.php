<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Riwayat Sesi {{ $anak->nama }}</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            color: #25313c;
            font-size: 12px;
            line-height: 1.45;
        }

        h1 {
            margin: 0 0 6px;
            color: #7a4c22;
            font-size: 22px;
        }

        .summary {
            margin-bottom: 18px;
            color: #7b5b42;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th,
        td {
            border: 1px solid #ead8c5;
            padding: 7px;
            vertical-align: top;
        }

        th {
            background: #fff0d8;
            color: #7a4c22;
            text-align: left;
        }

        .empty {
            padding: 14px;
            border: 1px solid #ead8c5;
            background: #fff8ec;
        }
    </style>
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
