<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PageController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AnakController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\GameController;
use App\Http\Controllers\GameAnalysisController;
use App\Http\Controllers\GameSettingController;
use App\Http\Controllers\PremiumOrderController;
use App\Http\Controllers\AdminPaymentController;
use App\Http\Middleware\EnsureAdmin;

Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/premium', [PageController::class, 'premium'])->name('premium.index');

Route::get('/login', [AuthController::class, 'login'])->name('login');
Route::get('/register', [AuthController::class, 'register'])->name('register');

Route::post('/auth/firebase', [AuthController::class, 'firebaseLogin'])->name('firebase.login');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::prefix('admin')->name('admin.')->middleware(['auth', EnsureAdmin::class])->group(function () {
    Route::get('/', [AdminPaymentController::class, 'dashboard'])->name('dashboard');
    Route::get('/pembayaran', [AdminPaymentController::class, 'index'])->name('payments.index');
    Route::get('/pembayaran/{order:order_number}', [AdminPaymentController::class, 'show'])->name('payments.show');
    Route::get('/pembayaran/{order:order_number}/bukti', [AdminPaymentController::class, 'proof'])->name('payments.proof');
    Route::post('/pembayaran/{order:order_number}/setujui', [AdminPaymentController::class, 'approve'])->name('payments.approve');
    Route::post('/pembayaran/{order:order_number}/tolak', [AdminPaymentController::class, 'reject'])->name('payments.reject');
});

Route::middleware('auth')->group(function () {
    Route::prefix('premium')->name('premium.orders.')->group(function () {
        Route::get('/riwayat', [PremiumOrderController::class, 'index'])->name('index');
        Route::post('/pesanan', [PremiumOrderController::class, 'store'])->middleware('throttle:10,1,premium-create')->name('store');
        Route::get('/pesanan/{number}', [PremiumOrderController::class, 'show'])->name('show');
        Route::get('/pesanan/{number}/qris', [PremiumOrderController::class, 'qris'])->name('qris');
        Route::post('/pesanan/{number}/bukti', [PremiumOrderController::class, 'uploadProof'])->middleware('throttle:6,1,premium-proof')->name('proof');
    });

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
    Route::post('/game/hasil/{id}/analisis', [GameAnalysisController::class, 'store'])
        ->whereNumber('id')
        ->middleware('throttle:12,1,game-analysis')
        ->name('game.analysis.store');
    Route::get('/game/{slug}', [GameController::class, 'show'])->name('game.show');
    Route::post('/game/simpan-hasil', [GameController::class, 'simpanHasil'])->name('game.simpan');

    Route::post('/pengaturan-game/simpan', [GameSettingController::class, 'update'])->name('game-setting.update');
});
