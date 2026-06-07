<?php

namespace App\Http\Controllers;

use App\Models\Aset;
use App\Models\Peminjaman;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PeminjamanController extends Controller
{
    public function index(Request $request)
    {
        $query = Peminjaman::with(['aset', 'peminjam', 'pengembalian']);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('kode_peminjaman', 'like', "%$search%")
                  ->orWhereHas('peminjam', fn($q2) => $q2->where('name', 'like', "%$search%"))
                  ->orWhereHas('aset', fn($q2) => $q2->where('nama_aset', 'like', "%$search%"));
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $peminjaman = $query->latest()->paginate(10)->withQueryString();

        return view('peminjaman.index', compact('peminjaman'));
    }

    public function create()
    {
        $aset = Aset::where('status', 'tersedia')->orderBy('nama_aset')->get();
        
        // Jika yang login peminjam, list dropdown hanya dia sendiri
        if (Auth::user()->role === 'peminjam') {
            $peminjam = collect([Auth::user()]);
        } else {
            $peminjam = User::where('role', 'peminjam')->where('is_active', true)->orderBy('name')->get();
        }
        
        return view('peminjaman.create', compact('aset', 'peminjam'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'aset_id'                 => 'required|exists:aset,id',
            'user_id'                 => 'required|exists:users,id',
            'tanggal_pinjam'          => 'required|date|after_or_equal:today', 
            'tanggal_rencana_kembali' => 'required|date|after_or_equal:tanggal_pinjam',
            'keperluan'               => 'required|string|max:500',
            'catatan'                 => 'nullable|string',
        ], [
            'tanggal_pinjam.after_or_equal' => 'Tanggal pinjam tidak boleh hari sebelumnya (harus hari ini atau setelahnya).'
        ]);

        $aset = Aset::findOrFail($validated['aset_id']);
        if ($aset->status !== 'tersedia') {
            return back()->with('error', 'Aset tidak tersedia untuk dipinjam.')->withInput();
        }

        // Jika yang submit adalah peminjam, paksa user_id ke ID miliknya
        if (Auth::user()->role === 'peminjam') {
            $validated['user_id'] = Auth::id();
        }

        $validated['kode_peminjaman'] = Peminjaman::generateKode();
        $validated['pencatat_id'] = Auth::id();
        $validated['status'] = 'aktif';

        Peminjaman::create($validated);
        $aset->update(['status' => 'dipinjam']);

        // Redirect sesuai role
        if (Auth::user()->role === 'peminjam') {
            return redirect()->route('dashboard')->with('success', 'Peminjaman berhasil diajukan.');
        }

        return redirect()->route('peminjaman.index')
            ->with('success', 'Peminjaman berhasil dicatat.');
    }

    public function show(Peminjaman $peminjaman)
    {
        $peminjaman->load(['aset.kategori', 'peminjam', 'pencatat', 'pengembalian.pencatat']);
        return view('peminjaman.show', compact('peminjaman'));
    }

    public function batalkan(Peminjaman $peminjaman)
    {
        if ($peminjaman->status !== 'aktif') {
            return back()->with('error', 'Peminjaman tidak dapat dibatalkan.');
        }

        $peminjaman->update(['status' => 'dibatalkan']);
        $peminjaman->aset->update(['status' => 'tersedia']);

        return back()->with('success', 'Peminjaman berhasil dibatalkan.');
    }
}