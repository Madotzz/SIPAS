<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name', 'email', 'password', 'role', 'no_hp', 'alamat', 'is_active'
    ];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
        ];
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isPengelolaAset(): bool
    {
        return $this->role === 'pengelola_aset';
    }

    public function isPeminjam(): bool
    {
        return $this->role === 'peminjam';
    }

    public function canManageAset(): bool
    {
        return in_array($this->role, ['admin', 'pengelola_aset']);
    }

    public function getLabelRoleAttribute(): string
    {
        return match($this->role) {
            'admin' => 'Admin',
            'pengelola_aset' => 'Pengelola Aset',
            'peminjam' => 'Peminjam',
            default => $this->role,
        };
    }

    public function peminjaman(): HasMany
    {
        return $this->hasMany(Peminjaman::class, 'user_id');
    }

    public function catatanPeminjaman(): HasMany
    {
        return $this->hasMany(Peminjaman::class, 'pencatat_id');
    }
}