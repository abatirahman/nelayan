<?php

namespace App\Console\Commands;

use App\Services\DatabaseBackupService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Validator;

class BackupDatabaseEmail extends Command
{
    protected $signature = 'backup:database-email
        {--recipient= : Override alamat email penerima}
        {--trigger=scheduled : scheduled|manual}';

    protected $description = 'Dump database aktif, kompres ke ZIP, lalu kirim via email';

    public function handle(DatabaseBackupService $service): int
    {
        $trigger = in_array($this->option('trigger'), ['scheduled', 'manual'], true) ? $this->option('trigger') : 'manual';
        $recipient = $this->option('recipient') ?: null;

        if ($recipient && Validator::make(['e' => $recipient], ['e' => 'email'])->fails()) {
            $this->error('Alamat email penerima tidak valid.');

            return self::FAILURE;
        }

        $log = $service->run($trigger, null, $recipient);

        if ($log->isSuccess()) {
            $this->info("Backup {$log->filename} terkirim ke {$log->recipient}".($log->attached ? '.' : ' (tanpa lampiran: melebihi batas ukuran).'));

            return self::SUCCESS;
        }

        $this->error('Backup gagal: '.$log->error_message);

        return self::FAILURE;
    }
}
