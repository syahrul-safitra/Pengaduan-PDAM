<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    public const ROLE_ADMIN = 'admin';
    public const ROLE_PELANGGAN = 'pelanggan';

    protected $fillable = [
        'name',
        'no_pelanggan',
        'email',
        'no_hp',
        'alamat',
        'role',
        'is_active',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
        'is_active' => 'boolean',
    ];

    public function pengaduan(): HasMany
    {
        return $this->hasMany(Pengaduan::class);
    }

    public function isAdmin(): bool
    {
        return $this->role === self::ROLE_ADMIN;
    }

    public function isPelanggan(): bool
    {
        return $this->role === self::ROLE_PELANGGAN;
    }

    /** Inisial nama untuk avatar, mis. "Ahmad Fauzi" → "AF". */
    public function getInisialAttribute(): string
    {
        return collect(explode(' ', trim($this->name)))
            ->filter()
            ->map(fn ($kata) => mb_strtoupper(mb_substr($kata, 0, 1)))
            ->take(2)
            ->join('');
    }

    /** Route dashboard sesuai peran. */
    public function dashboardRoute(): string
    {
        return $this->isAdmin() ? 'admin.dashboard' : 'pelanggan.dashboard';
    }

    public function scopePelanggan(Builder $query): Builder
    {
        return $query->where('role', self::ROLE_PELANGGAN);
    }
}
