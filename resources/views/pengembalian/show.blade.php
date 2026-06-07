@extends('layouts.app')

@section('title', 'Detail Pengembalian')

@section('content')
    <div class="page-header">
        <div>
            <h1 class="page-title">Detail Pengembalian</h1>
            <p class="page-sub">{{ $pengembalian->peminjaman->kode_peminjaman }}</p>
        </div>
        <a href="{{ route('pengembalian.index') }}" class="btn btn-outline">← Kembali</a>
    </div>

    <div class="detail-grid">

        <div class="flex-col-gap">

            <div class="card">
                <div class="card-header"><span class="card-title">📦 Informasi Pengembalian</span></div>
                <div class="card-body">
                    <div class="detail-rows">
                        <div class="detail-row">
                            <span class="detail-label">Tanggal Kembali</span>
                            <span class="detail-value">{{ \Carbon\Carbon::parse($pengembalian->tanggal_kembali)->format('d M Y') }}</span>
                        </div>
                        <div class="detail-row">
                            <span class="detail-label">Kondisi Saat Kembali</span>
                            <span class="detail-value">
                                <span class="badge badge-{{ $pengembalian->kondisi_kembali === 'baik' ? 'success' : ($pengembalian->kondisi_kembali === 'rusak_ringan' ? 'warning' : 'danger') }}">
                                    {{ ucwords(str_replace('_', ' ', $pengembalian->kondisi_kembali)) }}
                                </span>
                            </span>
                        </div>
                        <div class="detail-row">
                            <span class="detail-label">Denda</span>
                            <span class="detail-value">
                                @if ($pengembalian->denda)
                                    <span style="color:var(--danger); font-weight:700;">Rp {{ number_format($pengembalian->denda, 0, ',', '.') }}</span>
                                @else
                                    <span style="color:var(--success)">Tidak ada denda</span>
                                @endif
                            </span>
                        </div>
                        <div class="detail-row">
                            <span class="detail-label">Dicatat oleh</span>
                            <span class="detail-value">{{ $pengembalian->pencatat->name ?? '—' }}</span>
                        </div>
                        @if ($pengembalian->keterangan)
                            <div class="detail-row">
                                <span class="detail-label">Keterangan</span>
                                <span class="detail-value">{{ $pengembalian->keterangan }}</span>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-header"><span class="card-title">🏛️ Aset yang Dikembalikan</span></div>
                <div class="card-body">
                    <div class="aset-preview">
                        <div class="aset-icon-lg">📦</div>
                        <div>
                            <div class="aset-name">{{ $pengembalian->peminjaman->aset->nama_aset }}</div>
                            <div class="aset-meta">{{ $pengembalian->peminjaman->aset->kode_aset }}</div>
                        </div>
                    </div>
                    <div class="detail-rows mt-3">
                        <div class="detail-row">
                            <span class="detail-label">Kondisi Saat Ini</span>
                            <span class="detail-value">
                                <span class="badge badge-{{ $pengembalian->peminjaman->aset->kondisi === 'baik' ? 'success' : ($pengembalian->peminjaman->aset->kondisi === 'rusak_ringan' ? 'warning' : 'danger') }}">
                                    {{ ucwords(str_replace('_', ' ', $pengembalian->peminjaman->aset->kondisi)) }}
                                </span>
                            </span>
                        </div>
                    </div>
                </div>
            </div>

        </div>

        <div class="flex-col-gap">

            <div class="card">
                <div class="card-header"><span class="card-title">📋 Peminjaman Terkait</span></div>
                <div class="card-body">
                    <div class="detail-rows">
                        <div class="detail-row">
                            <span class="detail-label">Kode Peminjaman</span>
                            <span class="detail-value">
                                <a href="{{ route('peminjaman.show', $pengembalian->peminjaman_id) }}" class="link-blue">
                                    {{ $pengembalian->peminjaman->kode_peminjaman }}
                                </a>
                            </span>
                        </div>
                        <div class="detail-row">
                            <span class="detail-label">Peminjam</span>
                            <span class="detail-value">{{ $pengembalian->peminjaman->peminjam->name }}</span>
                        </div>
                        <div class="detail-row">
                            <span class="detail-label">Tanggal Pinjam</span>
                            <span class="detail-value">{{ \Carbon\Carbon::parse($pengembalian->peminjaman->tanggal_pinjam)->format('d M Y') }}</span>
                        </div>
                        <div class="detail-row">
                            <span class="detail-label">Batas Rencana Kembali</span>
                            <span class="detail-value">{{ \Carbon\Carbon::parse($pengembalian->peminjaman->tanggal_rencana_kembali)->format('d M Y') }}</span>
                        </div>
                        
                        <div class="detail-row">
                            <span class="detail-label">Status Keterlambatan</span>
                            <span class="detail-value">
                                @if ($pengembalian->hari_terlambat)
                                    <span style="color:var(--danger)">Terlambat {{ $pengembalian->hari_terlambat }} hari</span>
                                @else
                                    <span style="color:var(--success)">Tepat waktu / Lebih awal</span>
                                @endif
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            @if ($pengembalian->denda)
                <div class="card card-denda">
                    <div class="card-body text-center" style="padding:32px;">
                        <div style="font-size:36px;margin-bottom:8px">⚠️</div>
                        <div style="font-size:13px;color:#64748b;margin-bottom:4px">Total Denda Keterlambatan</div>
                        <div style="font-size:30px;font-weight:800;color:var(--danger);font-family:monospace">
                            Rp {{ number_format($pengembalian->denda, 0, ',', '.') }}
                        </div>
                        <div style="font-size:12px;color:#94a3b8;margin-top:8px">{{ $pengembalian->hari_terlambat }} hari keterlambatan</div>
                    </div>
                </div>
            @endif

        </div>

    </div>

    <style>
        .detail-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; align-items: start; margin-top:20px; }
        .flex-col-gap { display: flex; flex-direction: column; gap: 20px; }
        .detail-rows { display: flex; flex-direction: column; gap: 0; }
        .detail-row { display: flex; justify-content: space-between; align-items: flex-start; padding: 10px 0; border-bottom: 1px solid #f1f5f9; gap: 16px; }
        .detail-row:last-child { border-bottom: none; }
        .detail-label { font-size: 13px; color: var(--text-muted); flex-shrink: 0; min-width: 140px; }
        .detail-value { font-size: 13px; font-weight: 600; color: var(--text); text-align: right; }
        .aset-preview { display: flex; align-items: center; gap: 14px; padding: 12px; background: #f8fafc; border-radius: 10px; border:1px solid var(--border); }
        .aset-icon-lg { font-size: 28px; width: 50px; height: 50px; display: flex; align-items: center; justify-content: center; background: rgba(26, 86, 219, 0.1); border-radius: 12px; }
        .aset-name { font-size: 15px; font-weight: 700; color: var(--text); }
        .aset-meta { font-size: 12px; color: var(--text-muted); margin-top: 2px; }
        .card-denda { border: 1px solid #fca5a5; background: #fef2f2; }
        .link-blue { color: var(--primary); text-decoration: none; font-weight: 600; }
        .link-blue:hover { text-decoration: underline; }
        .mt-3 { margin-top: 16px; }
        @media (max-width: 768px) { .detail-grid { grid-template-columns: 1fr; } }
    </style>
@endsection