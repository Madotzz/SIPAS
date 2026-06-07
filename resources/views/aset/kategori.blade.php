@extends('layouts.app')
@section('title', 'Kategori Aset')
@section('page-title', 'Kategori Aset')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Kategori Aset</h1>
        <p class="text-muted text-sm mt-1">Kelola pengelompokan jenis aset</p>
    </div>
</div>

<div style="display:grid;grid-template-columns:340px 1fr;gap:20px;align-items:start" class="kat-grid">
    <!-- Form Tambah -->
    <div class="card">
        <div class="card-header"><span class="card-title">Tambah Kategori</span></div>
        <div class="card-body">
            <form method="POST" action="{{ route('kategori.store') }}">
                @csrf
                <div class="form-group">
                    <label>Nama Kategori *</label>
                    <input type="text" name="nama" value="{{ old('nama') }}" placeholder="Contoh: Elektronik"
                           class="{{ $errors->has('nama') ? 'is-invalid' : '' }}">
                    @error('nama')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="form-group">
                    <label>Deskripsi</label>
                    <textarea name="deskripsi" rows="2" placeholder="Deskripsi opsional">{{ old('deskripsi') }}</textarea>
                </div>
                <button type="submit" class="btn btn-primary" style="width:100%">Simpan Kategori</button>
            </form>
        </div>
    </div>

    <!-- Daftar Kategori -->
    <div class="card">
        <div class="card-header"><span class="card-title">Daftar Kategori</span></div>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Nama</th>
                        <th>Deskripsi</th>
                        <th>Jumlah Aset</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($kategori as $k)
                    <tr x-data="{ editing: false }">
                        <td>
                            <span x-show="!editing">{{ $k->nama }}</span>
                            <form x-show="editing" method="POST" action="{{ route('kategori.update', $k) }}">
                                @csrf @method('PUT')
                                <div style="display:flex;gap:6px">
                                    <input type="text" name="nama" value="{{ $k->nama }}" style="flex:1">
                                    <button type="submit" class="btn btn-primary btn-sm">✓</button>
                                    <button type="button" class="btn btn-outline btn-sm" @click="editing=false">✕</button>
                                </div>
                            </form>
                        </td>
                        <td class="text-muted" x-show="!editing">{{ $k->deskripsi ?? '-' }}</td>
                        <td x-show="!editing"><span class="badge badge-gray">{{ $k->aset_count }} aset</span></td>
                        <td x-show="!editing">
                            <div class="flex gap-2">
                                <button @click="editing=true" class="btn btn-outline btn-sm">Edit</button>
                                <form method="POST" action="{{ route('kategori.destroy', $k) }}" onsubmit="return confirm('Hapus kategori ini?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="4"><div class="empty-state">Belum ada kategori</div></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($kategori->hasPages())
        <div class="pagination-wrap">{{ $kategori->links() }}</div>
        @endif
    </div>
</div>
@endsection

@push('styles')
<style>
@media(max-width:768px){ .kat-grid { grid-template-columns:1fr !important; } }
</style>
@endpush