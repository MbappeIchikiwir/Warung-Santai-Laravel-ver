<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\testcon;
use App\Http\Controllers\Authcontroller;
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

    route::get('/datadashboard', [testcon::class, 'dtdashboard']);
    Route::post('/cari', [testcon::class, 'cari']);
    Route::post('/syncitem', [testcon::class, 'syncitem']);
    Route::post('/synckateg', [testcon::class, 'synccategories']);
    Route::post('/importdat', [testcon::class, 'importdat']);


    Route::get('/getitem', [testcon::class, 'getitem']);
    Route::get('/getkateg', [testcon::class, 'getkateg']);
    Route::get('/getpayments', [testcon::class, 'getpayments']);
    Route::get('/getpaymentaxes', [testcon::class, 'getpaymentaxes']);
    Route::get('/getcheckouts', [testcon::class, 'getcheckouts']);
    Route::get('/getcheodisc', [testcon::class, 'getcheodisc']);
    Route::get('/countdt', [testcon::class, 'countdata']);




    Route::prefix("/proses")->group(function () {
        Route::post("/item", [SyncdataController::class, "syncitem"]);
        Route::post("/kateg", [SyncdataController::class, "synccategories"]);
        Route::post("/payments", [SyncdataController::class, "importdat"]);
    });

    Route::prefix("/report")->group(function () {
        Route::get('/getitem', [testcon::class, 'getitem']);
        Route::get('/getkateg', [testcon::class, 'getkateg']);
        Route::get('/getpayments', [testcon::class, 'getpayments']);
        Route::get('/getpaymentaxes', [testcon::class, 'getpaymentaxes']);
        Route::get('/getcheckouts', [testcon::class, 'getcheckouts']);
        Route::get('/getcheodisc', [testcon::class, 'getcheodisc']);
        Route::get('/countdt', [testcon::class, 'countdata']);
    });
});

Route::post('/login', [Authcontroller::class, 'login']);
Route::post('/reg', [Authcontroller::class, 'register']);
Route::get('/logout', [Authcontroller::class, 'logout'])->middleware('auth:sanctum');
// Route::post('/importdt', [testcon::class, 'importdt']);
// Route::post('/testing', [testcon::class, 'testing']);
