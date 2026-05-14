<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Anak;
use App\Models\Game;
use App\Models\GameSession;
use App\Models\GameSetting;
use App\Services\AiAnalysisService;

class GameController extends Controller
{
    public function index(Request $request)
    {
        $anak = Anak::where('user_id', Auth::id())
            ->where('id', $request->anak_id)
            ->firstOrFail();

        $games = Game::all();

        return view('game.index', compact('anak', 'games'));
    }

    public function show(Request $request, $slug)
    {
        $anak = Anak::where('user_id', Auth::id())
            ->where('id', $request->anak_id)
            ->firstOrFail();

        $game = Game::where('slug', $slug)->firstOrFail();

        return view('game.show', compact('anak', 'game'));
    }

    public function simpanHasil(Request $request)
    {
        $request->validate([
    'anak_id' => 'required|exists:anaks,id',
    'game_id' => 'required|exists:games,id',
    'durasi' => 'required|integer',
    'skor' => 'required|integer',
    'akurasi' => 'required|numeric',
    'fase' => 'required|integer',
    'response_time' => 'nullable|numeric',
]);

        $anak = Anak::where('user_id', Auth::id())
            ->where('id', $request->anak_id)
            ->firstOrFail();

        $sesi = GameSession::create([
            'anak_id' => $anak->id,
            'game_id' => $request->game_id,
            'durasi' => $request->durasi,
            'skor' => $request->skor,
            'akurasi' => $request->akurasi,
            'fase' => $request->fase,
            'response_time' => $request->response_time,
        ]);

        $sesi->load('game');

        $aiService = new AiAnalysisService();

        $aiMessage = $aiService->generateGameFeedback(
            $anak,
            $sesi->game,
            $sesi
        );

        $sesi->update([
            'ai_message' => $aiMessage,
        ]);
        return redirect()->route('game.hasil', $sesi->id);
    }

    public function hasil($id)
    {
        $sesi = GameSession::with(['anak', 'game'])
            ->whereHas('anak', function ($query) {
                $query->where('user_id', Auth::id());
            })
            ->findOrFail($id);

        return view('game.hasil', compact('sesi'));
    }

    public function play(Request $request, $slug)
    {
        $anak = Anak::where('user_id', Auth::id())
            ->where('id', $request->anak_id)
            ->firstOrFail();

        $game = Game::where('slug', $slug)->firstOrFail();

        $setting = GameSetting::firstOrCreate(
            [
                'anak_id' => $anak->id,
                'fase' => 1,
            ],
            [
                'batas_waktu' => 60,
                'kecepatan_objek' => 1.0,
            ]
        );

        return view('game.play', compact('anak', 'game', 'setting'));
    }
    }