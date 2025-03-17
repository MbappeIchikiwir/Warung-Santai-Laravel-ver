<?php

use App\Http\Controllers\AccountingController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\testcon;
use App\Http\Controllers\Authcontroller;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KasbankController;
use App\Http\Controllers\LabaRugiNeracaController;
use App\Http\Controllers\layoutmenuweb;
use App\Http\Controllers\registerController;
use App\Http\Controllers\SyncdataController;
use App\Http\Controllers\UtangPiutangController;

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
    Route::post('/dtdashboardapp', [DashboardController::class, 'dtdashboardapp']);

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
        route::get('/getbarang', [registerController::class, 'getbarang']);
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
        route::post('/registerstockharian', [registerController::class, 'registerstockharian']);
        route::post('/registerdetailpemakaian', [registerController::class, 'registerdetailpemakaian']);
        route::post('/registerkartustock', [registerController::class, 'registerkartustock']);

    });

    Route::prefix("/kasbank")->group(function () {
        route::get('/getperkiraanforkasbank', [KasbankController::class, 'getperkiraan']);
        route::get('/getperkiraanforbank', [KasbankController::class, 'getperkiraanbank']);
        route::post('/bukukasbank', [KasbankController::class, 'bukukasbank']);
        route::post('/aruskas', [KasbankController::class, 'aruskas']);
        
    });

    Route::prefix("/accounting")->group(function () {
        route::get('/getperkiraan', [AccountingController::class, 'getperkiraan']);
        route::post('/bukubesar', [AccountingController::class, 'bukubesar']);
        route::post('/jurnal', [AccountingController::class, 'jurnal']);
        route::post('/mutasi', [AccountingController::class, 'mutasi']);
        route::post('/biaya', [AccountingController::class, 'biaya']);
        route::post('/aktivatetap', [AccountingController::class, 'aktivatetap']);
    });

    Route::prefix("/labarugineraca")->group(function () {
        route::post('/labarugi', [LabaRugiNeracaController::class, 'labarugi']);
        route::post('/neraca', [LabaRugiNeracaController::class, 'neraca']);
        route::post('/neracalajur', [LabaRugiNeracaController::class, 'neracalajur']);
        route::post('/reportbukubesardetail', [LabaRugiNeracaController::class, 'reportbukubesardetail']);
        
    });

    Route::prefix("/utangpiutang")->group(function () {
        route::get('/customer', [UtangPiutangController::class, 'browscustomer']);
        route::get('/salesman', [UtangPiutangController::class, 'browssalesman']);
        //piutang
        route::get('/browspiutang', [UtangPiutangController::class, 'browspiutang']);
        route::post('/saldopiutang', [UtangPiutangController::class, 'saldopiutang']);
        route::post('/agingpiutang', [UtangPiutangController::class, 'agingpiutang']);
        route::post('/pelunasanpiutang', [UtangPiutangController::class, 'pelunasanpiutang']);
        route::post('/piutangtext', [UtangPiutangController::class, 'piutangtext']);
        route::post('/kartupiutang', [UtangPiutangController::class, 'kartupiutang']);
        //utang
        route::get('/browsutang', [UtangPiutangController::class, 'browsutang']);
        route::post('/saldoutang', [UtangPiutangController::class, 'saldoutang']);
        route::post('/agingutang', [UtangPiutangController::class, 'agingutang']);
        route::post('/pelunasanutang', [UtangPiutangController::class, 'pelunasanutang']);
        route::post('/kartuutang', [UtangPiutangController::class, 'kartuutang']);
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
