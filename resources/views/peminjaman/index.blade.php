@extends('layouts.app')
@section('title', 'Peminjaman')
@section('page-title', 'Data Peminjaman')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Data Peminjaman</h1>
        <p class="text-muted text-sm mt-1">Kelola transaksi peminjaman aset</p>
    </div>
    <a href="{{ route('peminjaman.create') }}" class="btn btn-primary">
        <svg viewBox="0 0 24 24" fill="currentColor"><path d="M19 13h-6v6h-2v-6H5v-2h6V5h2v6h6v2z"/></svg>
        Catat Peminjaman
    </a>
</div>

<div class="card">
    <div class="card-header">
        <form method="GET" style="display:flex;gap:8px;flex-wrap:wrap;flex:1">
            <input type="text" name="search" placeholder="Cari kode / nama peminjam / aset..." value="{{ request('search') }}" style="max-width:280px">
            <select name="status" style="max-width:150px">
                <option value="">Semua Status</option>
                <option value="aktif" {{ request('status') === 'aktif' ? 'selected' : '' }}>Aktif</option>
                <option value="dikembalikan" {{ request('status') === 'dikembalikan' ? 'selected' : '' }}>Dikembalikan</option>
                <option value="dibatalkan" {{ request('status') === 'dibatalkan' ? 'selected' : '' }}>Dibatalkan</option>
            </select>
            <button type="submit" class="btn btn-outline">Cari</button>
            @if(request()->hasAny(['search','status']))
            <a href="{{ route('peminjaman.index') }}" class="btn btn-outline">Reset</a>
            @endif
        </form>
    </div>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Peminjam</th>
                    <th>Aset</th>
                    <th>Tgl Pinjam</th>
                    <th>Rencana Kembali</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($peminjaman as $p)
                <tr>
                    <td style="font-weight:500;font-family:monospace;font-size:12px">{{ $p->kode_peminjaman }}</td>
                    <td>
                        <div style="font-weight:500">{{ $p->peminjam->name }}</div>
                    </td>
                    <td>{{ $p->aset->nama_aset }}</td>
                    <td>{{ $p->tanggal_pinjam->format('d/m/Y') }}</td>
                    <td>
                        {{ $p->tanggal_rencana_kembali->format('d/m/Y') }}
                        @if($p->status === 'aktif' && $p->tanggal_rencana_kembali < today())
                        <br><span style="color:var(--danger);font-size:11px">+{{ today()->diffInDays($p->tanggal_rencana_kembali) }} hari</span>
                        @endif
                    </td>
                    <td>
                        @if($p->status === 'aktif')
                            @if($p->tanggal_rencana_kembali < today())
                                <span class="badge badge-danger">Terlambat</span>
                            @else
                                <span class="badge badge-info">Aktif</span>
                            @endif
                        @elseif($p->status === 'dikembalikan')
                            <span class="badge badge-success">Dikembalikan</span>
                        @elseif($p->status === 'dibatalkan')
                            <span class="badge badge-gray">Dibatalkan</span>
                        @endif
                    </td>
                    <td>
                        <div class="flex gap-2">
                            <a href="{{ route('peminjaman.show', $p) }}" class="btn btn-outline btn-sm">Detail</a>
                            @if($p->status === 'aktif')
                            <a href="{{ route('pengembalian.create', ['peminjaman_id' => $p->id]) }}" class="btn btn-success btn-sm">Kembalikan</a>
                            <form method="POST" action="{{ route('peminjaman.batalkan', $p) }}" onsubmit="return confirm('Batalkan peminjaman ini?')">
                                @csrf @method('PATCH')
                                <button type="submit" class="btn btn-danger btn-sm">Batal</button>
                            </form>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7"><div class="empty-state">Belum ada data peminjaman</div></td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($peminjaman->hasPages())
    <div class="pagination-wrap">{{ $peminjaman->links() }}</div>
    @endif
</div>
@endsection