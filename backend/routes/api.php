<?php

use App\Http\Controllers\MoleculeController;
use App\Http\Middleware\CookieTokenAuth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

require __DIR__ . '/ApplicationRoutes/AuthRoutes.php';
require __DIR__ . '/ApplicationRoutes/CategoryRoutes.php';
require __DIR__ . '/ApplicationRoutes/MoleculeRoutes.php';
require __DIR__ . '/ApplicationRoutes/ProductDraftRoutes.php';
require __DIR__ . '/ApplicationRoutes/ProductPublishRoutes.php';

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

// Route::post('login',[AuthController::class,'login']);
// Route::post('register',[AuthController::class,'register']);

Route::middleware( [CookieTokenAuth::class])->group(function(){
    // Route::post('logout',[AuthController::class,'logout']);
    // Route::resource('product-drafts', ProductDraftController::class);
    // Route::resource('product-published', ProductPublishedController::class);
    Route::get('molecules/search',[MoleculeController::class,'search']);
    // Route::resource('molecules', MoleculeController::class);
    // Route::resource('categories', CategoryController::class);
});


