<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pengembalian extends Model
{
    protected $table = 'pengembalian';

    protected $fillable = [
        'peminjaman_id', 'pencatat_id', 'tanggal_kembali',
        'kondisi_kembali', 'hari_terlambat', 'denda', 'keterangan'
    ];

    protected $casts = [
        'tanggal_kembali' => 'date',
        'denda' => 'decimal:2',
    ];

    public function peminjaman(): BelongsTo
    {
        return $this->belongsTo(Peminjaman::class, 'peminjaman_id');
    }

    public function pencatat(): BelongsTo
    {
        return $this->belongsTo(User::class, 'pencatat_id');
    }

    public function getLabelKondisiAttribute(): string
    {
        return match($this->kondisi_kembali) {
            'baik' => 'Baik',
            'rusak_ringan' => 'Rusak Ringan',
            'rusak_berat' => 'Rusak Berat',
            default => $this->kondisi_kembali,
        };
    }
}