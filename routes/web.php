<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DesaController;
use App\Http\Controllers\DistribusiController;
use App\Http\Controllers\JenisBantuanController;
use App\Http\Controllers\KelompokController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

// Guest Routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

// Authenticated Routes
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('kelompok', KelompokController::class)->except(['show']);
    Route::resource('desa', DesaController::class)->except(['show', 'create', 'edit']);
    Route::resource('jenis-bantuan', JenisBantuanController::class)->except(['show', 'create', 'edit']);

    Route::get('/distribusi/export/excel', [DistribusiController::class, 'exportExcel'])->name('distribusi.export');
    Route::resource('distribusi', DistribusiController::class)->except(['show']);

    Route::resource('user', UserController::class)->except(['show']);
});
