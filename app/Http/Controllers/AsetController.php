<?php

namespace App\Http\Controllers;

use App\Models\Aset;
use App\Models\KategoriAset;
use Illuminate\Http\Request;

class AsetController extends Controller
{
    public function index(Request $request)
    {
        $query = Aset::with('kategori');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nama_aset', 'like', "%$search%")
                  ->orWhere('kode_aset', 'like', "%$search%")
                  ->orWhere('lokasi', 'like', "%$search%");
            });
        }

        if ($request->filled('kategori')) {
            $query->where('kategori_id', $request->kategori);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $aset = $query->latest()->paginate(10)->withQueryString();
        $kategori = KategoriAset::orderBy('nama')->get();

        return view('aset.index', compact('aset', 'kategori'));
    }

    public function create()
    {
        $kategori = KategoriAset::orderBy('nama')->get();
        return view('aset.create', compact('kategori'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode_aset'   => 'required|string|unique:aset',
            'nama_aset'   => 'required|string|max:255',
            'kategori_id' => 'required|exists:kategori_aset,id',
            'lokasi'      => 'required|string|max:255',
            'kondisi'     => 'required|in:baik,rusak_ringan,rusak_berat',
            'keterangan'  => 'nullable|string',
        ]);

        Aset::create($validated);

        return redirect()->route('aset.index')
            ->with('success', 'Aset berhasil ditambahkan.');
    }

    public function show(Aset $aset)
    {
        $aset->load(['kategori', 'peminjaman.peminjam', 'peminjaman.pengembalian']);
        return view('aset.show', compact('aset'));
    }

    public function edit(Aset $aset)
    {
        $kategori = KategoriAset::orderBy('nama')->get();
        return view('aset.edit', compact('aset', 'kategori'));
    }

    public function update(Request $request, Aset $aset)
    {
        $validated = $request->validate([
            'kode_aset'   => 'required|string|unique:aset,kode_aset,' . $aset->id,
            'nama_aset'   => 'required|string|max:255',
            'kategori_id' => 'required|exists:kategori_aset,id',
            'lokasi'      => 'required|string|max:255',
            'kondisi'     => 'required|in:baik,rusak_ringan,rusak_berat',
            'status'      => 'required|in:tersedia,dipinjam,perbaikan',
            'keterangan'  => 'nullable|string',
        ]);

        $aset->update($validated);

        return redirect()->route('aset.index')
            ->with('success', 'Data aset berhasil diperbarui.');
    }

    public function destroy(Aset $aset)
    {
        if ($aset->status === 'dipinjam') {
            return back()->with('error', 'Aset sedang dipinjam, tidak dapat dihapus.');
        }

        $aset->delete();
        return redirect()->route('aset.index')
            ->with('success', 'Aset berhasil dihapus.');
    }
}