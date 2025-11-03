<?php

use App\Http\Controllers\CategoryController;
use App\Http\Middleware\CookieTokenAuth;
use Illuminate\Support\Facades\Route;

Route::middleware([CookieTokenAuth::class])->group(function () {
    Route::post('categories', [CategoryController::class, 'store'])->name(CATEGORY_CREATE);
    Route::get('categories', [CategoryController::class, 'index'])->name(CATEGORY_INDEX);
    Route::get('categories/{id}', [CategoryController::class, 'show'])->name(CATEGORY_SHOW);
    Route::put('categories/{id}', [CategoryController::class, 'update'])->name(CATEGORY_UPDATE);
    Route::delete('categories/{id}', [CategoryController::class, 'destroy'])->name(CATEGORY_DELETE);
});

