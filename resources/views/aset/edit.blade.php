@extends('layouts.app')
@section('title', 'Edit Aset')
@section('page-title', 'Edit Aset')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Edit Aset</h1>
        <p class="text-muted text-sm mt-1">{{ $aset->kode_aset }} – {{ $aset->nama_aset }}</p>
    </div>
    <a href="{{ route('aset.index') }}" class="btn btn-outline">← Kembali</a>
</div>

<div class="card" style="max-width:640px">
    <div class="card-body">
        <form method="POST" action="{{ route('aset.update', $aset) }}">
            @csrf @method('PUT')

            <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px">
                <div class="form-group">
                    <label>Kode Aset *</label>
                    <input type="text" name="kode_aset" value="{{ old('kode_aset', $aset->kode_aset) }}"
                           class="{{ $errors->has('kode_aset') ? 'is-invalid' : '' }}">
                    @error('kode_aset')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="form-group">
                    <label>Nama Aset *</label>
                    <input type="text" name="nama_aset" value="{{ old('nama_aset', $aset->nama_aset) }}"
                           class="{{ $errors->has('nama_aset') ? 'is-invalid' : '' }}">
                    @error('nama_aset')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>

            <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px">
                <div class="form-group">
                    <label>Kategori *</label>
                    <select name="kategori_id">
                        @foreach($kategori as $k)
                        <option value="{{ $k->id }}" {{ old('kategori_id', $aset->kategori_id) == $k->id ? 'selected' : '' }}>{{ $k->nama }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label>Lokasi *</label>
                    <input type="text" name="lokasi" value="{{ old('lokasi', $aset->lokasi) }}">
                </div>
            </div>

            <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px">
                <div class="form-group">
                    <label>Kondisi *</label>
                    <select name="kondisi">
                        <option value="baik" {{ old('kondisi', $aset->kondisi) === 'baik' ? 'selected' : '' }}>Baik</option>
                        <option value="rusak_ringan" {{ old('kondisi', $aset->kondisi) === 'rusak_ringan' ? 'selected' : '' }}>Rusak Ringan</option>
                        <option value="rusak_berat" {{ old('kondisi', $aset->kondisi) === 'rusak_berat' ? 'selected' : '' }}>Rusak Berat</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>Status *</label>
                    <select name="status">
                        <option value="tersedia" {{ old('status', $aset->status) === 'tersedia' ? 'selected' : '' }}>Tersedia</option>
                        <option value="dipinjam" {{ old('status', $aset->status) === 'dipinjam' ? 'selected' : '' }}>Dipinjam</option>
                        <option value="perbaikan" {{ old('status', $aset->status) === 'perbaikan' ? 'selected' : '' }}>Perbaikan</option>
                    </select>
                </div>
            </div>

            <div class="form-group">
                <label>Keterangan</label>
                <textarea name="keterangan" rows="3">{{ old('keterangan', $aset->keterangan) }}</textarea>
            </div>

            <div style="display:flex;gap:10px;justify-content:flex-end">
                <a href="{{ route('aset.index') }}" class="btn btn-outline">Batal</a>
                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>
@endsection