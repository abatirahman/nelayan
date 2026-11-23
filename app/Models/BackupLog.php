<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BackupLog extends Model
{
    protected $fillable = [
        'trigger', 'status', 'recipient', 'filename', 'size_bytes',
        'attached', 'error_message', 'user_id',
    ];

    protected function casts(): array
    {
        return ['attached' => 'boolean'];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function isSuccess(): bool
    {
        return $this->status === 'success';
    }

    /** Apakah backup terjadwal berikutnya sudah jatuh tempo (>= interval_days sejak sukses terakhir)? */
    public static function scheduledDue(): bool
    {
        $last = static::query()->where('trigger', 'scheduled')->where('status', 'success')->latest()->first();

        return ! $last || $last->created_at->lte(now()->subDays(config('backup.interval_days') - 1));
    }
}
