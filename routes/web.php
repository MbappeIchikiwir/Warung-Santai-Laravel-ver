<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\testcon;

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

/*
Route::get('/inputform', function () {
    return view('inputform');
});
Route::get('/importform', function () {
    return view('importform');
});
Route::get('/testcon', [testcon::class, 'index']);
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
Route::get('/cek', [testcon::class, 'coba']);
