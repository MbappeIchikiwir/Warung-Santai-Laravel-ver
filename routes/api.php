<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\testcon;
use App\Http\Controllers\Authcontroller;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\layoutmenuweb;
use App\Http\Controllers\registerController;
use App\Http\Controllers\SyncdataController;


/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

// Route::middleware('auth:sanctum')->group(function () {
Route::middleware('auth.jwt')->group(function () {
    route::get('/user', function (Request $request) {
        return $request->user();
    });
    Route::get('/logout', [Authcontroller::class, 'logoutuser']);
    Route::get('/menuweb', [layoutmenuweb::class, 'index']);
    Route::get('/datadashboard', [DashboardController::class, 'dtdashboard']);

    Route::prefix("/proses")->group(function () {
        Route::post("/item", [SyncdataController::class, "syncitem"]);
        Route::post("/kateg", [SyncdataController::class, "synccategories"]);
        Route::post("/payments", [SyncdataController::class, "syncpayments"]);
    });

    Route::prefix("/report")->group(function () {
        Route::get('/getitem', [SyncdataController::class, 'getitem']);
        Route::get('/getkateg', [SyncdataController::class, 'getcategories']);
        Route::get('/getpayments', [SyncdataController::class, 'getpayments']);
        Route::get('/getpaymentaxes', [SyncdataController::class, 'getpaymentaxes']);
        Route::get('/getcheckouts', [SyncdataController::class, 'getchekouts']);
        Route::get('/getcheodisc', [SyncdataController::class, 'getcheoutdisc']);
        Route::get('/countdt', [SyncdataController::class, 'countdata']);
    });

    Route::prefix("/register")->group(function () {
        route::get('/getgudang', [registerController::class, 'getgudang']);
        route::post('/registerpo', [registerController::class, 'registerpo']);
        route::post('/registerbeli', [registerController::class, 'registerbeli']);
        route::post('/registerbelijasa', [registerController::class, 'registerbelijasa']);
        route::post('/registerreturbeli', [registerController::class, 'registerreturbeli']);
        route::post('/registerso', [registerController::class, 'registerso']);
        route::post('/registerjual', [registerController::class, 'registerjual']);
        route::post('/registerreturjual', [registerController::class, 'registerreturjual']);
        route::post('/registerkoreksi', [registerController::class, 'registerkoreksi']);
        route::post('/registerrepacking', [registerController::class, 'registerrepacking']);
        route::post('/registercreditnote', [registerController::class, 'registercreditnote']);
    });
});

Route::post('/login', [Authcontroller::class, 'loginuser']);
Route::post('/reg', [Authcontroller::class, 'register']);
// Route::get('/logout', [Authcontroller::class, 'logoutuser'])->middleware('auth:sanctum');

Route::middleware('authsyncdata')->group(function () {
    Route::prefix("/sync")->group(function () {
        Route::post("/item", [SyncdataController::class, "syncitem"]);
        Route::post("/kateg", [SyncdataController::class, "synccategories"]);
        Route::post("/payments", [SyncdataController::class, "syncpayments"]);
    });
});
// Route::post('/importdt', [testcon::class, 'importdt']);
// Route::post('/testing', [testcon::class, 'testing']);
