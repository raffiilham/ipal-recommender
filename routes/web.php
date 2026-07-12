<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\RekomendasiController;
use App\Http\Controllers\RiwayatController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\DatasetController;
use App\Http\Controllers\Admin\TeknologiController;
use App\Http\Controllers\Admin\SimilarityController;
use App\Http\Controllers\LtpController;

// ─── Guest (belum login) ──────────────────────────────────────
Route::middleware('guest')->group(function () {
    Route::get('/',       [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
});

// ─── Logout ───────────────────────────────────────────────────
Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// ─── User (sudah login, semua role) ──────────────────────────
Route::middleware('auth')->group(function () {
    Route::get('/rekomendasi',         [RekomendasiController::class, 'index'])->name('rekomendasi.index');
    Route::post('/rekomendasi/proses', [RekomendasiController::class, 'proses'])->name('rekomendasi.proses');

    Route::post('/rekomendasi/alasan-ai', [App\Http\Controllers\RekomendasiController::class, 'generateAlasan'])
        ->name('rekomendasi.alasan-ai');

    Route::get('/riwayat',              [RiwayatController::class, 'index'])->name('riwayat.index');
    Route::delete('/riwayat/{riwayat}', [RiwayatController::class, 'destroy'])->name('riwayat.destroy');

    Route::get('/bakumutu',                    [App\Http\Controllers\BakuMutuController::class, 'index'])->name('bakumutu.index');
    Route::post('/bakumutu/proses',            [App\Http\Controllers\BakuMutuController::class, 'proses'])->name('bakumutu.proses');
    Route::get('/bakumutu/riwayat',            [App\Http\Controllers\BakuMutuController::class, 'riwayat'])->name('bakumutu.riwayat');
    Route::delete('/bakumutu/{bakuMutuCheck}', [App\Http\Controllers\BakuMutuController::class, 'destroy'])->name('bakumutu.destroy');

    // LTP User (tanpa sidebar)
    Route::get('/ltp',                [LtpController::class, 'import'])->name('ltp.import');
    Route::post('/ltp/import',        [LtpController::class, 'importStore'])->name('ltp.import.store');
    Route::delete('/ltp/import/{id}', [LtpController::class, 'importDelete'])->name('ltp.import.delete');
    Route::post('/ltp/download',      [LtpController::class, 'download'])->name('ltp.download');

    Route::post('/bakumutu/narasi', [App\Http\Controllers\BakuMutuController::class, 'generateNarasi'])->name('bakumutu.narasi');
});

// ─── Admin (hanya role admin) ─────────────────────────────────
Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

        // Dataset WWTP
        Route::get('/dataset',                   [DatasetController::class, 'index'])->name('dataset.index');
        Route::get('/dataset/create',            [DatasetController::class, 'create'])->name('dataset.create');
        Route::post('/dataset',                  [DatasetController::class, 'store'])->name('dataset.store');
        Route::get('/dataset/{wwtp}/edit',       [DatasetController::class, 'edit'])->name('dataset.edit');
        Route::put('/dataset/{wwtp}',            [DatasetController::class, 'update'])->name('dataset.update');
        Route::delete('/dataset/{wwtp}',         [DatasetController::class, 'destroy'])->name('dataset.destroy');
        Route::post('/dataset/upload-csv',       [DatasetController::class, 'uploadCsv'])->name('dataset.upload-csv');
        Route::get('/dataset/export-csv',        [DatasetController::class, 'exportCsv'])->name('dataset.export-csv');
        Route::get('/dataset/download-template', [DatasetController::class, 'downloadTemplate'])->name('dataset.download-template');

        // Teknologi
        Route::get('/teknologi',                  [TeknologiController::class, 'index'])->name('teknologi.index');
        Route::get('/teknologi/create',           [TeknologiController::class, 'create'])->name('teknologi.create');
        Route::post('/teknologi',                 [TeknologiController::class, 'store'])->name('teknologi.store');
        Route::get('/teknologi/{teknologi}/edit', [TeknologiController::class, 'edit'])->name('teknologi.edit');
        Route::put('/teknologi/{teknologi}',      [TeknologiController::class, 'update'])->name('teknologi.update');
        Route::delete('/teknologi/{teknologi}',   [TeknologiController::class, 'destroy'])->name('teknologi.destroy');

        // Similarity Matrix
        Route::get('/similarity',              [SimilarityController::class, 'index'])->name('similarity.index');
        Route::post('/similarity/recalculate', [SimilarityController::class, 'recalculate'])->name('similarity.recalculate');

        // LTP Admin (dengan sidebar)
        Route::get('/ltp',                [LtpController::class, 'adminImport'])->name('ltp.import');
        Route::post('/ltp/import',        [LtpController::class, 'importStore'])->name('ltp.import.store');
        Route::delete('/ltp/import/{id}', [LtpController::class, 'importDelete'])->name('ltp.import.delete');
        Route::post('/ltp/download',      [LtpController::class, 'download'])->name('ltp.download');
    });
