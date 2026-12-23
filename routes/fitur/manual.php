<?php

/*
| FITUR ANGGOTA 3 — Manual
| Preset pribadi pengguna.
*/

use App\Http\Controllers\PresetController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth')->group(function () {
    Route::get('/preset', [PresetController::class, 'index'])->name('presets.index');
    Route::post('/preset', [PresetController::class, 'store'])->name('presets.store');
    Route::put('/preset/{preset}', [PresetController::class, 'update'])->name('presets.update');
    Route::delete('/preset/{preset}', [PresetController::class, 'destroy'])->name('presets.destroy');
});
