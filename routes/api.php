<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\DosenController;
use App\Http\Controllers\Api\MahasiswaController;
use App\Http\Controllers\Api\RuanganController;
use App\Http\Controllers\Api\TopikRisetController;
use Illuminate\Support\Facades\Route;

// Public Auth Routes
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// Protected Routes (Wajib Bearer Token Sanctum)
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/me', [AuthController::class, 'me']);
    Route::post('/logout', [AuthController::class, 'logout']);

    // Read-only (Admin & Mahasiswa)
    Route::apiResource('topik', TopikRisetController::class)->only(['index', 'show'])->names('api.topik');
    Route::apiResource('mahasiswa', MahasiswaController::class)->only(['index', 'show'])->names('api.mahasiswa');
    Route::apiResource('dosen', DosenController::class)->only(['index', 'show'])->names('api.dosen');
    Route::apiResource('ruangan', RuanganController::class)->only(['index', 'show'])->names('api.ruangan');

    // Write Operations (Khusus Admin)
    Route::middleware('role:admin')->group(function () {
        Route::apiResource('topik', TopikRisetController::class)->only(['store', 'update', 'destroy'])->names('api.topik');
        Route::apiResource('mahasiswa', MahasiswaController::class)->only(['store', 'update', 'destroy'])->names('api.mahasiswa');
        Route::apiResource('dosen', DosenController::class)->only(['store', 'update', 'destroy'])->names('api.dosen');
        Route::apiResource('ruangan', RuanganController::class)->only(['store', 'update', 'destroy'])->names('api.ruangan');
    });
});