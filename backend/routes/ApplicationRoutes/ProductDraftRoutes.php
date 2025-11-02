<?php

use App\Http\Controllers\ProductDraftController;
use App\Http\Middleware\CookieTokenAuth;
use Illuminate\Support\Facades\Route;

Route::middleware([CookieTokenAuth::class])->group(function () {
    Route::post('product-drafts', [ProductDraftController::class, 'store'])->name('api.product-drafts.store');
    Route::get('product-drafts', [ProductDraftController::class, 'index'])->name('api.product-drafts.index');
    Route::get('product-drafts/{id}', [ProductDraftController::class, 'show'])->name('api.product-drafts.show');
    Route::put('product-drafts/{id}', [ProductDraftController::class, 'update'])->name('api.product-drafts.update');
    Route::delete('product-drafts/{id}', [ProductDraftController::class, 'destroy'])->name('api.product-drafts.destroy');
});

