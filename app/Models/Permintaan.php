<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Permintaan extends Model
{
    public const STATUS_PENDING = 'pending';
    public const STATUS_DISETUJUI = 'disetujui';
    public const STATUS_DITOLAK = 'ditolak';
    public const STATUS_DISERAHKAN = 'diserahkan';
    public const STATUS_DIBATALKAN = 'dibatalkan';

    protected $fillable = [
        'kode_permintaan',
        'unit_id',
        'user_id',
        'tanggal_permintaan',
        'status',
        'alasan_tolak',
        'catatan',
        'approved_by',
        'approved_at',
        'handed_over_by',
        'handed_over_at',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_permintaan' => 'date',
            'approved_at' => 'datetime',
            'handed_over_at' => 'datetime',
        ];
    }

    public function unit(): BelongsTo
    {
        return $this->belongsTo(Unit::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function handoverUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'handed_over_by');
    }

    public function details(): HasMany
    {
        return $this->hasMany(DetailPermintaan::class);
    }

    public function mutasiStoks(): HasMany
    {
        return $this->hasMany(MutasiStok::class);
    }

    public function statusBadgeClass(): string
    {
        return match ($this->status) {
            self::STATUS_PENDING => 'bg-warning-subtle text-warning-emphasis border border-warning-subtle',
            self::STATUS_DISETUJUI => 'bg-info-subtle text-info-emphasis border border-info-subtle',
            self::STATUS_DISERAHKAN => 'bg-success-subtle text-success-emphasis border border-success-subtle',
            self::STATUS_DITOLAK => 'bg-danger-subtle text-danger-emphasis border border-danger-subtle',
            self::STATUS_DIBATALKAN => 'bg-secondary-subtle text-secondary-emphasis border border-secondary-subtle',
            default => 'bg-secondary-subtle text-secondary-emphasis',
        };
    }

    public function statusLabel(): string
    {
        return match ($this->status) {
            self::STATUS_PENDING => 'Pending',
            self::STATUS_DISETUJUI => 'Disetujui',
            self::STATUS_DISERAHKAN => 'Diserahkan',
            self::STATUS_DITOLAK => 'Ditolak',
            self::STATUS_DIBATALKAN => 'Dibatalkan',
            default => ucfirst($this->status),
        };
    }
}
