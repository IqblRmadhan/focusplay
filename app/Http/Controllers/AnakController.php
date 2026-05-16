<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Anak;
use App\Models\Game;

class AnakController extends Controller
{
    public function index()
        {
            session()->forget('parent_pin_verified');
            $anaks = Auth::user()->anaks;
            return view('anak.index', compact('anaks'));
        }

    public function create()
        {
            return view('anak.create');
        }

    public function store(Request $request)
        {
            $request->validate([
                'nama' => 'required|string|max:255',
                'usia' => 'nullable|integer',
            ]);

            Anak::create([
                'user_id' => Auth::id(),
                'nama' => $request->nama,
                'usia' => $request->usia,
            ]);

            return redirect()->route('anak.index');
        }

    public function bermain($id)
        {
            $anak = Anak::where('user_id', Auth::id())
                ->where('id', $id)
                ->firstOrFail();

            $games = Game::all();

            return view('anak.bermain', compact('anak', 'games'));
        }

    public function destroy($id)
        {
            $anak = Anak::where('user_id', Auth::id())
                ->where('id', $id)
                ->firstOrFail();

            $anak->delete();

            return redirect()->route('anak.index')
                ->with('success', 'Profil anak berhasil dihapus.');
        }
}