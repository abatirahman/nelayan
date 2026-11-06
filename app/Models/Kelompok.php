<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Kelompok extends Model
{
    use HasFactory;

    protected $fillable = [
        'no_register',
        'nama_kelompok',
        'jenis_kelompok',
        'desa_id',
        'alamat',
        'no_hp',
        'status',
    ];

    public function desa(): BelongsTo
    {
        return $this->belongsTo(Desa::class, 'desa_id');
    }

    public function distribusis(): HasMany
    {
        return $this->hasMany(Distribusi::class, 'kelompok_id');
    }
}
