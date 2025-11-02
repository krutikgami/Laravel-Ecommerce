<?php

use App\Http\Controllers\CategoryController;
use App\Http\Middleware\CookieTokenAuth;
use Illuminate\Support\Facades\Route;

Route::middleware([CookieTokenAuth::class])->group(function () {
    Route::post('categories', [CategoryController::class, 'store'])->name('api.categories.store');
    Route::get('categories', [CategoryController::class, 'index'])->name('api.categories.index');
    Route::get('categories/{id}', [CategoryController::class, 'show'])->name('api.categories.show');
    Route::put('categories/{id}', [CategoryController::class, 'update'])->name('api.categories.update');
    Route::delete('categories/{id}', [CategoryController::class, 'destroy'])->name('api.categories.destroy');
});

