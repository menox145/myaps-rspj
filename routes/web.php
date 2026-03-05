<?php

use App\Http\Controllers\AbsenController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RekapanAbsenController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('auth.login');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/absen', [AbsenController::class, 'index'])->name('absen.index');
    Route::post('/absen-masuk', [AbsenController::class, 'absenMasuk'])->name('absen.masuk');
    Route::post('/absen-pulang', [AbsenController::class, 'absenPulang'])->name('absen.pulang');

    // Routes untuk Admin saja
    Route::middleware('admin')->group(function () {
        Route::get('/rekapan-absen', [RekapanAbsenController::class, 'index'])->name('rekapan.index');
        Route::get('/rekapan-absen/export', [RekapanAbsenController::class, 'export'])->name('rekapan.export');
        Route::get('/users', [UserController::class, 'index'])->name('users.index');
        Route::patch('/users/{user}/role', [UserController::class, 'updateRole'])->name('users.update-role');
    });

    // Routes untuk Karyawan (bukan admin)
    Route::get('/rekapan-saya', [RekapanAbsenController::class, 'myRekapan'])->name('rekapan.my');
    Route::get('/rekapan-saya/export', [RekapanAbsenController::class, 'exportMyRekapan'])->name('rekapan.export.my');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';
