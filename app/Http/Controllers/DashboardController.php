<?php

namespace App\Http\Controllers;

use App\Exports\GameSessionsExport;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Anak;
use App\Models\GameSession;
use App\Models\GameSetting;
use App\Services\AiCreditService;
use ArielMejiaDev\LarapexCharts\LarapexChart;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\CarbonPeriod;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Facades\Excel;

class DashboardController extends Controller
{
    public function index(Request $request, AiCreditService $credits)
    {
        $user = $request->user();
        $anaks = $user->anaks;
        $aiCreditBalance = $credits->balance($user);

        $anakDipilih = null;
        $riwayat = collect();
        $waktuHariIni = 0;
        $rataAkurasi = 0;
        $setting = null;
        $chart = null;

        if ($request->anak_id) {
            $anakDipilih = Anak::where('user_id', Auth::id())
                ->where('id', $request->anak_id)
                ->firstOrFail();
        } elseif ($anaks->count() > 0) {
            $anakDipilih = $anaks->first();
        }

        if ($anakDipilih) {
            $riwayat = GameSession::with(['game', 'latestAiAttempt'])
                ->where('anak_id', $anakDipilih->id)
                ->latest()
                ->get();

            $waktuHariIni = GameSession::where('anak_id', $anakDipilih->id)
                ->whereDate('created_at', Carbon::today())
                ->sum('durasi');

            $rataAkurasi = GameSession::where('anak_id', $anakDipilih->id)
                ->avg('akurasi') ?? 0;

            $setting = GameSetting::firstOrCreate(
                [
                    'anak_id' => $anakDipilih->id,
                ],
                [
                    'batas_waktu' => 60,
                    'mode_adaptif' => true,
                    'naik_threshold' => 5,
                    'turun_threshold' => 3,
                    'fase_terkini' => 1,
                ]
            );

            $mulaiGrafik = Carbon::today()->subDays(13);
            $akhirGrafik = Carbon::today();

            $akurasiHarian = GameSession::where('anak_id', $anakDipilih->id)
                ->whereBetween('created_at', [
                    $mulaiGrafik->copy()->startOfDay(),
                    $akhirGrafik->copy()->endOfDay(),
                ])
                ->selectRaw('DATE(created_at) as tanggal, ROUND(AVG(akurasi), 1) as rata_akurasi')
                ->groupBy('tanggal')
                ->pluck('rata_akurasi', 'tanggal');

            if ($akurasiHarian->isNotEmpty()) {
                $labels = [];
                $data = [];

                foreach (CarbonPeriod::create($mulaiGrafik, $akhirGrafik) as $tanggal) {
                    $key = $tanggal->format('Y-m-d');
                    $labels[] = $tanggal->translatedFormat('d M');
                    $data[] = (float) ($akurasiHarian[$key] ?? 0);
                }

                $chart = (new LarapexChart)
                    ->areaChart()
                    ->setTitle('Akurasi Per Hari')
                    ->setSubtitle('Rata-rata akurasi permainan per hari dalam 14 hari terakhir')
                    ->addData($data, 'Akurasi (%)')
                    ->setXAxis($labels)
                    ->setColors(['#ff8a3d'])
                    ->setGrid('#f4d6b2', 0.35, 4)
                    ->setMarkers(['#ff8a3d'], 5, 8)
                    ->setStroke(3, ['#ff8a3d'], 'smooth')
                    ->setDataLabels(false)
                    ->setToolbar(false)
                    ->setHeight(340);
            }
        }

        return view('dashboard.index', compact(
            'anaks',
            'anakDipilih',
            'riwayat',
            'waktuHariIni',
            'rataAkurasi',
            'setting',
            'chart',
            'aiCreditBalance'
        ));
    }

    public function exportPdf(Request $request)
    {
        [$anak, $sessions, $averageAccuracy] = $this->exportData($request);
        $filename = $this->exportFilename($anak, 'pdf');

        return Pdf::loadView('dashboard.exports.sessions-pdf', [
            'anak' => $anak,
            'sessions' => $sessions,
            'averageAccuracy' => $averageAccuracy,
        ])->setPaper('a4', 'landscape')->download($filename);
    }

    public function exportExcel(Request $request)
    {
        [$anak, $sessions] = $this->exportData($request);

        return Excel::download(
            new GameSessionsExport($sessions),
            $this->exportFilename($anak, 'xlsx')
        );
    }

    private function exportData(Request $request): array
    {
        $anak = Anak::where('user_id', Auth::id())
            ->where('id', $request->query('anak_id'))
            ->firstOrFail();

        $sessions = GameSession::with('game')
            ->where('anak_id', $anak->id)
            ->latest()
            ->get();

        $averageAccuracy = (float) ($sessions->avg('akurasi') ?? 0);

        return [$anak, $sessions, $averageAccuracy];
    }

    private function exportFilename(Anak $anak, string $extension): string
    {
        return 'riwayat-sesi-' . Str::slug($anak->nama) . '-' . now()->format('Ymd-His') . '.' . $extension;
    }
}
