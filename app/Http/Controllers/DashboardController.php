<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Anak;
use App\Models\GameSession;
use App\Models\GameSetting;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index(Request $request)
    {

    if (!session('parent_pin_verified')) {
    return redirect()->route('parent-pin.show');
}
        $anaks = Auth::user()->anaks;

        $anakDipilih = null;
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

            $waktuHariIni = GameSession::where('anak_id', $anakDipilih->id)
                ->whereDate('created_at', Carbon::today())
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
                ]
            );
        }

        

        return view('dashboard.index', compact(
            'anaks',
            'anakDipilih',
            'riwayat',
            'waktuHariIni',
            'rataAkurasi',
            'setting'
        ));
    }
}