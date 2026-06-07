<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Aset extends Model
{
    protected $table = 'aset';

    protected $fillable = [
        'kode_aset', 'nama_aset', 'kategori_id',
        'lokasi', 'kondisi', 'status', 'keterangan'
    ];

    public function kategori(): BelongsTo
    {
        return $this->belongsTo(KategoriAset::class, 'kategori_id');
    }

    public function peminjaman(): HasMany
    {
        return $this->hasMany(Peminjaman::class, 'aset_id');
    }

    public function peminjamanAktif(): HasOne
    {
        return $this->hasOne(Peminjaman::class, 'aset_id')->where('status', 'aktif');
    }

    public function getLabelKondisiAttribute(): string
    {
        return match($this->kondisi) {
            'baik' => 'Baik',
            'rusak_ringan' => 'Rusak Ringan',
            'rusak_berat' => 'Rusak Berat',
            default => $this->kondisi,
        };
    }

    public function getLabelStatusAttribute(): string
    {
        return match($this->status) {
            'tersedia' => 'Tersedia',
            'dipinjam' => 'Dipinjam',
            'perbaikan' => 'Perbaikan',
            default => $this->status,
        };
    }
}