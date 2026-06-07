<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Cetak Laporan Peminjaman – SIPAS</title>
<style>
  * { box-sizing:border-box; margin:0; padding:0; }
  body { font-family:'Segoe UI', Arial, sans-serif; font-size:11px; color:#1e293b; background:#fff; }

  .header { display:flex; align-items:center; gap:18px; border-bottom:3px solid #1a56db; padding-bottom:14px; margin-bottom:18px; }
  .header-logo { font-size:44px; }
  .header-text h1 { font-size:16px; font-weight:800; text-transform:uppercase; color:#1a56db; letter-spacing:.04em; }
  .header-text h2 { font-size:13px; font-weight:700; color:#1e293b; margin-top:3px; }
  .header-text p  { font-size:10px; color:#64748b; margin-top:3px; line-height:1.6; }
  .header-right   { margin-left:auto; text-align:right; }
  .header-right p { font-size:10px; color:#64748b; line-height:1.8; }

  .filter-info { background:#f8fafc; border:1px solid #e2e8f0; border-radius:6px; padding:8px 14px; margin-bottom:16px; font-size:10px; color:#475569; }
  .filter-info strong { color:#1e293b; }

  .summary { display:flex; gap:14px; margin-bottom:18px; }
  .sum-box  { border:1px solid #e2e8f0; border-radius:8px; padding:10px 16px; flex:1; text-align:center; }
  .sum-num  { font-size:18px; font-weight:800; color:#1a56db; }
  .sum-lbl  { font-size:9px; color:#64748b; margin-top:2px; text-transform:uppercase; letter-spacing:.04em; }

  table  { width:100%; border-collapse:collapse; }
  thead  { background:#1a56db; color:#fff; }
  th     { padding:7px 8px; text-align:left; font-size:9.5px; font-weight:700; text-transform:uppercase; letter-spacing:.03em; white-space:nowrap; }
  td     { padding:6px 8px; border-bottom:1px solid #e2e8f0; font-size:10.5px; vertical-align:top; }
  tbody tr:nth-child(even) td { background:#f8fafc; }
  .tc    { text-align:center; }
  code   { font-family:monospace; font-size:9px; color:#1a56db; }
  .badge { display:inline-block; padding:2px 6px; border-radius:99px; font-size:9px; font-weight:700; white-space:nowrap; }

  .denda-row td { background:#fff7ed !important; }

  .ttd { margin-top:36px; display:flex; justify-content:space-between; }
  .ttd-box { width:200px; text-align:center; }
  .ttd-box p { font-size:10px; color:#475569; margin-bottom:56px; }
  .ttd-box .nama { font-weight:700; color:#1e293b; border-top:1px solid #1e293b; padding-top:4px; }

  .footer { margin-top:28px; border-top:1px solid #e2e8f0; padding-top:10px; display:flex; justify-content:space-between; font-size:9px; color:#94a3b8; }

  @media print {
    @page { size: A4 landscape; margin: 12mm; }
    body  { font-size:9.5px; }
    .no-print { display:none; }
  }
</style>
</head>
<body>

<div class="no-print" style="padding:12px 20px;background:#f1f5f9;border-bottom:1px solid #e2e8f0;display:flex;gap:10px;align-items:center">
    <button onclick="window.print()" style="background:#1a56db;color:#fff;border:none;padding:8px 18px;border-radius:8px;font-size:13px;font-weight:600;cursor:pointer">🖨️ Cetak / Simpan PDF</button>
    <a href="{{ route('laporan.peminjaman') }}" style="font-size:13px;color:#1a56db;font-weight:600;text-decoration:none">← Kembali</a>
</div>

<div style="padding:20px 28px">

<div class="header">
    <div class="header-logo">🏛️</div>
    <div class="header-text">
        <h1>Laporan Peminjaman Aset Desa</h1>
        <h2>{{ $namaInstansi ?? 'Pemerintah Desa' }}</h2>
        <p>{{ $alamatInstansi ?? '' }}</p>
    </div>
    <div class="header-right">
        <p>Dicetak oleh: <strong>{{ auth()->user()->name }}</strong></p>
        <p>Tanggal: <strong>{{ now()->translatedFormat('d F Y') }}</strong></p>
        <p>Pukul: <strong>{{ now()->format('H:i') }} WIB</strong></p>
    </div>
</div>

{{-- FILTER INFO --}}
<div class="filter-info">
    <strong>Periode:</strong>
    {{ request('dari') ? \Carbon\Carbon::parse(request('dari'))->translatedFormat('d F Y') : 'Semua' }}
    s/d
    {{ request('sampai') ? \Carbon\Carbon::parse(request('sampai'))->translatedFormat('d F Y') : 'Sekarang' }}
    @if(request('status')) &nbsp;|&nbsp; <strong>Status:</strong> {{ ucfirst(request('status')) }} @endif
    @if(request('peminjam')) &nbsp;|&nbsp; <strong>Peminjam:</strong> {{ request('peminjam') }} @endif
</div>

{{-- SUMMARY --}}
<div class="summary">
    <div class="sum-box"><div class="sum-num">{{ $peminjaman->count() }}</div><div class="sum-lbl">Total Transaksi</div></div>
    <div class="sum-box"><div class="sum-num" style="color:#d97706">{{ $peminjaman->where('status','dipinjam')->count() }}</div><div class="sum-lbl">Dipinjam</div></div>
    <div class="sum-box"><div class="sum-num" style="color:#059669">{{ $peminjaman->where('status','dikembalikan')->count() }}</div><div class="sum-lbl">Dikembalikan</div></div>
    <div class="sum-box"><div class="sum-num" style="color:#dc2626">{{ $peminjaman->where('status','terlambat')->count() }}</div><div class="sum-lbl">Terlambat</div></div>
    <div class="sum-box">
        <div class="sum-num" style="color:#7c3aed">
            Rp {{ number_format($totalDenda ?? 0, 0, ',', '.') }}
        </div>
        <div class="sum-lbl">Total Denda</div>
    </div>
</div>

{{-- TABEL --}}
<table>
    <thead>
        <tr>
            <th>No</th>
            <th>No. Peminjaman</th>
            <th>Nama Peminjam</th>
            <th>No. HP</th>
            <th>Nama Aset</th>
            <th>Kode Aset</th>
            <th>Tgl Pinjam</th>
            <th>Tgl Kembali Rencana</th>
            <th>Tgl Kembali Aktual</th>
            <th>Status</th>
            <th>Denda (Rp)</th>
            <th>Dicatat Oleh</th>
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
            $hasDenda = $p->pengembalian && $p->pengembalian->denda;
        @endphp
        <tr class="{{ $hasDenda ? 'denda-row' : '' }}">
            <td class="tc">{{ $i + 1 }}</td>
            <td><code>{{ $p->kode_peminjaman }}</code></td>
            <td><strong>{{ $p->peminjam->name }}</strong></td>
            <td style="color:#64748b">{{ $p->peminjam->no_hp ?? '-' }}</td>
            <td><strong>{{ $p->aset->nama_aset }}</strong></td>
            <td><code>{{ $p->aset->kode_aset }}</code></td>
            <td class="tc">{{ \Carbon\Carbon::parse($p->tanggal_pinjam)->format('d/m/Y') }}</td>
            <td class="tc">{{ \Carbon\Carbon::parse($p->tanggal_kembali_rencana)->format('d/m/Y') }}</td>
            <td class="tc">
                {{ $p->pengembalian ? \Carbon\Carbon::parse($p->pengembalian->tanggal_kembali)->format('d/m/Y') : '—' }}
            </td>
            <td><span class="badge" style="background:{{ $st['bg'] }};color:{{ $st['c'] }}">{{ ucfirst($p->status) }}</span></td>
            <td class="tc" style="{{ $hasDenda ? 'color:#dc2626;font-weight:700' : 'color:#94a3b8' }}">
                {{ $hasDenda ? number_format($p->pengembalian->denda, 0, ',', '.') : '—' }}
            </td>
            <td style="color:#64748b">{{ $p->pencatat->name ?? '-' }}</td>
        </tr>
        @empty
        <tr><td colspan="12" style="text-align:center;padding:20px;color:#94a3b8">Tidak ada data</td></tr>
        @endforelse
    </tbody>
    @if(isset($totalDenda) && $totalDenda > 0)
    <tfoot>
        <tr style="background:#f8fafc;font-weight:700">
            <td colspan="10" style="text-align:right;padding:8px 10px;font-size:11px">Total Denda:</td>
            <td style="color:#dc2626;font-weight:800;padding:8px 10px">Rp {{ number_format($totalDenda, 0, ',', '.') }}</td>
            <td></td>
        </tr>
    </tfoot>
    @endif
</table>

{{-- TANDA TANGAN --}}
<div class="ttd">
    <div class="ttd-box">
        <p>Mengetahui,<br>Kepala Desa</p>
        <p class="nama">( __________________________ )</p>
    </div>
    <div class="ttd-box">
        <p>{{ $namaKota ?? 'Desa' }}, {{ now()->translatedFormat('d F Y') }}<br>Pengelola Aset Desa</p>
        <p class="nama">( __________________________ )</p>
    </div>
</div>

<div class="footer">
    <span>SIPAS – Sistem Informasi Peminjaman Aset Desa</span>
    <span>Dicetak: {{ now()->format('d/m/Y H:i') }} WIB oleh {{ auth()->user()->name }}</span>
</div>

</div>
</body>
</html>