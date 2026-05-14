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
            'kecepatan_objek' => 'required|numeric|min:0.5|max:5',
        ]);

        $anak = Anak::where('user_id', Auth::id())
            ->where('id', $request->anak_id)
            ->firstOrFail();

        GameSetting::updateOrCreate(
            [
                'anak_id' => $anak->id,
                'fase' => 1,
            ],
            [
                'batas_waktu' => $request->batas_waktu,
                'kecepatan_objek' => $request->kecepatan_objek,
            ]
        );

        return redirect()
            ->route('dashboard', ['anak_id' => $anak->id])
            ->with('success', 'Pengaturan permainan berhasil disimpan.');
    }
}