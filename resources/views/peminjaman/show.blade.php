@extends('layouts.app')
@section('title', 'Detail Peminjaman')
@section('page-title', 'Detail Peminjaman')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">{{ $peminjaman->kode_peminjaman }}</h1>
        <p class="text-muted text-sm mt-1">Detail transaksi peminjaman</p>
    </div>
    <div class="flex gap-2">
        @if($peminjaman->status === 'aktif')
        <a href="{{ route('pengembalian.create', ['peminjaman_id' => $peminjaman->id]) }}" class="btn btn-success">Proses Pengembalian</a>
        @endif
        <a href="{{ route('peminjaman.index') }}" class="btn btn-outline">← Kembali</a>
    </div>
</div>

<div style="display:grid;grid-template-columns:1fr 1fr;gap:20px" class="detail-grid">
    <div class="card">
        <div class="card-header"><span class="card-title">Info Peminjaman</span></div>
        <div class="card-body">
            <table style="width:100%">
                <tr><td class="text-muted text-sm" style="padding:6px 0;width:45%">Kode</td><td style="font-weight:600;font-family:monospace">{{ $peminjaman->kode_peminjaman }}</td></tr>
                <tr><td class="text-muted text-sm" style="padding:6px 0">Status</td><td>
                    @if($peminjaman->status === 'aktif') <span class="badge badge-info">Aktif</span>
                    @elseif($peminjaman->status === 'dikembalikan') <span class="badge badge-success">Dikembalikan</span>
                    @elseif($peminjaman->status === 'dibatalkan') <span class="badge badge-gray">Dibatalkan</span>
                    @endif
                </td></tr>
                <tr><td class="text-muted text-sm" style="padding:6px 0">Tgl Pinjam</td><td>{{ $peminjaman->tanggal_pinjam->format('d M Y') }}</td></tr>
                <tr><td class="text-muted text-sm" style="padding:6px 0">Rencana Kembali</td><td>{{ $peminjaman->tanggal_rencana_kembali->format('d M Y') }}</td></tr>
                @if($peminjaman->status === 'aktif' && $peminjaman->hari_terlambat > 0)
                <tr><td class="text-muted text-sm" style="padding:6px 0">Keterlambatan</td><td style="color:var(--danger);font-weight:600">{{ $peminjaman->hari_terlambat }} hari</td></tr>
                @endif
                <tr><td class="text-muted text-sm" style="padding:6px 0;vertical-align:top">Keperluan</td><td>{{ $peminjaman->keperluan }}</td></tr>
                @if($peminjaman->catatan)
                <tr><td class="text-muted text-sm" style="padding:6px 0;vertical-align:top">Catatan</td><td>{{ $peminjaman->catatan }}</td></tr>
                @endif
                <tr><td class="text-muted text-sm" style="padding:6px 0">Dicatat oleh</td><td>{{ $peminjaman->pencatat->name }}</td></tr>
            </table>
        </div>
    </div>

    <div style="display:flex;flex-direction:column;gap:16px">
        <div class="card">
            <div class="card-header"><span class="card-title">Info Peminjam</span></div>
            <div class="card-body">
                <table style="width:100%">
                    <tr><td class="text-muted text-sm" style="padding:5px 0;width:35%">Nama</td><td style="font-weight:500">{{ $peminjaman->peminjam->name }}</td></tr>
                    <tr><td class="text-muted text-sm" style="padding:5px 0">Email</td><td>{{ $peminjaman->peminjam->email }}</td></tr>
                    <tr><td class="text-muted text-sm" style="padding:5px 0">No. HP</td><td>{{ $peminjaman->peminjam->no_hp ?? '-' }}</td></tr>
                    <tr><td class="text-muted text-sm" style="padding:5px 0">Alamat</td><td>{{ $peminjaman->peminjam->alamat ?? '-' }}</td></tr>
                </table>
            </div>
        </div>

        <div class="card">
            <div class="card-header"><span class="card-title">Info Aset</span></div>
            <div class="card-body">
                <table style="width:100%">
                    <tr><td class="text-muted text-sm" style="padding:5px 0;width:35%">Kode</td><td style="font-family:monospace">{{ $peminjaman->aset->kode_aset }}</td></tr>
                    <tr><td class="text-muted text-sm" style="padding:5px 0">Nama</td><td style="font-weight:500">{{ $peminjaman->aset->nama_aset }}</td></tr>
                    <tr><td class="text-muted text-sm" style="padding:5px 0">Kategori</td><td>{{ $peminjaman->aset->kategori->nama_kategori ?? '-' }}</td></tr>
                    <tr><td class="text-muted text-sm" style="padding:5px 0">Lokasi</td><td>{{ $peminjaman->aset->lokasi }}</td></tr>
                </table>
            </div>
        </div>

        @if($peminjaman->pengembalian)
        <div class="card">
            <div class="card-header"><span class="card-title">Info Pengembalian</span></div>
            <div class="card-body">
                @php $pr = $peminjaman->pengembalian; @endphp
                <table style="width:100%">
                    <tr><td class="text-muted text-sm" style="padding:5px 0;width:40%">Tgl Kembali</td><td>{{ $pr->tanggal_kembali->format('d M Y') }}</td></tr>
                    <tr><td class="text-muted text-sm" style="padding:5px 0">Kondisi</td><td>{{ $pr->label_kondisi }}</td></tr>
                    <tr><td class="text-muted text-sm" style="padding:5px 0">Hari Terlambat</td><td>{{ $pr->hari_terlambat }} hari</td></tr>
                    <tr><td class="text-muted text-sm" style="padding:5px 0">Denda</td><td style="{{ $pr->denda > 0 ? 'color:var(--danger);font-weight:600' : '' }}">Rp {{ number_format($pr->denda,0,',','.') }}</td></tr>
                    @if($pr->keterangan)
                    <tr><td class="text-muted text-sm" style="padding:5px 0;vertical-align:top">Keterangan</td><td>{{ $pr->keterangan }}</td></tr>
                    @endif
                </table>
            </div>
        </div>
        @endif
    </div>
</div>
@endsection

@push('styles')
<style>@media(max-width:768px){ .detail-grid{ grid-template-columns:1fr !important; } }</style>
@endpush