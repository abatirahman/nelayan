<?php

use App\Models\BackupLog;
use App\Services\DatabaseBackupService;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Arsipkan audit log > 1 tahun setiap bulan, pukul 02:00.
Schedule::command('audit:archive --days=365')
    ->monthlyOn(1, '02:00')
    ->withoutOverlapping()
    ->onOneServer();

// Backup database + email: dicek tiap Senin 01:00, dijalankan bila sudah >= 14 hari sejak
// backup terjadwal sukses terakhir (cron "*/14" tidak benar-benar 2 mingguan) dan tidak dinonaktifkan.
Schedule::command('backup:database-email --trigger=scheduled')
    ->weeklyOn(1, '01:00')
    ->when(function () {
        try {
            return DatabaseBackupService::scheduledEnabled() && BackupLog::scheduledDue();
        } catch (Throwable) {
            return true; // tabel belum termigrasi: jangan melewatkan backup
        }
    })
    ->withoutOverlapping()
    ->onOneServer()
    ->runInBackground();
