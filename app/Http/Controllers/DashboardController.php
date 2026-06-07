<?php

namespace App\Http\Controllers;

use App\Models\Aset;
use App\Models\Peminjaman;
use App\Models\Pengembalian;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        if ($user->role === 'peminjam') {
            return $this->dashboardPeminjam();
        }

        // Admin & Pengelola Aset
        $totalAset = Aset::count();
        $asetTersedia = Aset::where('status', 'tersedia')->count();
        $asetDipinjam = Aset::where('status', 'dipinjam')->count();
        $totalPeminjaman = Peminjaman::count();
        $peminjamanAktif = Peminjaman::where('status', 'aktif')->count();
        $peminjamanTerlambat = Peminjaman::where('status', 'aktif')
            ->whereDate('tanggal_rencana_kembali', '<', today())->count();

        // Grafik peminjaman 6 bulan terakhir
        $grafikData = [];
        for ($i = 5; $i >= 0; $i--) {
            $bulan = now()->subMonths($i);
            $grafikData[] = [
                'bulan' => $bulan->translatedFormat('M Y'),
                'total' => Peminjaman::whereYear('tanggal_pinjam', $bulan->year)
                    ->whereMonth('tanggal_pinjam', $bulan->month)->count(),
            ];
        }

        $peminjamanTerbaru = Peminjaman::with(['aset', 'peminjam'])
            ->latest()->take(5)->get();

        return view('dashboard.index', compact(
            'totalAset', 'asetTersedia', 'asetDipinjam',
            'totalPeminjaman', 'peminjamanAktif', 'peminjamanTerlambat',
            'grafikData', 'peminjamanTerbaru'
        ));
    }

    private function dashboardPeminjam()
    {
        $user = Auth::user();
        $peminjamanSaya = Peminjaman::with(['aset', 'pengembalian'])
            ->where('user_id', $user->id)
            ->latest()->get();

        $aktif = $peminjamanSaya->where('status', 'aktif')->count();
        $selesai = $peminjamanSaya->where('status', 'dikembalikan')->count();

        return view('dashboard.peminjam', compact('peminjamanSaya', 'aktif', 'selesai'));
    }
}