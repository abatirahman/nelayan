<?php

namespace App\Services;

use App\Mail\DatabaseBackupMail;
use App\Models\AppSetting;
use App\Models\BackupLog;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use RuntimeException;
use Symfony\Component\Process\Process;
use Throwable;
use ZipArchive;

class DatabaseBackupService
{
    public const SETTING_RECIPIENT = 'backup.recipient';

    public const SETTING_ENABLED = 'backup.scheduled_enabled';

    public static function recipient(): string
    {
        return (string) AppSetting::get(self::SETTING_RECIPIENT, config('backup.recipient'));
    }

    public static function scheduledEnabled(): bool
    {
        return AppSetting::get(self::SETTING_ENABLED, '1') === '1';
    }

    /**
     * Jalankan dump -> zip -> email. TIDAK pernah melempar exception;
     * hasil (sukses/gagal) dicatat di backup_logs dan log aplikasi.
     */
    public function run(string $trigger = 'manual', ?int $userId = null, ?string $recipient = null): BackupLog
    {
        $recipient = $recipient ?: self::recipient();
        $dumpPath = $zipPath = null;
        $log = new BackupLog([
            'trigger' => $trigger, 'status' => 'failed', 'recipient' => $recipient, 'user_id' => $userId,
        ]);

        try {
            $dir = storage_path('app/private/backups');
            File::ensureDirectoryExists($dir, 0750);

            $stamp = now()->format('Ymd-His');
            $driver = $this->driver();
            $ext = $driver === 'sqlite' ? 'sqlite' : 'sql';
            $dumpPath = "{$dir}/backup-{$stamp}.{$ext}";
            $zipPath = "{$dir}/backup-{$stamp}.zip";

            $this->dump($driver, $dumpPath);
            $this->zip($dumpPath, $zipPath);

            $log->filename = basename($zipPath);
            $log->size_bytes = filesize($zipPath);
            $log->attached = $log->size_bytes <= config('backup.max_attachment_mb') * 1048576;

            Mail::to($recipient)->send(new DatabaseBackupMail($log, $log->attached ? $zipPath : null));

            $log->status = 'success';
            Log::info('Backup database berhasil dikirim.', ['file' => $log->filename, 'to' => $recipient, 'trigger' => $trigger]);
        } catch (Throwable $e) {
            $log->error_message = $this->sanitize($e->getMessage());
            Log::error('Backup database gagal.', ['trigger' => $trigger, 'error' => $log->error_message, 'exception' => $e::class]);

            // Dump gagal / email gagal: arsip tetap disimpan lokal bila sudah terbentuk.
            if ($zipPath && ! file_exists($zipPath)) {
                $log->filename = null;
            }
        } finally {
            if ($dumpPath && file_exists($dumpPath)) {
                @unlink($dumpPath); // jangan tinggalkan dump mentah tak terkompresi
            }
        }

        try {
            $log->save();
            $this->pruneLocal();
        } catch (Throwable $e) {
            Log::error('Gagal mencatat backup_logs.', ['error' => $this->sanitize($e->getMessage())]);
        }

        return $log;
    }

    /** Koneksi yang dibackup (default: koneksi aktif aplikasi). */
    private function connectionName(): string
    {
        return config('backup.connection') ?: config('database.default');
    }

    private function driver(): string
    {
        $driver = config('database.connections.'.$this->connectionName().'.driver');

        return match ($driver) {
            'mysql', 'mariadb' => 'mysql',
            'pgsql' => 'pgsql',
            'sqlite' => 'sqlite',
            default => throw new RuntimeException("Driver database '{$driver}' tidak didukung untuk backup."),
        };
    }

    private function dump(string $driver, string $target): void
    {
        $conn = config('database.connections.'.$this->connectionName());

        match ($driver) {
            'sqlite' => $this->dumpSqlite($conn, $target),
            'mysql' => $this->runProcess([
                config('backup.mysqldump_path'),
                '--single-transaction', '--quick', '--routines', '--triggers', '--no-tablespaces',
                '--default-character-set=utf8mb4',
                ...(! empty($conn['unix_socket']) ? ['--socket='.$conn['unix_socket']] : ['--host='.$conn['host'], '--port='.$conn['port']]),
                '--user='.$conn['username'],
                '--result-file='.$target,
                $conn['database'],
            ], ['MYSQL_PWD' => (string) ($conn['password'] ?? '')]),
            'pgsql' => $this->runProcess([
                config('backup.pg_dump_path'),
                '--no-password', '--format=plain', '--no-owner',
                '--host='.$conn['host'], '--port='.$conn['port'], '--username='.$conn['username'],
                '--file='.$target,
                $conn['database'],
            ], ['PGPASSWORD' => (string) ($conn['password'] ?? '')]),
        };

        if (! file_exists($target) || filesize($target) === 0) {
            throw new RuntimeException('Hasil dump kosong.');
        }
    }

    private function dumpSqlite(array $conn, string $target): void
    {
        $source = $conn['database'] ?? '';
        if ($source === '' || $source === ':memory:' || ! file_exists($source)) {
            throw new RuntimeException('File database SQLite tidak ditemukan.');
        }

        try {
            // Snapshot konsisten (aman saat ada transaksi/WAL).
            $pdo = DB::connection($this->connectionName())->getPdo();
            DB::connection($this->connectionName())->statement('VACUUM INTO '.$pdo->quote($target));
        } catch (Throwable) {
            if (! copy($source, $target)) {
                throw new RuntimeException('Gagal menyalin file SQLite.');
            }
        }
    }

    /** @param  list<string>  $command */
    private function runProcess(array $command, array $env): void
    {
        $process = new Process($command, null, $env, null, config('backup.timeout'));
        $process->run();

        if (! $process->isSuccessful()) {
            throw new RuntimeException('Proses dump gagal: '.trim($process->getErrorOutput() ?: $process->getOutput()));
        }
    }

    private function zip(string $source, string $target): void
    {
        $zip = new ZipArchive;
        if ($zip->open($target, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
            throw new RuntimeException('Gagal membuat file ZIP.');
        }

        $name = basename($source);
        $zip->addFile($source, $name);
        $zip->setCompressionName($name, ZipArchive::CM_DEFLATE);

        if ($password = config('backup.zip_password')) {
            $zip->setEncryptionName($name, ZipArchive::EM_AES_256, $password);
        }

        if (! $zip->close()) {
            throw new RuntimeException('Gagal menyelesaikan file ZIP.');
        }
    }

    private function pruneLocal(): void
    {
        $files = collect(File::glob(storage_path('app/private/backups/backup-*.zip')))->sort()->values();
        $keep = max(1, config('backup.keep_local'));

        $files->slice(0, max(0, $files->count() - $keep))->each(fn ($f) => @unlink($f));
    }

    /** Hapus kredensial yang mungkin ikut di pesan error, batasi panjang. */
    private function sanitize(string $message): string
    {
        $conn = config('database.connections.'.$this->connectionName(), []);
        foreach (array_filter([$conn['password'] ?? null, config('backup.zip_password')]) as $secret) {
            $message = str_replace($secret, '***', $message);
        }

        return mb_substr($message, 0, 1000);
    }
}
