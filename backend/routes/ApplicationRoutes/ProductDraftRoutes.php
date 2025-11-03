<?php

use App\Http\Controllers\ProductDraftController;
use App\Http\Middleware\CookieTokenAuth;
use Illuminate\Support\Facades\Route;

Route::middleware([CookieTokenAuth::class])->group(function () {
    Route::post('product-drafts', [ProductDraftController::class, 'store'])->name(PRODUCT_DRAFT_CREATE);
    Route::get('product-drafts', [ProductDraftController::class, 'index'])->name(PRODUCT_DRAFT_INDEX);
    Route::get('product-drafts/{id}', [ProductDraftController::class, 'show'])->name(PRODUCT_DRAFT_SHOW);
    Route::put('product-drafts/{id}', [ProductDraftController::class, 'update'])->name(PRODUCT_DRAFT_UPDATE);
    Route::delete('product-drafts/{id}', [ProductDraftController::class, 'destroy'])->name(PRODUCT_DRAFT_DELETE);
});

