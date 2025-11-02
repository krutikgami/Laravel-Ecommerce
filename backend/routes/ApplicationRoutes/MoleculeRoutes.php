<?php

use App\Http\Controllers\MoleculeController;
use App\Http\Middleware\CookieTokenAuth;
use Illuminate\Support\Facades\Route;

Route::middleware([CookieTokenAuth::class])->group(function () {
    Route::post('molecules', [MoleculeController::class, 'store'])->name('api.molecules.store');
    Route::get('molecules', [MoleculeController::class, 'index'])->name('api.molecules.index');
    Route::get('molecules/{id}', [MoleculeController::class, 'show'])->name('api.molecules.show');
    Route::put('molecules/{id}', [MoleculeController::class, 'update'])->name('api.molecules.update');
    Route::delete('molecules/{id}', [MoleculeController::class, 'destroy'])->name('api.molecules.destroy');
});

