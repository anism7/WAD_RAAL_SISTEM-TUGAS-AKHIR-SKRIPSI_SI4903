<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DosenController;
use App\Http\Controllers\TopikRisetController;
use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\RuanganController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('home');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.post');
});

Route::middleware('auth')->group(function () {
    Route::get('/home', function () {
        return view('home');
    })->name('home');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    
    Route::middleware('role:admin')->group(function () {
        Route::resource('topik', TopikRisetController::class)->except(['index', 'show']);
        Route::resource('mahasiswa', MahasiswaController::class)->except(['index', 'show']);
        Route::resource('dosen', DosenController::class)->except(['index', 'show']);
        Route::resource('ruangan', RuanganController::class)->except(['index', 'show']);
    });
    Route::resource('topik', TopikRisetController::class)->only(['index']);
    Route::resource('mahasiswa', MahasiswaController::class)->only(['index']);
    Route::resource('dosen', DosenController::class)->only(['index']);
    Route::resource('ruangan', RuanganController::class)->only(['index']);
});

Route::get('/api/topik-publik', function () {
    return \App\Models\TopikRiset::all();
});
Route::get('/api/ruangan-public', function () {
    return \App\Models\Ruangan::all();
});
Route::get('/api/dosen-public', function () {
    return \App\Models\Dosen::all();
});
Route::get('/api/mahasiswa-public', function () {
    return \App\Models\Mahasiswa::all();
});