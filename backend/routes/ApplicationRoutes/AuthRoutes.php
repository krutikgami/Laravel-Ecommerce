<?php

use App\Http\Controllers\AuthController;
use App\Http\Middleware\CookieTokenAuth;
use Illuminate\Support\Facades\Route;

Route::post('register', [AuthController::class, 'register'])->name(AUTH_REGISTER);
Route::post('login', [AuthController::class, 'login'])->name(AUTH_LOGIN);

Route::post('logout', [AuthController::class, 'logout'])->middleware([CookieTokenAuth::class])->name(AUTH_LOGOUT);
