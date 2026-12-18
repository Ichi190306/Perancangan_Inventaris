<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'username', 'email', 'password', 'role', 'unit_id'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    public const ROLE_ADMIN_GUDANG = 'admin_gudang';
    public const ROLE_KEPALA_BAGIAN = 'kepala_bagian';
    public const ROLE_STAF_UNIT = 'staf_unit';

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function unit(): BelongsTo
    {
        return $this->belongsTo(Unit::class);
    }

    public function permintaans(): HasMany
    {
        return $this->hasMany(Permintaan::class);
    }

    public function mutasiStoks(): HasMany
    {
        return $this->hasMany(MutasiStok::class);
    }

    public function isAdminGudang(): bool
    {
        return $this->role === self::ROLE_ADMIN_GUDANG;
    }

    public function isKepalaBagian(): bool
    {
        return $this->role === self::ROLE_KEPALA_BAGIAN;
    }

    public function isStafUnit(): bool
    {
        return $this->role === self::ROLE_STAF_UNIT;
    }

    public function roleLabel(): string
    {
        return match ($this->role) {
            self::ROLE_ADMIN_GUDANG => 'Admin Gudang',
            self::ROLE_KEPALA_BAGIAN => 'Kepala Bagian',
            self::ROLE_STAF_UNIT => 'Staf Unit',
            default => ucfirst($this->role),
        };
    }
}
