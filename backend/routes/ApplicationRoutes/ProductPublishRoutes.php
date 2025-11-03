<?php

use App\Http\Controllers\ProductPublishedController;
use App\Http\Middleware\CookieTokenAuth;
use Illuminate\Support\Facades\Route;

Route::middleware([CookieTokenAuth::class])->group(function () {
    Route::post('product-published', [ProductPublishedController::class, 'store'])->name(PRODUCT_PUBLISHED_CREATE);
    Route::get('product-published', [ProductPublishedController::class, 'index'])->name(PRODUCT_PUBLISHED_INDEX);
    Route::get('product-published/{id}', [ProductPublishedController::class, 'show'])->name(PRODUCT_PUBLISHED_SHOW);
    Route::put('product-published/{id}', [ProductPublishedController::class, 'update'])->name(PRODUCT_PUBLISHED_UPDATE);
    Route::delete('product-published/{id}', [ProductPublishedController::class, 'destroy'])->name(PRODUCT_PUBLISHED_DELETE);
});

