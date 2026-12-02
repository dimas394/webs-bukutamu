<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\TamuController;
use App\Models\Tamu;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome', [
        'totalTamu' => Tamu::query()->count(),
        'tamuHariIni' => Tamu::query()->whereDate('tanggal_kunjungan', today())->count(),
    ]);
})->name('home');

Route::middleware('guest')->group(function (): void {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])
        ->middleware('throttle:5,1')
        ->name('login.store');
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

Route::prefix('admin')->name('admin.')->middleware('auth')->group(function (): void {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('tamu/export', [TamuController::class, 'export'])->name('tamu.export');
    Route::post('tamu/{tamu}/checkout', [TamuController::class, 'checkout'])->name('tamu.checkout');
    Route::resource('tamu', TamuController::class);
});
