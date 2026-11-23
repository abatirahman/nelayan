<?php

use App\Http\Controllers\AuditLogController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DesaController;
use App\Http\Controllers\DistribusiController;
use App\Http\Controllers\JenisBantuanController;
use App\Http\Controllers\KelompokController;
use App\Http\Controllers\SuperAdminController;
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

    Route::resource('kelompok', KelompokController::class)->except(['show', 'destroy']);

    // Master data: semua user terautentikasi dapat membaca
    Route::resource('desa', DesaController::class)->only(['index']);
    Route::resource('jenis-bantuan', JenisBantuanController::class)->only(['index']);

    // Distribusi: staf operasional dapat mencatat & membaca
    Route::get('/distribusi/export/excel', [DistribusiController::class, 'exportExcel'])->name('distribusi.export');
    Route::resource('distribusi', DistribusiController::class)->except(['show', 'destroy']);

    // Aksi sensitif: hanya admin
    Route::middleware('role:admin,super_admin')->group(function () {
        Route::resource('desa', DesaController::class)->only(['store', 'update', 'destroy']);
        Route::resource('jenis-bantuan', JenisBantuanController::class)->only(['store', 'update', 'destroy']);
        Route::resource('kelompok', KelompokController::class)->only(['destroy']);
        Route::resource('distribusi', DistribusiController::class)->only(['destroy']);

        Route::resource('user', UserController::class)->except(['show']);

        Route::get('/audit-logs', [AuditLogController::class, 'index'])->name('audit-logs.index');
    });

    // Khusus Super Admin: terpisah total dari UI/route admin & petugas
    Route::middleware('role:super_admin')->prefix('super-admin')->name('super-admin.')->group(function () {
        Route::get('/dashboard', [SuperAdminController::class, 'dashboard'])->name('dashboard');
        Route::post('/backup', [SuperAdminController::class, 'runBackup'])->middleware('throttle:3,1')->name('backup');
        Route::put('/backup-settings', [SuperAdminController::class, 'updateBackupSettings'])->name('backup-settings');
    });
});
