
<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MuridController;
use App\Http\Controllers\KriteriaController;
use App\Http\Controllers\SubkriteriaController;
use App\Http\Controllers\PenilaianController;
use App\Http\Controllers\PerhitunganController;
use App\Http\Controllers\LaporanController;


// ==========================================
// HALAMAN UTAMA
// ==========================================

Route::get('/', function () {
    return redirect()->route('login');
});


// ==========================================
// LOGIN
// ==========================================

Route::middleware('guest')->group(function () {

    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.proses');

});


// ==========================================
// HALAMAN SETELAH LOGIN
// ==========================================

Route::middleware('auth')->group(function () {

    // Logout
    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');


    // ======================================
    // DASHBOARD
    // ======================================

    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');


    // ======================================
    // DATA MURID
    // ======================================

    Route::resource('murid', MuridController::class);


    // ======================================
    // DATA KRITERIA
    // ======================================

    Route::resource('kriteria', KriteriaController::class);


    // ======================================
    // DATA SUBKRITERIA
    // ======================================

    Route::resource('subkriteria', SubkriteriaController::class)
        ->except(['show']);


    // ======================================
    // DATA PENILAIAN
    // ======================================

    Route::get('/penilaian', [PenilaianController::class, 'index'])
        ->name('penilaian.index');

    Route::get('/penilaian/create', [PenilaianController::class, 'create'])
        ->name('penilaian.create');

    Route::post('/penilaian', [PenilaianController::class, 'store'])
        ->name('penilaian.store');

    Route::get('/penilaian/{murid}/edit', [PenilaianController::class, 'edit'])
        ->name('penilaian.edit');

    Route::put('/penilaian/{murid}', [PenilaianController::class, 'update'])
        ->name('penilaian.update');

    Route::delete('/penilaian/{murid}', [PenilaianController::class, 'destroy'])
        ->name('penilaian.destroy');


    // ======================================
    // PERHITUNGAN SAW
    // ======================================

    Route::get('/perhitungan', [PerhitunganController::class, 'index'])
        ->name('perhitungan.index');

    Route::post('/perhitungan/proses', [PerhitunganController::class, 'proses'])
        ->name('perhitungan.proses');


    // ======================================
    // LAPORAN
    // ======================================

    Route::get('/laporan', [LaporanController::class, 'index'])
        ->name('laporan.index');

    Route::get('/laporan/cetak', [LaporanController::class, 'cetak'])
        ->name('laporan.cetak');

    Route::get('/laporan/export-csv', [LaporanController::class, 'exportCsv'])
        ->name('laporan.export');

});