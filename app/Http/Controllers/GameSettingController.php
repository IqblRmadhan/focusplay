<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Anak;
use App\Models\GameSetting;

class GameSettingController extends Controller
{
    private const ADAPTIVE_UP_THRESHOLD = 5;
    private const ADAPTIVE_DOWN_THRESHOLD = 3;

    public function update(Request $request)
    {
        $request->validate([
            'anak_id' => 'required|exists:anaks,id',
            'batas_waktu' => 'required|integer|min:30|max:300',
            'mode_adaptif' => 'sometimes|boolean',
        ]);

        $anak = Anak::where('user_id', Auth::id())
            ->where('id', $request->anak_id)
            ->firstOrFail();

        GameSetting::updateOrCreate(
            [
                'anak_id' => $anak->id,
            ],
            [
                'batas_waktu' => $request->batas_waktu,
                'mode_adaptif' => $request->boolean('mode_adaptif'),
                'naik_threshold' => self::ADAPTIVE_UP_THRESHOLD,
                'turun_threshold' => self::ADAPTIVE_DOWN_THRESHOLD,
            ]
        );

        return redirect()
            ->route('dashboard', ['anak_id' => $anak->id])
            ->with('success', 'Pengaturan waktu permainan berhasil disimpan.');
    }
}
