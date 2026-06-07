@extends('layouts.app')

@section('title', 'Laporan Peminjaman')

@section('content')
<div class="page-header">
    <div>
        <a href="{{ route('laporan.index') }}" class="btn-back">← Kembali ke Laporan</a>
        <h1 class="page-title" style="margin-top:8px">Laporan Peminjaman</h1>
    </div>
    <div class="header-actions">
        <button onclick="window.print()" class="btn-print">🖨️ Cetak Laporan</button>
    </div>
</div>

{{-- FILTER --}}
<div class="filter-card no-print">
    <form method="GET" action="{{ route('laporan.peminjaman') }}" class="filter-form">
        <div class="filter-group">
            <label>Dari Tanggal</label>
            <input type="date" name="dari" value="{{ request('dari') }}">
        </div>
        <div class="filter-group">
            <label>Sampai Tanggal</label>
            <input type="date" name="sampai" value="{{ request('sampai') }}">
        </div>
        <div class="filter-group">
            <label>Status</label>
            <select name="status">
                <option value="">Semua Status</option>
                <option value="dipinjam"    {{ request('status')=='dipinjam'    ?'selected':'' }}>Dipinjam</option>
                <option value="dikembalikan"{{ request('status')=='dikembalikan'?'selected':'' }}>Dikembalikan</option>
                <option value="terlambat"   {{ request('status')=='terlambat'   ?'selected':'' }}>Terlambat</option>
                <option value="dibatalkan"  {{ request('status')=='dibatalkan'  ?'selected':'' }}>Dibatalkan</option>
            </select>
        </div>
        <div class="filter-group">
            <label>Nama Peminjam</label>
            <input type="text" name="peminjam" placeholder="Cari nama..." value="{{ request('peminjam') }}">
        </div>
        <div class="filter-actions">
            <button type="submit" class="btn-filter">Filter</button>
            <a href="{{ route('laporan.peminjaman') }}" class="btn-reset">Reset</a>
        </div>
    </form>
</div>

{{-- PRINT HEADER --}}
<div class="print-header">
    <div class="print-logo">🏛️</div>
    <div>
        <h2>LAPORAN PEMINJAMAN ASET DESA</h2>
        <p>{{ $namaInstansi ?? 'Pemerintah Desa' }} &nbsp;|&nbsp; Dicetak: {{ now()->translatedFormat('d F Y, H:i') }} WIB</p>
        @if(request()->hasAny(['dari','sampai','status','peminjam']))
            <p style="font-size:11px;color:#475569;margin-top:2px">
                Periode: {{ request('dari') ? \Carbon\Carbon::parse(request('dari'))->translatedFormat('d M Y') : 'Awal' }}
                s/d {{ request('sampai') ? \Carbon\Carbon::parse(request('sampai'))->translatedFormat('d M Y') : 'Sekarang' }}
                @if(request('status')) | Status: {{ ucfirst(request('status')) }} @endif
                @if(request('peminjam')) | Peminjam: {{ request('peminjam') }} @endif
            </p>
        @endif
    </div>
</div>

{{-- STAT RINGKAS --}}
<div class="stat-row no-print">
    <div class="stat-box">
        <div class="stat-num">{{ $peminjaman->total() }}</div>
        <div class="stat-lbl">Total Transaksi</div>
    </div>
    <div class="stat-box">
        <div class="stat-num" style="color:#d97706">{{ $peminjaman->where('status','dipinjam')->count() }}</div>
        <div class="stat-lbl">Sedang Dipinjam</div>
    </div>
    <div class="stat-box">
        <div class="stat-num" style="color:#059669">{{ $peminjaman->where('status','dikembalikan')->count() }}</div>
        <div class="stat-lbl">Dikembalikan</div>
    </div>
    <div class="stat-box">
        <div class="stat-num" style="color:#dc2626">{{ $peminjaman->where('status','terlambat')->count() }}</div>
        <div class="stat-lbl">Terlambat</div>
    </div>
    <div class="stat-box">
        <div class="stat-num" style="color:#7c3aed">
            Rp {{ number_format($totalDenda, 0, ',', '.') }}
        </div>
        <div class="stat-lbl">Total Denda</div>
    </div>
</div>

