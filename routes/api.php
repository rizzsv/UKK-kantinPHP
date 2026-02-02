<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\RegisterController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ProfileController;
use App\Http\Controllers\Api\SiswaController;
use App\Http\Controllers\Api\SiswaProfileController;
use App\Http\Controllers\Api\StanController;
use App\Http\Controllers\Api\MenuController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

/// ========================
/// AUTH & REGISTER (PUBLIC)
/// ========================
Route::post('/register/siswa', [RegisterController::class, 'registerSiswa']);
Route::post('/register/stan',  [RegisterController::class, 'registerStan']);
Route::post('/login',          [AuthController::class, 'login']);
    

/// ========================
/// AUTH REQUIRED (ALL ROLES)
/// ========================
Route::middleware('auth:sanctum')->group(function () {

    // logout
    Route::post('/logout', [AuthController::class, 'logout']);

    // profile umum (deteksi role)
    Route::get('/profile', [ProfileController::class, 'me']);

    // shortcut user login
    Route::get('/me', function (Request $request) {
        return response()->json([
            'status' => true,
            'user'   => $request->user()
        ]);
    });

    /// ========================
    /// SISWA ONLY
    /// ========================
    Route::middleware('role:siswa')->group(function () {

        Route::get('/siswa/profile', [SiswaProfileController::class, 'me']);
        Route::put('/siswa/profile', [SiswaProfileController::class, 'update']);

    });

    /// ========================
    /// ADMIN STAN ONLY
    /// ========================
    Route::middleware('role:admin_stan')->prefix('admin')->group(function () {

    Route::get('/siswa', [SiswaController::class, 'index']);
    Route::post('/siswa', [SiswaController::class, 'store']);
    Route::get('/siswa/{id}', [SiswaController::class, 'show']);
    Route::put('/siswa/{id}', [SiswaController::class, 'update']);
    Route::delete('/siswa/{id}', [SiswaController::class, 'destroy']);

    Route::get('/stan', [StanController::class, 'index']);
    Route::get('/stan/{id}', [StanController::class, 'show']);
    
    Route::put('/stan',      [StanController::class, 'update']);

    Route::get('/menu',        [MenuController::class, 'index']);
    Route::post('/menu',       [MenuController::class, 'store']);
    Route::put('/menu/{id}',   [MenuController::class, 'update']);
    Route::delete('/menu/{id}',[MenuController::class, 'destroy']);

    });

});
