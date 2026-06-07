@extends('layouts.app')

@section('title', 'Laporan')

@section('content')
<div class="page-header">
    <h1 class="page-title">Laporan</h1>
    <p class="page-subtitle">Pilih jenis laporan yang ingin dicetak atau diekspor</p>
</div>

<div class="report-grid">

    {{-- Laporan Aset --}}
    <a href="{{ route('laporan.aset') }}" class="report-card">
        <div class="report-icon" style="background:#eff6ff;color:#1a56db">
            <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10"/>
            </svg>
        </div>
        <div class="report-info">
            <h3>Laporan Data Aset</h3>
            <p>Daftar seluruh aset desa beserta kondisi, kategori, dan status ketersediaan</p>
        </div>
        <div class="report-arrow">→</div>
    </a>

    {{-- Laporan Peminjaman --}}
    <a href="{{ route('laporan.peminjaman') }}" class="report-card">
        <div class="report-icon" style="background:#f0fdf4;color:#059669">
            <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/>
            </svg>
        </div>
        <div class="report-info">
            <h3>Laporan Peminjaman</h3>
            <p>Riwayat peminjaman aset beserta status pengembalian, denda, dan filter periode waktu</p>
        </div>
        <div class="report-arrow">→</div>
    </a>

</div>

<style>
.page-header { margin-bottom: 28px; }
.page-title  { font-size: 22px; font-weight: 800; color: #1e293b; }
.page-subtitle { font-size: 13px; color: #64748b; margin-top: 4px; }

.report-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(340px, 1fr));
    gap: 20px;
}

.report-card {
    display: flex;
    align-items: center;
    gap: 20px;
    background: #fff;
    border: 1px solid #e2e8f0;
    border-radius: 14px;
    padding: 24px 22px;
    text-decoration: none;
    color: inherit;
    box-shadow: 0 1px 3px rgba(0,0,0,.06);
    transition: box-shadow .2s, transform .15s, border-color .2s;
}
.report-card:hover {
    box-shadow: 0 6px 20px rgba(26,86,219,.12);
    border-color: #93c5fd;
    transform: translateY(-2px);
}

.report-icon {
    width: 64px;
    height: 64px;
    border-radius: 14px;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}

.report-info { flex: 1; }
.report-info h3 { font-size: 15px; font-weight: 700; color: #1e293b; margin-bottom: 5px; }
.report-info p  { font-size: 12px; color: #64748b; line-height: 1.6; }

.report-arrow {
    font-size: 20px;
    color: #94a3b8;
    transition: color .2s, transform .2s;
}
.report-card:hover .report-arrow {
    color: #1a56db;
    transform: translateX(4px);
}
</style>
@endsection