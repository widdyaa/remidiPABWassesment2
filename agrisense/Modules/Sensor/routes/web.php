<?php

use Illuminate\Support\Facades\Route;
use Modules\Sensor\Http\Controllers\SensorController;

// semua halaman wajib login
Route::middleware('auth')->group(function () {

    // petani & admin boleh lihat daftar sensor
    Route::get('sensor', [SensorController::class, 'index'])->name('sensors.index');

    // tambah, edit, hapus hanya admin
    Route::middleware('role:admin')->group(function () {
        Route::get('sensor/create', [SensorController::class, 'create'])->name('sensors.create');
        Route::post('sensor', [SensorController::class, 'store'])->name('sensors.store');
        Route::get('sensor/{sensor}/edit', [SensorController::class, 'edit'])->name('sensors.edit');
        Route::put('sensor/{sensor}', [SensorController::class, 'update'])->name('sensors.update');
        Route::delete('sensor/{sensor}', [SensorController::class, 'destroy'])->name('sensors.destroy');
    });
});