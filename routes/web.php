<?php

use App\Http\Controllers\authwebcontroller;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\SyncdataController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\testcon;
use App\Http\Controllers\viewprosescontroller;
use App\Http\Controllers\viewreportcontroller;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/


Route::get('/', function () {
    return view('welcome');
});
Route::get('/getcodemokasae', [SyncdataController::class, 'getcodemokasae']);
Route::get('/getrefreshtokenmokasae', [SyncdataController::class, 'getrefreshtokenmokasae']);
Route::get('/testcon', [testcon::class, 'index']);
Route::group(
    ['middleware' => ['auth']],
    function () {
        Route::prefix('/siapsoft')->group(
            function () {
                Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
            }
        );

        Route::prefix('/proses')->group(function () {
            Route::get('/vprosespayments', [viewprosescontroller::class, 'vprosespayments'])->name('vprosespayments');
            Route::get('/vprosesitems', [viewprosescontroller::class, 'vprosesitems'])->name('vprosesitems');
            Route::get('/vprosescategories', [viewprosescontroller::class, 'vprosescategories'])->name('vprosescategories');

            //aksi proses
            Route::post('/payments', [SyncdataController::class, 'syncpayments'])->name('prosespayments');
            Route::post('/items', [SyncdataController::class, 'syncitem'])->name('prosesitems');
            Route::post('/categories', [SyncdataController::class, 'synccategories'])->name('prosescategories');
        });

        Route::prefix('/report')->group(function () {
            Route::get('/vreportpayments', [viewreportcontroller::class, 'vreportpayments'])->name('vreportpayments');
            Route::get('/vreportitems', [viewreportcontroller::class, 'vreportitems'])->name('vreportitems');
            Route::get('/vreportcategories', [viewreportcontroller::class, 'vreportcategories'])->name('vreportcategories');
            Route::get('/vreportcheckouts', [viewreportcontroller::class, 'vreportcheckouts'])->name('vreportcheckouts');
            Route::get('/vreportcheckoutsdisc', [viewreportcontroller::class, 'vreportcheckoutsdisc'])->name('vreportcheckoutsdisc');

            //aksi report
            Route::post('/payments', [SyncdataController::class, 'getpayments'])->name('reportpayments');
            Route::post('/checkouts', [SyncdataController::class, 'getchekouts'])->name('reportchekouts');
            Route::post('/cheoutdisc', [SyncdataController::class, 'getcheoutdisc'])->name('reportcheoutdisc');
            Route::get('/items', [SyncdataController::class, 'getitem'])->name('reportitems');
            Route::get('/categories', [SyncdataController::class, 'getcategories'])->name('reportcategories');
        });
    }
);




//auth



//  jika user belum login
Route::group(['middleware' => 'guest'], function () {
    Route::get('/login', [authwebcontroller::class, 'login'])->name('login');
    Route::post('/proseslogin', [authwebcontroller::class, 'dologin'])->name('proseslogin');
});



Route::group(['middleware' => ['auth']], function () {
    Route::get('/logout', [authwebcontroller::class, 'logout'])->name('proseslogout');
    Route::get('/redirect', [authwebcontroller::class, 'cekrole']);
});
Route::get('/home', function () {
    // return redirect()->route('dashboard');
    return redirect('/siapsoft');
    $user = auth()->user();
    dd($user);
});
/*
Route::get('/inputform', function () {
    return view('inputform');
});
Route::get('/importform', function () {
    return view('importform');
});
Route::get('/jbin', [testcon::class, 'jbinsert']);
Route::post('/cari', [testcon::class, 'cari'])->name('cari');
Route::get('/cekcount', [testcon::class, 'cekcount']);
Route::post('/importdt', [testcon::class, 'importdat']);
Route::get('/getitem', [testcon::class, 'getitem']);
Route::get('/syncitem', [testcon::class, 'syncitem']);
Route::get('/getkateg', [testcon::class, 'getkateg']);
Route::get('/synckateg', [testcon::class, 'synccategories']);
Route::get('/msg', [testcon::class, 'sendtelegrammsg']);

*/
// Route::get('/cek', [testcon::class, 'coba']);
