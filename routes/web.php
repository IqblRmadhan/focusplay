<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PageController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AnakController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\GameController;
use App\Http\Controllers\GameSettingController;
use App\Http\Controllers\ParentPinController;

Route::get('/', [PageController::class, 'home'])->name('home');

Route::get('/login', [AuthController::class, 'login'])->name('login');
Route::get('/register', [AuthController::class, 'register'])->name('register');

Route::post('/auth/firebase', [AuthController::class, 'firebaseLogin'])->name('firebase.login');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/pilih-anak', [AnakController::class, 'index'])->name('anak.index');
    Route::get('/anak/tambah', [AnakController::class, 'create'])->name('anak.create');
    Route::post('/anak/simpan', [AnakController::class, 'store'])->name('anak.store');
    Route::delete('/anak/{id}', [AnakController::class, 'destroy'])->name('anak.destroy');

    Route::get('/anak/{id}/bermain', [AnakController::class, 'bermain'])->name('anak.bermain');

    Route::get('/dashboard-pin', [ParentPinController::class, 'show'])->name('parent-pin.show');
    Route::post('/dashboard-pin/verifikasi', [ParentPinController::class, 'verify'])->name('parent-pin.verify');
    Route::get('/dashboard-pin/ganti', [ParentPinController::class, 'edit'])->name('parent-pin.edit');
    Route::post('/dashboard-pin/ganti', [ParentPinController::class, 'update'])->name('parent-pin.update');
    Route::post('/dashboard-pin/kunci', [ParentPinController::class, 'lock'])->name('parent-pin.lock');

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/game', [GameController::class, 'index'])->name('game.index');
    Route::get('/game/{slug}/main', [GameController::class, 'play'])->name('game.play');
    Route::get('/game/hasil/{id}', [GameController::class, 'hasil'])->name('game.hasil');
    Route::get('/game/{slug}', [GameController::class, 'show'])->name('game.show');
    Route::post('/game/simpan-hasil', [GameController::class, 'simpanHasil'])->name('game.simpan');

    Route::post('/pengaturan-game/simpan', [GameSettingController::class, 'update'])->name('game-setting.update');
});