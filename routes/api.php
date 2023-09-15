<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\testcon;
use App\Http\Controllers\Authcontroller;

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
    Route::post('/cari', [testcon::class, 'cari']);
    Route::post('/importdt', [testcon::class, 'importdat']);
    Route::get('/getitem', [testcon::class, 'getitem']);
    Route::get('/syncitem', [testcon::class, 'syncitem']);
    Route::get('/getkateg', [testcon::class, 'getkateg']);
    Route::get('/synckateg', [testcon::class, 'synccategories']);
    Route::get('/getpayments', [testcon::class, 'getpayments']);
    Route::get('/getpaymentaxes', [testcon::class, 'getpaymentaxes']);
    Route::get('/getcheckouts', [testcon::class, 'getcheckouts']);
    Route::get('/getcheodisc', [testcon::class, 'getcheodisc']);
});
Route::post('/login', [Authcontroller::class, 'login']);
Route::post('/reg', [Authcontroller::class, 'register']);
Route::get('/logout', [Authcontroller::class, 'logout'])->middleware('auth:sanctum');
