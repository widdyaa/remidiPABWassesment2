<?php

use Illuminate\Support\Facades\Route;
use Modules\Laporan\Http\Controllers\LaporanController;

Route::middleware('auth')->prefix('laporan')->name('laporan.')->group(function () {

    Route::get('/', [LaporanController::class, 'index'])->name('index');
    Route::get('/data', [LaporanController::class, 'data'])->name('data');

    // hanya petani yang boleh kirim & ubah laporan
    Route::middleware('role:petani')->group(function () {
        Route::post('/', [LaporanController::class, 'store'])->name('store');
        Route::put('/{laporan}', [LaporanController::class, 'update'])->name('update');
    });

    // admin dan petani (pemilik) boleh hapus, dicek di controller
    Route::delete('/{laporan}', [LaporanController::class, 'destroy'])->name('destroy');
});