{{-- TABEL --}}
<div class="table-card">
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>No. Peminjaman</th>
                    <th>Peminjam</th>
                    <th>Aset</th>
                    <th>Tgl Pinjam</th>
                    <th>Tgl Kembali Rencana</th>
                    <th>Tgl Kembali Aktual</th>
                    <th>Status</th>
                    <th class="no-print">Denda</th>
                </tr>
            </thead>
            <tbody>
                @forelse($peminjaman as $i => $p)
                @php
                    $stMap = [
                        'dipinjam'     => ['bg'=>'#fef3c7','c'=>'#92400e'],
                        'dikembalikan' => ['bg'=>'#d1fae5','c'=>'#065f46'],
                        'terlambat'    => ['bg'=>'#fee2e2','c'=>'#991b1b'],
                        'dibatalkan'   => ['bg'=>'#f1f5f9','c'=>'#64748b'],
                    ];
                    $st = $stMap[$p->status] ?? ['bg'=>'#f1f5f9','c'=>'#64748b'];
                @endphp
                <tr>
                    <td class="tc">{{ $peminjaman->firstItem() + $i }}</td>
                    <td><code>{{ $p->kode_peminjaman }}</code></td>
                    <td>
                        <b>{{ $p->peminjam->name }}</b>
                        <div style="font-size:11px;color:#94a3b8">{{ $p->peminjam->no_hp ?? '' }}</div>
                    </td>
                    <td>
                        <b>{{ $p->aset->nama_aset }}</b>
                        <div style="font-size:11px;color:#94a3b8">{{ $p->aset->kode_aset }}</div>
                    </td>
                    <td class="tc" style="white-space:nowrap">
                        {{ \Carbon\Carbon::parse($p->tanggal_pinjam)->format('d/m/Y') }}
                    </td>
                    <td class="tc" style="white-space:nowrap">
                        {{ \Carbon\Carbon::parse($p->tanggal_kembali_rencana)->format('d/m/Y') }}
                    </td>
                    <td class="tc" style="white-space:nowrap">
                        @if($p->pengembalian)
                            {{ \Carbon\Carbon::parse($p->pengembalian->tanggal_kembali)->format('d/m/Y') }}
                        @else
                            <span style="color:#94a3b8">—</span>
                        @endif
                    </td>
                    <td>
                        <span class="badge" style="background:{{ $st['bg'] }};color:{{ $st['c'] }}">
                            {{ ucfirst($p->status) }}
                        </span>
                    </td>
                    <td class="tc no-print">
                        @if($p->pengembalian && $p->pengembalian->denda)
                            <span style="color:#dc2626;font-weight:700;font-size:12px">
                                Rp {{ number_format($p->pengembalian->denda, 0, ',', '.') }}
                            </span>
                        @else
                            <span style="color:#94a3b8">—</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="9" style="text-align:center;padding:32px;color:#94a3b8">
                        Tidak ada data peminjaman yang sesuai filter
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($peminjaman->hasPages())
    <div class="pagination-wrap no-print">
        {{ $peminjaman->appends(request()->query())->links() }}
    </div>
    @endif
</div>

<style>
.page-header { display:flex; justify-content:space-between; align-items:flex-start; margin-bottom:22px; }
.page-title  { font-size:20px; font-weight:800; color:#1e293b; }
.btn-back    { font-size:12px; color:#1a56db; text-decoration:none; font-weight:600; }
.btn-back:hover { text-decoration:underline; }
.btn-print   { background:#1a56db; color:#fff; border:none; padding:9px 18px; border-radius:8px; font-size:13px; font-weight:600; cursor:pointer; }
.btn-print:hover { background:#1e40af; }

.filter-card  { background:#fff; border:1px solid #e2e8f0; border-radius:12px; padding:16px 20px; margin-bottom:20px; box-shadow:0 1px 3px rgba(0,0,0,.05); }
.filter-form  { display:flex; gap:12px; align-items:flex-end; flex-wrap:wrap; }
.filter-group { display:flex; flex-direction:column; gap:5px; }
.filter-group label  { font-size:11px; font-weight:600; color:#64748b; text-transform:uppercase; letter-spacing:.04em; }
.filter-group select,
.filter-group input  { border:1px solid #e2e8f0; border-radius:8px; padding:7px 12px; font-size:13px; color:#1e293b; background:#fff; min-width:150px; }
.filter-actions { display:flex; gap:8px; }
.btn-filter  { background:#1a56db; color:#fff; border:none; padding:8px 16px; border-radius:8px; font-size:13px; font-weight:600; cursor:pointer; }
.btn-reset   { border:1px solid #e2e8f0; background:#fff; color:#64748b; padding:8px 14px; border-radius:8px; font-size:13px; text-decoration:none; font-weight:500; }

.print-header { display:none; margin-bottom:18px; align-items:center; gap:16px; }
.print-logo   { font-size:36px; }
.print-header h2 { font-size:16px; font-weight:800; margin-bottom:4px; }
.print-header p  { font-size:12px; color:#475569; }

.stat-row  { display:flex; gap:14px; margin-bottom:20px; flex-wrap:wrap; }
.stat-box  { background:#fff; border:1px solid #e2e8f0; border-radius:10px; padding:14px 20px; text-align:center; flex:1; min-width:100px; box-shadow:0 1px 3px rgba(0,0,0,.05); }
.stat-num  { font-size:22px; font-weight:800; color:#1a56db; }
.stat-lbl  { font-size:11px; color:#64748b; margin-top:2px; }

.table-card { background:#fff; border:1px solid #e2e8f0; border-radius:12px; overflow:hidden; box-shadow:0 1px 3px rgba(0,0,0,.05); }
.table-wrap { overflow-x:auto; }
table  { width:100%; border-collapse:collapse; font-size:13px; }
th     { background:#f8fafc; padding:10px 14px; text-align:left; font-size:11px; font-weight:700; color:#64748b; text-transform:uppercase; letter-spacing:.04em; border-bottom:2px solid #e2e8f0; white-space:nowrap; }
td     { padding:10px 14px; border-bottom:1px solid #f1f5f9; vertical-align:middle; }
tr:last-child td { border-bottom:none; }
tr:hover td { background:#fafafa; }
.tc    { text-align:center; }
code   { background:#f1f5f9; padding:2px 6px; border-radius:4px; font-size:11px; color:#1a56db; font-family:monospace; }
.badge { display:inline-block; padding:3px 9px; border-radius:99px; font-size:11px; font-weight:600; white-space:nowrap; }
.pagination-wrap { padding:14px 18px; border-top:1px solid #f1f5f9; }

@media print {
    .no-print, nav, aside, .topbar { display:none !important; }
    .print-header { display:flex !important; }
    body { background:#fff; font-size:11px; }
    .table-card { box-shadow:none; border:none; }
    th, td { padding:6px 10px; font-size:11px; }
    .stat-row { display:none; }
    code { background:none; color:inherit; }
}
</style>
@endsection