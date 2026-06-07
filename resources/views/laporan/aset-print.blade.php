<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Cetak Laporan Aset – SIPAS</title>
<style>
  * { box-sizing:border-box; margin:0; padding:0; }
  body { font-family:'Segoe UI', Arial, sans-serif; font-size:11px; color:#1e293b; background:#fff; }

  /* HEADER */
  .header { display:flex; align-items:center; gap:18px; border-bottom:3px solid #1a56db; padding-bottom:14px; margin-bottom:18px; }
  .header-logo { font-size:44px; }
  .header-text h1 { font-size:16px; font-weight:800; text-transform:uppercase; color:#1a56db; letter-spacing:.04em; }
  .header-text h2 { font-size:13px; font-weight:700; color:#1e293b; margin-top:3px; }
  .header-text p  { font-size:10px; color:#64748b; margin-top:3px; line-height:1.6; }
  .header-right   { margin-left:auto; text-align:right; }
  .header-right p { font-size:10px; color:#64748b; line-height:1.8; }

  /* FILTER INFO */
  .filter-info { background:#f8fafc; border:1px solid #e2e8f0; border-radius:6px; padding:8px 14px; margin-bottom:16px; font-size:10px; color:#475569; }
  .filter-info strong { color:#1e293b; }

  /* SUMMARY */
  .summary { display:flex; gap:14px; margin-bottom:18px; }
  .sum-box  { border:1px solid #e2e8f0; border-radius:8px; padding:10px 16px; flex:1; text-align:center; }
  .sum-num  { font-size:20px; font-weight:800; color:#1a56db; }
  .sum-lbl  { font-size:9px; color:#64748b; margin-top:2px; text-transform:uppercase; letter-spacing:.04em; }

  /* TABLE */
  table  { width:100%; border-collapse:collapse; }
  thead  { background:#1a56db; color:#fff; }
  th     { padding:7px 10px; text-align:left; font-size:10px; font-weight:700; text-transform:uppercase; letter-spacing:.04em; white-space:nowrap; }
  td     { padding:7px 10px; border-bottom:1px solid #e2e8f0; font-size:11px; vertical-align:top; }
  tbody tr:nth-child(even) td { background:#f8fafc; }
  .tc    { text-align:center; }
  code   { font-family:monospace; font-size:10px; color:#1a56db; }

  .badge { display:inline-block; padding:2px 7px; border-radius:99px; font-size:9px; font-weight:700; }

  /* TANDA TANGAN */
  .ttd { margin-top:36px; display:flex; justify-content:flex-end; }
  .ttd-box { width:220px; text-align:center; }
  .ttd-box p { font-size:10px; color:#475569; margin-bottom:60px; }
  .ttd-box .nama { font-weight:700; color:#1e293b; border-top:1px solid #1e293b; padding-top:4px; }

  /* FOOTER */
  .footer { margin-top:28px; border-top:1px solid #e2e8f0; padding-top:10px; display:flex; justify-content:space-between; font-size:9px; color:#94a3b8; }

  @media print {
    @page { size: A4; margin: 14mm 14mm 14mm 14mm; }
    body  { font-size:10px; }
    .no-print { display:none; }
  }
</style>
</head>
<body>

{{-- TOMBOL CETAK (tidak tercetak) --}}
<div class="no-print" style="padding:12px 20px;background:#f1f5f9;border-bottom:1px solid #e2e8f0;display:flex;gap:10px;align-items:center">
    <button onclick="window.print()" style="background:#1a56db;color:#fff;border:none;padding:8px 18px;border-radius:8px;font-size:13px;font-weight:600;cursor:pointer">🖨️ Cetak / Simpan PDF</button>
    <a href="{{ route('laporan.aset') }}" style="font-size:13px;color:#1a56db;font-weight:600;text-decoration:none">← Kembali</a>
</div>

<div style="padding:20px 28px">

{{-- HEADER --}}
<div class="header">
    <div class="header-logo">🏛️</div>
    <div class="header-text">
        <h1>Laporan Data Aset Desa</h1>
        <h2>{{ $namaInstansi ?? 'Pemerintah Desa' }}</h2>
        <p>{{ $alamatInstansi ?? '' }}</p>
    </div>
    <div class="header-right">
        <p>Dicetak oleh: <strong>{{ auth()->user()->name }}</strong></p>
        <p>Tanggal: <strong>{{ now()->translatedFormat('d F Y') }}</strong></p>
        <p>Pukul: <strong>{{ now()->format('H:i') }} WIB</strong></p>
    </div>
</div>

{{-- FILTER --}}
@if(request()->hasAny(['kategori','kondisi','status']))
<div class="filter-info">
    <strong>Filter aktif:</strong>
    @if(request('kategori')) Kategori ID: {{ request('kategori') }} &nbsp;|&nbsp; @endif
    @if(request('kondisi')) Kondisi: {{ ucfirst(str_replace('_',' ',request('kondisi'))) }} &nbsp;|&nbsp; @endif
    @if(request('status')) Status: {{ ucfirst(request('status')) }} @endif
</div>
@endif

{{-- SUMMARY --}}
<div class="summary">
    <div class="sum-box"><div class="sum-num">{{ $asets->count() }}</div><div class="sum-lbl">Total Aset</div></div>
    <div class="sum-box"><div class="sum-num" style="color:#059669">{{ $asets->where('status','tersedia')->count() }}</div><div class="sum-lbl">Tersedia</div></div>
    <div class="sum-box"><div class="sum-num" style="color:#d97706">{{ $asets->where('status','dipinjam')->count() }}</div><div class="sum-lbl">Dipinjam</div></div>
    <div class="sum-box"><div class="sum-num" style="color:#dc2626">{{ $asets->where('kondisi','rusak_berat')->count() }}</div><div class="sum-lbl">Rusak Berat</div></div>
    <div class="sum-box"><div class="sum-num" style="color:#7c3aed">{{ $asets->where('kondisi','rusak_ringan')->count() }}</div><div class="sum-lbl">Rusak Ringan</div></div>
</div>

{{-- TABEL --}}
<table>
    <thead>
        <tr>
            <th>No</th>
            <th>Kode Aset</th>
            <th>Nama Aset</th>
            <th>Kategori</th>
            <th>Kondisi</th>
            <th>Status</th>
            {{-- <th>Th. Pengadaan</th> --}}
            <th>Keterangan</th>
        </tr>
    </thead>
    <tbody>
        @forelse($asets as $i => $a)
        @php
            $kondisiMap = ['baik'=>['bg'=>'#d1fae5','c'=>'#065f46'],'rusak_ringan'=>['bg'=>'#fef3c7','c'=>'#92400e'],'rusak_berat'=>['bg'=>'#fee2e2','c'=>'#991b1b']];
            $k = $kondisiMap[$a->kondisi] ?? ['bg'=>'#f1f5f9','c'=>'#64748b'];
            $stMap = ['tersedia'=>['bg'=>'#d1fae5','c'=>'#065f46'],'dipinjam'=>['bg'=>'#fef3c7','c'=>'#92400e'],'perbaikan'=>['bg'=>'#fee2e2','c'=>'#991b1b']];
            $s = $stMap[$a->status] ?? ['bg'=>'#f1f5f9','c'=>'#64748b'];
        @endphp
        <tr>
            <td class="tc">{{ $i + 1 }}</td>
            <td><code>{{ $a->kode_aset }}</code></td>
            <td><strong>{{ $a->nama_aset }}</strong></td>
            <td>{{ $a->kategori->nama ?? '-' }}</td>
            <td><span class="badge" style="background:{{ $k['bg'] }};color:{{ $k['c'] }}">{{ ucfirst(str_replace('_',' ',$a->kondisi)) }}</span></td>
            <td><span class="badge" style="background:{{ $s['bg'] }};color:{{ $s['c'] }}">{{ ucfirst($a->status) }}</span></td>
            {{-- <td class="tc">{{ $a->tahun_pengadaan ?? '-' }}</td> --}}
            <td style="color:#64748b">{{ $a->keterangan ?? '-' }}</td>
        </tr>
        @empty
        <tr><td colspan="8" style="text-align:center;padding:20px;color:#94a3b8">Tidak ada data</td></tr>
        @endforelse
    </tbody>
</table>

{{-- TANDA TANGAN --}}
<div class="ttd">
    <div class="ttd-box">
        <p>{{ $namaKota ?? 'Desa' }}, {{ now()->translatedFormat('d F Y') }}</p>
        <p>Kepala Desa / Pengelola Aset</p>
        <p class="nama">( __________________________ )</p>
    </div>
</div>

{{-- FOOTER --}}
<div class="footer">
    <span>SIPAS – Sistem Informasi Peminjaman Aset Desa</span>
    <span>Dicetak: {{ now()->format('d/m/Y H:i') }} WIB oleh {{ auth()->user()->name }}</span>
</div>

</div>{{-- /padding --}}
</body>
</html>