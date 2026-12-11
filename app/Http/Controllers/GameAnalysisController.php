<?php

namespace App\Http\Controllers;

use App\Services\PremiumGameAnalysisService;
use Illuminate\Http\Request;

class GameAnalysisController extends Controller
{
    public function store(Request $request, int $id, PremiumGameAnalysisService $analysis)
    {
        $input = $request->validate(['attempt_version' => ['required', 'integer', 'min:0']]);

        $analysis->analyze($request->user(), $id, (int) $input['attempt_version']);

        return to_route('game.hasil', $id, 303)->withFragment('analisis-ai');
    }
}
