@extends('layouts.app')
@section('title', 'Data Aset')
@section('page-title', 'Data Aset')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Data Aset</h1>
        <p class="text-muted text-sm mt-1">Kelola seluruh inventaris aset desa</p>
    </div>
    @if(auth()->user()->canManageAset())
    <a href="{{ route('aset.create') }}" class="btn btn-primary">
        <svg viewBox="0 0 24 24" fill="currentColor"><path d="M19 13h-6v6h-2v-6H5v-2h6V5h2v6h6v2z"/></svg>
        Tambah Aset
    </a>
    @endif
</div>

<div class="card">
    <div class="card-header">
        <form method="GET" style="display:flex;gap:8px;flex-wrap:wrap;flex:1">
            <input type="text" name="search" placeholder="Cari aset..." value="{{ request('search') }}" style="max-width:220px">
            <select name="kategori" style="max-width:160px">
                <option value="">Semua Kategori</option>
                @foreach($kategori as $k)
                <option value="{{ $k->id }}" {{ request('kategori') == $k->id ? 'selected' : '' }}>{{ $k->nama }}</option>
                @endforeach
            </select>
            <select name="status" style="max-width:140px">
                <option value="">Semua Status</option>
                <option value="tersedia" {{ request('status') === 'tersedia' ? 'selected' : '' }}>Tersedia</option>
                <option value="dipinjam" {{ request('status') === 'dipinjam' ? 'selected' : '' }}>Dipinjam</option>
                <option value="perbaikan" {{ request('status') === 'perbaikan' ? 'selected' : '' }}>Perbaikan</option>
            </select>
            <button type="submit" class="btn btn-outline">Cari</button>
            @if(request()->hasAny(['search','kategori','status']))
            <a href="{{ route('aset.index') }}" class="btn btn-outline">Reset</a>
            @endif
        </form>
    </div>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Kode Aset</th>
                    <th>Nama Aset</th>
                    <th>Kategori</th>
                    <th>Lokasi</th>
                    <th>Kondisi</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($aset as $a)
                <tr>
                    <td style="font-weight:500;font-family:monospace">{{ $a->kode_aset }}</td>
                    <td>{{ $a->nama_aset }}</td>
                    <td>{{ $a->kategori->nama }}</td>
                    <td>{{ $a->lokasi }}</td>
                    <td>
                        @if($a->kondisi === 'baik') <span class="badge badge-success">Baik</span>
                        @elseif($a->kondisi === 'rusak_ringan') <span class="badge badge-warning">Rusak Ringan</span>
                        @else <span class="badge badge-danger">Rusak Berat</span>
                        @endif
                    </td>
                    <td>
                        @if($a->status === 'tersedia') <span class="badge badge-success">Tersedia</span>
                        @elseif($a->status === 'dipinjam') <span class="badge badge-warning">Dipinjam</span>
                        @else <span class="badge badge-gray">Perbaikan</span>
                        @endif
                    </td>
                    <td>
                        <div class="flex gap-2">
                            <a href="{{ route('aset.show', $a) }}" class="btn btn-outline btn-sm">Detail</a>
                            @if(auth()->user()->canManageAset())
                            <a href="{{ route('aset.edit', $a) }}" class="btn btn-outline btn-sm">Edit</a>
                            <form method="POST" action="{{ route('aset.destroy', $a) }}" onsubmit="return confirm('Hapus aset ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                            </form>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7">
                        <div class="empty-state">
                            <svg viewBox="0 0 24 24" fill="currentColor"><path d="M20 6h-2.18c.07-.44.18-.88.18-1.33C18 2.55 16.45 1 14.58 1c-1.24 0-2.18.69-2.99 1.48L12 3.06l-.59-.58C10.77 1.69 9.83 1 8.59 1 6.72 1 5.17 2.55 5.17 4.67c0 .45.11.89.18 1.33H3v14h18V6z"/></svg>
                            <p>Belum ada data aset.</p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($aset->hasPages())
    <div class="pagination-wrap">
        {{ $aset->links('vendor.pagination.simple-tailwind') }}
    </div>
    @endif
</div>
@endsection