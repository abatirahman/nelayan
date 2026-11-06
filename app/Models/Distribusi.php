<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Distribusi extends Model
{
    use HasFactory;

    protected $table = 'distribusis';

    protected $fillable = [
        'kelompok_id',
        'jenis_bantuan_id',
        'jumlah',
        'kelengkapan',
        'asal_bantuan',
        'tanggal',
        'tahun',
        'keterangan',
    ];

    protected $casts = [
        'tanggal' => 'date',
        'kelengkapan' => 'array',
        'jumlah' => 'integer',
        'tahun' => 'integer',
    ];

    public function kelompok(): BelongsTo
    {
        return $this->belongsTo(Kelompok::class, 'kelompok_id');
    }

    public function jenisBantuan(): BelongsTo
    {
        return $this->belongsTo(JenisBantuan::class, 'jenis_bantuan_id');
    }
}
