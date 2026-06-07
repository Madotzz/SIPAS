<?php

namespace App\Http\Controllers;

use App\Models\Peminjaman;
use App\Models\Pengembalian;
use App\Models\Pengaturan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class PengembalianController extends Controller
{
    public function index(Request $request)
    {
        $query = Pengembalian::with(['peminjaman.aset', 'peminjaman.peminjam', 'pencatat']);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('peminjaman', function ($q) use ($search) {
                $q->where('kode_peminjaman', 'like', "%$search%")
                    ->orWhereHas('peminjam', fn($q2) => $q2->where('name', 'like', "%$search%"));
            });
        }

        $pengembalian = $query->latest()->paginate(10)->withQueryString();
        return view('pengembalian.index', compact('pengembalian'));
    }

    public function create(Request $request)
    {
        $peminjamanAktif = Peminjaman::with(['aset', 'peminjam'])
            ->where('status', 'aktif')
            ->when($request->filled('peminjaman_id'), fn($q) => $q->where('id', $request->peminjaman_id))
            ->orderBy('tanggal_rencana_kembali')
            ->get();

        $dendaPerHari = (float) Pengaturan::getValue('denda_per_hari', 5000);

        return view('pengembalian.create', compact('peminjamanAktif', 'dendaPerHari'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'peminjaman_id'   => 'required|exists:peminjaman,id',
            'tanggal_kembali' => 'required|date',
            'kondisi_kembali' => 'required|in:baik,rusak_ringan,rusak_berat',
            'keterangan'      => 'nullable|string',
        ]);

        $peminjaman = Peminjaman::with('aset')->findOrFail($validated['peminjaman_id']);

        if ($peminjaman->status !== 'aktif') {
            return back()->with('error', 'Peminjaman ini sudah diproses.')->withInput();
        }

        $tanggalKembali = \Carbon\Carbon::parse($validated['tanggal_kembali'])->startOfDay();
        $rencana = \Carbon\Carbon::parse($peminjaman->tanggal_rencana_kembali)->startOfDay();
        $hariTerlambat = $tanggalKembali->gt($rencana) ? $tanggalKembali->diffInDays($rencana) : 0;
        $dendaPerHari = (float) (\App\Models\Pengaturan::getValue('denda_per_hari') ?: 5000);
        $denda = $hariTerlambat * $dendaPerHari;

        Pengembalian::create([
            'peminjaman_id'   => $peminjaman->id,
            'pencatat_id'     => Auth::id(),
            'tanggal_kembali' => $validated['tanggal_kembali'],
            'kondisi_kembali' => $validated['kondisi_kembali'],
            'hari_terlambat'  => $hariTerlambat,
            'denda'           => $denda,
            'keterangan'      => $validated['keterangan'],
        ]);

        $peminjaman->update(['status' => 'dikembalikan']);
        
        $peminjaman->aset->update([
            'status'  => 'tersedia',
            'kondisi' => $validated['kondisi_kembali'],
        ]);

        return redirect()->route('pengembalian.index')
            ->with('success', 'Pengembalian berhasil dicatat.' . ($denda > 0 ? " Denda: Rp " . number_format($denda, 0, ',', '.') : ''));
    }

    public function show(Pengembalian $pengembalian)
    {
        $pengembalian->load(['peminjaman.aset', 'peminjaman.peminjam', 'pencatat']);
        return view('pengembalian.show', compact('pengembalian'));
    }
}
