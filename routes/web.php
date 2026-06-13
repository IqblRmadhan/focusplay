<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PageController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AnakController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\GameController;
use App\Http\Controllers\GameSettingController;

Route::get('/', [PageController::class, 'home'])->name('home');

Route::get('/login', [AuthController::class, 'login'])->name('login');
Route::get('/register', [AuthController::class, 'register'])->name('register');

Route::post('/auth/firebase', [AuthController::class, 'firebaseLogin'])->name('firebase.login');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/pilih-peran', [AuthController::class, 'pilihPeran'])->name('pilih-peran');

    Route::get('/pilih-anak', [AnakController::class, 'index'])->name('anak.index');
    Route::get('/anak/tambah', [AnakController::class, 'create'])->name('anak.create');
    Route::post('/anak/simpan', [AnakController::class, 'store'])->name('anak.store');
    Route::delete('/anak/{id}', [AnakController::class, 'destroy'])->name('anak.destroy');

    Route::get('/anak/{id}/bermain', [AnakController::class, 'bermain'])->name('anak.bermain');

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard/export/pdf', [DashboardController::class, 'exportPdf'])->name('dashboard.export.pdf');
    Route::get('/dashboard/export/excel', [DashboardController::class, 'exportExcel'])->name('dashboard.export.excel');

    Route::get('/game', [GameController::class, 'index'])->name('game.index');
    Route::get('/game/{slug}/main', [GameController::class, 'play'])->name('game.play');
    Route::get('/game/hasil/{id}', [GameController::class, 'hasil'])->name('game.hasil');
    Route::get('/game/{slug}', [GameController::class, 'show'])->name('game.show');
    Route::post('/game/simpan-hasil', [GameController::class, 'simpanHasil'])->name('game.simpan');

    Route::post('/pengaturan-game/simpan', [GameSettingController::class, 'update'])->name('game-setting.update');
});
