<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Carbon\Carbon;

class Peminjaman extends Model
{
    protected $table = 'peminjaman';

    protected $fillable = [
        'kode_peminjaman', 'aset_id', 'user_id', 'pencatat_id',
        'tanggal_pinjam', 'tanggal_rencana_kembali',
        'keperluan', 'status', 'catatan'
    ];

    protected $casts = [
        'tanggal_pinjam' => 'date',
        'tanggal_rencana_kembali' => 'date',
    ];

    public function aset(): BelongsTo
    {
        return $this->belongsTo(Aset::class, 'aset_id');
    }

    public function peminjam(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function pencatat(): BelongsTo
    {
        return $this->belongsTo(User::class, 'pencatat_id');
    }

    public function pengembalian(): HasOne
    {
        return $this->hasOne(Pengembalian::class, 'peminjaman_id');
    }

    public function getHariTerlambatAttribute(): int
    {
        if ($this->status === 'aktif') {
            $today = Carbon::today();
            $rencana = $this->tanggal_rencana_kembali;
            return $today->gt($rencana) ? $today->diffInDays($rencana) : 0;
        }
        return 0;
    }

    public static function generateKode(): string
    {
        $prefix = 'PJM-' . date('Ymd') . '-';
        $last = static::where('kode_peminjaman', 'like', $prefix . '%')
            ->orderBy('id', 'desc')->first();
        $seq = $last ? (int) substr($last->kode_peminjaman, -3) + 1 : 1;
        return $prefix . str_pad($seq, 3, '0', STR_PAD_LEFT);
    }
}