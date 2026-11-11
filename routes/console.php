<?php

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
