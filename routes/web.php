<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KaryawanController;
use App\Http\Controllers\LowonganController;
use App\Http\Controllers\PelamarController;
use App\Http\Controllers\McuController;
use App\Http\Controllers\SpkController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('welcome');
});

/*
|--------------------------------------------------------------------------
| ADMIN ROUTES
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])
    ->prefix('admin')
    ->as('admin.')
    ->group(function () {

        // ================= DASHBOARD =================
        Route::get('/dashboard', [DashboardController::class, 'index'])
            ->name('dashboard');

        // ================= KARYAWAN ==================
        Route::resource('/karyawan', KaryawanController::class);

        // ================= LOWONGAN ==================
        Route::resource('/lowongan', LowonganController::class);

        // ================= PELAMAR ===================
        Route::resource('/pelamar', PelamarController::class);

        // ================= MCU =======================
        // CREATE MCU DARI PELAMAR
        Route::get('/mcu/pelamar/{pelamar}/create', [McuController::class, 'create'])
            ->name('mcu.create');

        // SIMPAN MCU
        Route::post('/mcu', [McuController::class, 'store'])
            ->name('mcu.store');

        // CETAK MCU
        Route::get('/mcu/{mcu}/cetak', [McuController::class, 'cetak'])
            ->name('mcu.cetak');

        // RESOURCE MCU
        Route::resource('/mcu', McuController::class)
            ->except(['create', 'show', 'store']);


        // ================= SPK =======================
        // 1. ROUTE AJAX (TARIK DATA PELAMAR) - WAJIB DI ATAS RESOURCE
        Route::get('/spk/get-pelamar/{id}', [SpkController::class, 'getPelamar'])
            ->name('spk.get-pelamar');

        // 2. CETAK SPK
        Route::get('/spk/{spk}/cetak', [SpkController::class, 'cetak'])
            ->name('spk.cetak');

        // 3. RESOURCE SPK
        Route::resource('/spk', SpkController::class);


        // ================= MONITORING =================
        Route::get('/monitoring', [SpkController::class, 'monitoring'])
    ->name('monitoring');
    });

/*
|--------------------------------------------------------------------------
| PROFILE
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';