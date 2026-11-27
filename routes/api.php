<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\MataPelajaranController;
use App\Http\Controllers\NilaiController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\SiswaController;

/*
|--------------------------------------------------------------------------
| API Routes - SiPintar
|--------------------------------------------------------------------------
| Seluruh rute API yang didefinisikan di sini otomatis diawali dengan prefix /api
*/

// Autentikasi Guru API
Route::post('/login', [AuthController::class, 'login'])->name('api.login');
Route::post('/logout', [AuthController::class, 'logout'])->name('api.logout');
Route::get('/me', [AuthController::class, 'me'])->name('api.me');

// Resource API Mata Pelajaran (index, store, show, update, destroy)
Route::apiResource('mata-pelajaran', MataPelajaranController::class)->names([
    'index' => 'api.mata-pelajaran.index',
    'store' => 'api.mata-pelajaran.store',
    'show' => 'api.mata-pelajaran.show',
    'update' => 'api.mata-pelajaran.update',
    'destroy' => 'api.mata-pelajaran.destroy',
]);

// Endpoint API Dashboard, Daftar Siswa, & Pengelolaan Nilai Siswa
Route::get('/siswa', [SiswaController::class, 'index'])->name('api.siswa.index');
Route::get('/dashboard/data', [DashboardController::class, 'data'])->name('api.dashboard.data');
Route::post('/nilai', [NilaiController::class, 'store'])->name('api.nilai.store');
Route::put('/nilai', [NilaiController::class, 'update'])->name('api.nilai.update');
