<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Anak;
use App\Models\GameSetting;

class GameSettingController extends Controller
{
   public function update(Request $request)
{
    $request->validate([
        'anak_id' => 'required|exists:anaks,id',
        'batas_waktu' => 'required|integer|min:30|max:300',
        'mode_adaptif' => 'sometimes|boolean',
        'naik_threshold' => 'sometimes|integer|min:1|max:100',
        'turun_threshold' => 'sometimes|integer|min:1|max:100',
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
            'mode_adaptif' => $request->has('mode_adaptif') ? (bool) $request->mode_adaptif : false,
            'naik_threshold' => $request->naik_threshold ?? 5,
            'turun_threshold' => $request->turun_threshold ?? 3,
        ]
    );

    return redirect()
        ->route('dashboard', ['anak_id' => $anak->id])
        ->with('success', 'Pengaturan waktu permainan berhasil disimpan.');
}
}