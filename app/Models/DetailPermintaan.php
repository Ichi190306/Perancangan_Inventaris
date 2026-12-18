<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DetailPermintaan extends Model
{
    protected $fillable = [
        'permintaan_id',
        'barang_id',
        'jumlah_permintaan',
    ];

    protected function casts(): array
    {
        return [
            'jumlah_permintaan' => 'integer',
        ];
    }

    public function permintaan(): BelongsTo
    {
        return $this->belongsTo(Permintaan::class);
    }

    public function barang(): BelongsTo
    {
        return $this->belongsTo(Barang::class);
    }
}
