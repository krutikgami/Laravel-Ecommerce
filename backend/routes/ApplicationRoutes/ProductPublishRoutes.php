<?php

use App\Http\Controllers\ProductPublishedController;
use App\Http\Middleware\CookieTokenAuth;
use Illuminate\Support\Facades\Route;

Route::middleware([CookieTokenAuth::class])->group(function () {
    Route::post('product-published', [ProductPublishedController::class, 'store'])->name('api.product-published.store');
    Route::get('product-published', [ProductPublishedController::class, 'index'])->name('api.product-published.index');
    Route::get('product-published/{id}', [ProductPublishedController::class, 'show'])->name('api.product-published.show');
    Route::put('product-published/{id}', [ProductPublishedController::class, 'update'])->name('api.product-published.update');
    Route::delete('product-published/{id}', [ProductPublishedController::class, 'destroy'])->name('api.product-published.destroy');
});

