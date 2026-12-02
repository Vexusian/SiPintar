<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\NilaiController;
use App\Http\Controllers\DashboardController;

// Route autentikasi guru
Route::get('/', [AuthController::class, 'showLoginForm'])->name('home');
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Dashboard (wajib login)
Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware('auth')
    ->name('dashboard');

// Endpoint data dashboard
Route::get('/dashboard/data', [DashboardController::class, 'data'])
    ->name('dashboard.data');

// Halaman tambah dan edit nilai
Route::view('/nilai/tambah', 'nilai.tambah')->name('nilai.create');
Route::view('/nilai/edit', 'nilai.edit')->name('nilai.edit');

// Proses penyimpanan dan pembaruan nilai
Route::post('/nilai/tambah', [NilaiController::class, 'store'])
    ->name('nilai.store');

Route::put('/nilai/edit', [NilaiController::class, 'update'])
    ->name('nilai.update');
