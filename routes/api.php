<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\testcon;
use App\Http\Controllers\Authcontroller;
use App\Http\Controllers\DashboardController;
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

Route::middleware('auth:sanctum')->group(function () {
    route::get('/user', function (Request $request) {
        return $request->user();
    });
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
});

Route::post('/login', [Authcontroller::class, 'login']);
Route::post('/reg', [Authcontroller::class, 'register']);
Route::get('/logout', [Authcontroller::class, 'logout'])->middleware('auth:sanctum');

Route::middleware('authsyncdata')->group(function () {
    Route::prefix("/sync")->group(function () {
        Route::post("/item", [SyncdataController::class, "syncitem"]);
        Route::post("/kateg", [SyncdataController::class, "synccategories"]);
        Route::post("/payments", [SyncdataController::class, "syncpayments"]);
    });
});
// Route::post('/importdt', [testcon::class, 'importdt']);
// Route::post('/testing', [testcon::class, 'testing']);
