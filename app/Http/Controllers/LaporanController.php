<?php

namespace App\Http\Controllers;

use App\Models\Aset;
use App\Models\Peminjaman;
use App\Models\Pengembalian;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    public function index()
    {
        return view('laporan.index');
    }

    public function aset(Request $request)
    {
        // Pastikan nama relasi di Model Aset adalah 'kategori'
        $query = Aset::with('kategori');

        if ($request->filled('kategori')) {
            $query->where('kategori_id', $request->kategori);
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // PERBAIKAN: Gunakan variabel jamak $asets agar sesuai dengan Blade
        $asets = $query->orderBy('nama_aset')->get();
        $isPrint = $request->boolean('print');

        if ($isPrint) {
            return view('laporan.aset-print', compact('asets'));
        }

        return view('laporan.aset', compact('asets'));
    }

    public function peminjaman(Request $request)
    {
        $query = Peminjaman::with(['aset', 'peminjam', 'pengembalian']);

        if ($request->filled('dari')) {
            $query->whereDate('tanggal_pinjam', '>=', $request->dari);
        }
        if ($request->filled('sampai')) {
            $query->whereDate('tanggal_pinjam', '<=', $request->sampai);
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // PERBAIKAN: Hitung total denda dari keseluruhan data yang difilter (clone query)
        $peminjamanIds = (clone $query)->pluck('id');
        $totalDenda = Pengembalian::whereIn('peminjaman_id', $peminjamanIds)->sum('denda');

        $isPrint = $request->boolean('print');
        if ($isPrint) {
            // Untuk cetak laporan, tampilkan semua baris (get)
            $peminjaman = $query->orderBy('tanggal_pinjam', 'desc')->get();
            return view('laporan.peminjaman-print', compact('peminjaman', 'totalDenda'));
        }

        // PERBAIKAN: Gunakan paginate() untuk tampilan web karena Blade memanggil links() & total()
        $peminjaman = $query->orderBy('tanggal_pinjam', 'desc')->paginate(10);

        return view('laporan.peminjaman', compact('peminjaman', 'totalDenda'));
    }
}