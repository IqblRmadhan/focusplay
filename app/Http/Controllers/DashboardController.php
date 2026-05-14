<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Anak;
use App\Models\GameSession;
use Carbon\Carbon;
use App\Models\GameSetting;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $anaks = Auth::user()->anaks;

        $faseDipilih = $request->fase ?? 1;
        $riwayat = collect();
        $waktuHariIni = 0;
        $rataAkurasi = 0;
        $setting = null;

        
        if ($request->anak_id) {
            $anakDipilih = Anak::where('user_id', Auth::id())
                ->where('id', $request->anak_id)
                ->firstOrFail();
        } elseif ($anaks->count() > 0) {
            $anakDipilih = $anaks->first();
        }
        
        if ($anakDipilih) {
            $riwayat = GameSession::with('game')
                ->where('anak_id', $anakDipilih->id)
                ->latest()
                ->get();

            $mulaiHariIni = now('Asia/Makassar')->startOfDay()->timezone('UTC');
            $akhirHariIni = now('Asia/Makassar')->endOfDay()->timezone('UTC');

            $waktuHariIni = GameSession::where('anak_id', $anakDipilih->id)
                ->whereBetween('created_at', [$mulaiHariIni, $akhirHariIni])
                ->sum('durasi');

            $rataAkurasi = GameSession::where('anak_id', $anakDipilih->id)
                ->avg('akurasi') ?? 0;

            $setting = GameSetting::firstOrCreate(
                [
                    'anak_id' => $anakDipilih->id,
                    'fase' => 1,
                ],
                [
                    'batas_waktu' => 60,
                    'kecepatan_objek' => 1.0,
                ]
                );
        }

        return view('dashboard.index', compact(
            'anaks',
            'anakDipilih',
            'riwayat',
            'waktuHariIni',
            'rataAkurasi',
            'setting',
            'faseDipilih'
        ));
    }
}