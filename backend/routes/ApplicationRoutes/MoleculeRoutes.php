<?php

use App\Http\Controllers\MoleculeController;
use App\Http\Middleware\CookieTokenAuth;
use Illuminate\Support\Facades\Route;

Route::middleware([CookieTokenAuth::class])->group(function () {
    Route::post('molecules', [MoleculeController::class, 'store'])->name(MOLECULE_CREATE);
    Route::get('molecules', [MoleculeController::class, 'index'])->name(MOLECULE_INDEX);
    Route::get('molecules/{id}', [MoleculeController::class, 'show'])->name(MOLECULE_SHOW);
    Route::put('molecules/{id}', [MoleculeController::class, 'update'])->name(MOLECULE_UPDATE);
    Route::delete('molecules/{id}', [MoleculeController::class, 'destroy'])->name(MOLECULE_DELETE);
});

