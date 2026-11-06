<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class JenisBantuan extends Model
{
    use HasFactory;

    protected $table = 'jenis_bantuans';

    protected $fillable = [
        'nama_bantuan',
        'satuan',
        'keterangan',
    ];

    public function distribusis(): HasMany
    {
        return $this->hasMany(Distribusi::class, 'jenis_bantuan_id');
    }
}
