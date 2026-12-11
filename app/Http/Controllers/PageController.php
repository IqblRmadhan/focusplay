<?php

namespace App\Http\Controllers;

use App\Services\PremiumQrisImage;

class PageController extends Controller
{
    public function home()
    {
        return view('home');
    }

    public function premium(PremiumQrisImage $qris)
    {
        return view('premium.index', [
            'packages' => config('premium.packages'),
            'qrisAvailable' => $qris->path() !== null,
        ]);
    }
}
