<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use LogicException;

class AuditLog extends Model
{
    protected $fillable = [
        'user_id', 'username', 'role', 'action', 'entity', 'entity_id',
        'description', 'old_values', 'new_values', 'ip_address', 'user_agent',
    ];

    /**
     * Audit log bersifat append-only: update & delete via aplikasi ditolak.
     * Catatan: query builder massal (DB::table / Model::query()->delete()) tidak
     * memicu model event; hanya `audit:archive` yang sah memakainya.
     */
    protected static function booted(): void
    {
        static::updating(function (self $log): never {
            throw new LogicException('Audit log bersifat immutable dan tidak dapat diubah.');
        });

        static::deleting(function (self $log): never {
            throw new LogicException('Audit log bersifat immutable dan tidak dapat dihapus.');
        });
    }

    protected function casts(): array
    {
        return [
            'old_values' => 'array',
            'new_values' => 'array',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
