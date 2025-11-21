<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AuthController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Semua route API disini otomatis dapet prefix "/api".
| Tambahin middleware cors biar bisa diakses dari Flutter emulator.
|
*/

// 🟢 PUBLIC ROUTES (no token required)
Route::middleware(['cors'])->group(function () {
    Route::post('/login', [AuthController::class, 'login']);
    Route::post('/register', [AuthController::class, 'register']);
});

// 🔒 PROTECTED ROUTES (JWT token required)
Route::middleware(['auth.jwt', 'cors'])->group(function () {
    Route::get('/users', [AuthController::class, 'me']);
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::post('/refresh', [AuthController::class, 'refresh']);

});

Route::apiResource('/posts', App\Http\Controllers\Api\PostController::class);

Route::prefix("/post")->group(function () {
    Route::get("/{id}", [App\Http\Controllers\Api\PostController::class, "show"]);
    Route::post("/input", [App\Http\Controllers\Api\PostController::class, "storev2"]);
    Route::post("/update", [App\Http\Controllers\Api\PostController::class, "updatev2"]);
    Route::post("/delete", [App\Http\Controllers\Api\PostController::class, "destroyv2"]);
});
