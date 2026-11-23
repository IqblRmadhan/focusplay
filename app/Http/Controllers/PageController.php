<?php

namespace App\Http\Controllers;

use App\Services\AiCreditService;
use App\Services\PremiumQrisImage;
use Illuminate\Http\Request;

class PageController extends Controller
{
    public function home()
    {
        return view('home');
    }

    public function premium(Request $request, AiCreditService $credits, PremiumQrisImage $qris)
    {
        $user = $request->user();

        return view('premium.index', [
            'aiCreditBalance' => $user === null ? null : $credits->balance($user),
            'packages' => config('premium.packages'),
            'qrisAvailable' => $qris->path() !== null,
        ]);
    }
}
