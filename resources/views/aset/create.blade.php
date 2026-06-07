@extends('layouts.app')
@section('title', 'Tambah Aset')
@section('page-title', 'Tambah Aset')

@section('content')
    <div class="page-header">
        <div>
            <h1 class="page-title">Tambah Aset Baru</h1>
            <p class="text-muted text-sm mt-1">Isi form di bawah untuk mendaftarkan aset baru</p>
        </div>
        <a href="{{ route('aset.index') }}" class="btn btn-outline">← Kembali</a>
    </div>

    <div class="card" style="max-width:640px">
        <div class="card-body">
            <form method="POST" action="{{ route('aset.store') }}">
                @csrf

                <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px">
                    <div class="form-group">
                        <label>Kode Aset <span style="color:red">*</span></label>
                        <input type="text" name="kode_aset" value="{{ old('kode_aset') }}" placeholder="Contoh: AST-001"
                            class="{{ $errors->has('kode_aset') ? 'is-invalid' : '' }}">
                        @error('kode_aset')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label>Nama Aset <span style="color:red">*</span></label>
                        <input type="text" name="nama_aset" value="{{ old('nama_aset') }}" placeholder="Nama aset"
                            class="{{ $errors->has('nama_aset') ? 'is-invalid' : '' }}">
                        @error('nama_aset')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px">
                    <div class="form-group">
                        <label>Kategori <span style="color:red">*</span></label>
                        <select name="kategori_id" class="{{ $errors->has('kategori_id') ? 'is-invalid' : '' }}">
                            <option value="">-- Pilih Kategori --</option>
                            @foreach ($kategori as $k)
                                <option value="{{ $k->id }}" {{ old('kategori_id') == $k->id ? 'selected' : '' }}>
                                    {{ $k->nama }}</option>
                            @endforeach
                        </select>
                        @error('kategori_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label>Lokasi <span style="color:red">*</span></label>
                        <input type="text" name="lokasi" value="{{ old('lokasi') }}" placeholder="Lokasi penyimpanan"
                            class="{{ $errors->has('lokasi') ? 'is-invalid' : '' }}">
                        @error('lokasi')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="form-group">
                    <label>Kondisi <span style="color:red">*</span></label>
                    <select name="kondisi" class="{{ $errors->has('kondisi') ? 'is-invalid' : '' }}">
                        <option value="baik" {{ old('kondisi') === 'baik' ? 'selected' : '' }}>Baik</option>
                        <option value="rusak_ringan" {{ old('kondisi') === 'rusak_ringan' ? 'selected' : '' }}>Rusak Ringan
                        </option>
                        <option value="rusak_berat" {{ old('kondisi') === 'rusak_berat' ? 'selected' : '' }}>Rusak Berat
                        </option>
                    </select>
                    @error('kondisi')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Keterangan</label>
                    <textarea name="keterangan" rows="3" placeholder="Keterangan tambahan (opsional)">{{ old('keterangan') }}</textarea>
                </div>

                <div style="display:flex;gap:10px;justify-content:flex-end">
                    <a href="{{ route('aset.index') }}" class="btn btn-outline">Batal</a>
                    <button type="submit" class="btn btn-primary">Simpan Aset</button>
                </div>
            </form>
        </div>
    </div>
@endsection
