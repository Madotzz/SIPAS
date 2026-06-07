@extends('layouts.app')
@section('title', 'Detail Aset')
@section('page-title', 'Detail Aset')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">{{ $aset->nama_aset }}</h1>
        <p class="text-muted text-sm mt-1">{{ $aset->kode_aset }}</p>
    </div>
    <div class="flex gap-2">
        @if(auth()->user()->canManageAset())
        <a href="{{ route('aset.edit', $aset) }}" class="btn btn-outline">Edit</a>
        @endif
        <a href="{{ route('aset.index') }}" class="btn btn-outline">← Kembali</a>
    </div>
</div>

<div style="display:grid;grid-template-columns:1fr 2fr;gap:20px" class="detail-grid">
    <div class="card">
        <div class="card-header"><span class="card-title">Informasi Aset</span></div>
        <div class="card-body">
            <table style="width:100%">
                <tr>
                    <td style="color:var(--text-muted);font-size:12px;padding:6px 0;width:40%">Kode</td>
                    <td style="font-weight:600;font-family:monospace">{{ $aset->kode_aset }}</td>
                </tr>
                <tr>
                    <td style="color:var(--text-muted);font-size:12px;padding:6px 0">Nama</td>
                    <td style="font-weight:500">{{ $aset->nama_aset }}</td>
                </tr>
                <tr>
                    <td style="color:var(--text-muted);font-size:12px;padding:6px 0">Kategori</td>
                    <td>{{ $aset->kategori->nama }}</td>
                </tr>
                <tr>
                    <td style="color:var(--text-muted);font-size:12px;padding:6px 0">Lokasi</td>
                    <td>{{ $aset->lokasi }}</td>
                </tr>
                <tr>
                    <td style="color:var(--text-muted);font-size:12px;padding:6px 0">Kondisi</td>
                    <td>
                        @if($aset->kondisi === 'baik') <span class="badge badge-success">Baik</span>
                        @elseif($aset->kondisi === 'rusak_ringan') <span class="badge badge-warning">Rusak Ringan</span>
                        @else <span class="badge badge-danger">Rusak Berat</span>
                        @endif
                    </td>
                </tr>
                <tr>
                    <td style="color:var(--text-muted);font-size:12px;padding:6px 0">Status</td>
                    <td>
                        @if($aset->status === 'tersedia') <span class="badge badge-success">Tersedia</span>
                        @elseif($aset->status === 'dipinjam') <span class="badge badge-warning">Dipinjam</span>
                        @else <span class="badge badge-gray">Perbaikan</span>
                        @endif
                    </td>
                </tr>
                @if($aset->keterangan)
                <tr>
                    <td style="color:var(--text-muted);font-size:12px;padding:6px 0;vertical-align:top">Keterangan</td>
                    <td>{{ $aset->keterangan }}</td>
                </tr>
                @endif
            </table>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <span class="card-title">Riwayat Peminjaman</span>
            <span class="badge badge-gray">{{ $aset->peminjaman->count() }} transaksi</span>
        </div>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Peminjam</th>
                        <th>Tgl Pinjam</th>
                        <th>Tgl Kembali</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($aset->peminjaman->sortByDesc('tanggal_pinjam') as $p)
                    <tr>
                        <td><a href="{{ route('peminjaman.show', $p) }}" style="color:var(--primary)">{{ $p->kode_peminjaman }}</a></td>
                        <td>{{ $p->peminjam->name }}</td>
                        <td>{{ $p->tanggal_pinjam->format('d/m/Y') }}</td>
                        <td>{{ $p->pengembalian ? $p->pengembalian->tanggal_kembali->format('d/m/Y') : '-' }}</td>
                        <td>
                            @if($p->status === 'aktif') <span class="badge badge-info">Aktif</span>
                            @elseif($p->status === 'dikembalikan') <span class="badge badge-success">Kembali</span>
                            @else <span class="badge badge-gray">{{ ucfirst($p->status) }}</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="5"><div class="empty-state">Belum ada riwayat peminjaman</div></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
@media(max-width:768px){ .detail-grid { grid-template-columns:1fr !important; } }
</style>
@endpush