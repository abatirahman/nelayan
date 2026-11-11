<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use RuntimeException;

class ArchiveAuditLogs extends Command
{
    protected $signature = 'audit:archive
        {--days=365 : Arsipkan log yang lebih tua dari N hari}
        {--chunk=1000 : Jumlah baris per batch}
        {--dry-run : Hanya hitung, tanpa mengekspor/menghapus}';

    protected $description = 'Ekspor audit log lama ke arsip .jsonl.gz lalu hapus dari database aktif';

    public function handle(): int
    {
        $days = (int) $this->option('days');
        $chunk = max(1, (int) $this->option('chunk'));

        if ($days < 30) {
            $this->error('--days minimal 30 untuk menjaga integritas forensik.');

            return self::FAILURE;
        }

        $cutoff = now()->subDays($days);
        $query = DB::table('audit_logs')->where('created_at', '<', $cutoff);
        $total = (clone $query)->count();

        $this->info("Ditemukan {$total} log lebih tua dari {$cutoff->toDateTimeString()}.");

        if ($total === 0 || $this->option('dry-run')) {
            return self::SUCCESS;
        }

        $dir = storage_path('app/private/audit-archives');
        File::ensureDirectoryExists($dir, 0750);
        $path = $dir.'/audit-logs-'.now()->format('Ymd-His').'.jsonl.gz';

        $handle = gzopen($path, 'wb9');
        if ($handle === false) {
            $this->error('Gagal membuat file arsip.');

            return self::FAILURE;
        }

        $maxId = 0;
        $written = 0;

        try {
            (clone $query)->orderBy('id')->chunkById($chunk, function ($rows) use ($handle, &$maxId, &$written) {
                foreach ($rows as $row) {
                    if (gzwrite($handle, json_encode($row, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR)."\n") === false) {
                        throw new RuntimeException('Gagal menulis ke arsip.');
                    }
                    $maxId = max($maxId, $row->id);
                    $written++;
                }
            });
        } catch (\Throwable $e) {
            gzclose($handle);
            @unlink($path);
            $this->error('Arsip gagal, tidak ada data dihapus: '.$e->getMessage());

            return self::FAILURE;
        }

        gzclose($handle);

        // Verifikasi arsip sebelum menghapus apa pun dari database.
        $verified = 0;
        $reader = gzopen($path, 'rb');
        while ($reader && ! gzeof($reader)) {
            if (gzgets($reader) !== false) {
                $verified++;
            }
        }
        $reader && gzclose($reader);

        if ($verified !== $written) {
            @unlink($path);
            $this->error("Verifikasi arsip gagal ({$verified}/{$written}). Tidak ada data dihapus.");

            return self::FAILURE;
        }

        // Hapus via query builder (sengaja melewati guard immutable model);
        // dibatasi pada id <= maxId agar baris baru tidak ikut terhapus.
        $deleted = DB::table('audit_logs')
            ->where('created_at', '<', $cutoff)
            ->where('id', '<=', $maxId)
            ->delete();

        $this->info("Selesai: {$written} log diarsipkan ke {$path}, {$deleted} dihapus dari database.");

        return self::SUCCESS;
    }
}
