<?php

namespace App\Http\Controllers;

use App\Models\KategoriAset;
use Illuminate\Http\Request;

class KategoriAsetController extends Controller
{
    public function index()
    {
        $kategori = KategoriAset::withCount('aset')->latest()->paginate(10);
        return view('aset.kategori', compact('kategori'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama'      => 'required|string|unique:kategori_aset|max:100',
            'deskripsi' => 'nullable|string',
        ]);

        KategoriAset::create($validated);
        return back()->with('success', 'Kategori berhasil ditambahkan.');
    }

    public function update(Request $request, KategoriAset $kategori)
    {
        $validated = $request->validate([
            'nama'      => 'required|string|unique:kategori_aset,nama,' . $kategori->id . '|max:100',
            'deskripsi' => 'nullable|string',
        ]);

        $kategori->update($validated);
        return back()->with('success', 'Kategori berhasil diperbarui.');
    }

    public function destroy(KategoriAset $kategori)
    {
        if ($kategori->aset()->count() > 0) {
            return back()->with('error', 'Kategori masih digunakan oleh aset, tidak dapat dihapus.');
        }

        $kategori->delete();
        return back()->with('success', 'Kategori berhasil dihapus.');
    }
}