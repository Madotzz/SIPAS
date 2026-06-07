@extends('layouts.app')

@section('content')
<div class="dashboard-wrapper">
    <div class="welcome-banner glass-effect animate-fade-up">
        <div class="welcome-content">
            <span class="greeting-time">Panel Kontrol Utama</span>
            <h1 class="aesthetic-name">Halo, {{ auth()->user()->name ?? 'Admin' }} 👋</h1>
            <p class="greeting-sub">Kelola sirkulasi inventaris, pantau keterlambatan pengembalian, dan kelola aset desa dalam satu dasbor terpadu.</p>
        </div>
    </div>

    <div class="stats-grid animate-fade-up delay-1">
        <div class="stat-card glass-effect hover-animate">
            <div class="stat-icon icon-blue">
                <svg viewBox="0 0 24 24" fill="currentColor"><path d="M20 6h-2.18c.07-.44.18-.88.18-1.33C18 2.55 16.45 1 14.58 1c-1.24 0-2.18.69-2.99 1.48L12 3.06l-.59-.58C10.77 1.69 9.83 1 8.59 1 6.72 1 5.17 2.55 5.17 4.67c0 .45.11.89.18 1.33H3v14h18V6z"/></svg>
            </div>
            <div class="stat-info">
                <div class="stat-label">Total Aset</div>
                <div class="stat-value">{{ $totalAset }}</div>
            </div>
        </div>

        <div class="stat-card glass-effect hover-animate">
            <div class="stat-icon icon-green">
                <svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/></svg>
            </div>
            <div class="stat-info">
                <div class="stat-label">Aset Tersedia</div>
                <div class="stat-value">{{ $asetTersedia }}</div>
            </div>
        </div>

        <div class="stat-card glass-effect hover-animate">
            <div class="stat-icon icon-yellow">
                <svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 5V1L7 6l5 5V7c3.31 0 6 2.69 6 6s-2.69 6-6 6-6-2.69-6-6H4c0 4.42 3.58 8 8 8s8-3.58 8-8-3.58-8-8-8z"/></svg>
            </div>
            <div class="stat-info">
                <div class="stat-label">Sedang Dipinjam</div>
                <div class="stat-value">{{ $asetDipinjam }}</div>
            </div>
        </div>

        <div class="stat-card glass-effect hover-animate">
            <div class="stat-icon icon-purple">
                <svg viewBox="0 0 24 24" fill="currentColor"><path d="M19 3H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2z"/></svg>
            </div>
            <div class="stat-info">
                <div class="stat-label">Total Peminjaman</div>
                <div class="stat-value">{{ $totalPeminjaman }}</div>
            </div>
        </div>

        <div class="stat-card glass-effect hover-animate">
            <div class="stat-icon icon-teal">
                <svg viewBox="0 0 24 24" fill="currentColor"><path d="M11.99 2C6.47 2 2 6.48 2 12s4.47 10 9.99 10C17.52 22 22 17.52 22 12S17.52 2 11.99 2zM12 20c-4.42 0-8-3.58-8-8s3.58-8 8-8 8 3.58 8 8-3.58 8-8 8zm.5-13H11v6l5.25 3.15.75-1.23-4.5-2.67V7z"/></svg>
            </div>
            <div class="stat-info">
                <div class="stat-label">Peminjaman Aktif</div>
                <div class="stat-value">{{ $peminjamanAktif }}</div>
            </div>
        </div>

        <div class="stat-card glass-effect hover-animate">
            <div class="stat-icon icon-red">
                <svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 15h-2v-2h2v2zm0-4h-2V7h2v6z"/></svg>
            </div>
            <div class="stat-info">
                <div class="stat-label">Terlambat</div>
                <div class="stat-value">{{ $peminjamanTerlambat }}</div>
            </div>
        </div>
    </div>

    <div class="middle-grid animate-fade-up delay-2">
        <div class="card glass-effect">
            <div class="card-header">
                <span class="card-title">📊 Peminjaman 6 Bulan Terakhir</span>
            </div>
            <div class="card-body">
                <div class="chart-container">
                    @php 
                        $maxVal = max(array_merge([1], array_column($grafikData, 'total'))); 
                    @endphp
                    
                    @foreach($grafikData as $d)
                    <div class="chart-bar-wrap">
                        <div class="chart-bar-bg">
                            <div class="chart-bar-fill" style="height:{{ max(4, ($d['total']/$maxVal)*100) }}%; min-height:4px; opacity:{{ $d === end($grafikData) ? 1 : 0.65 }}"></div>
                        </div>
                        <div class="chart-value">{{ $d['total'] }}</div>
                        <div class="chart-label">{{ $d['bulan'] }}</div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>

        <div class="card glass-effect">
            <div class="card-header">
                <span class="card-title">Aksi Cepat Admin</span>
            </div>
            <div class="card-body action-buttons">
                <a href="{{ route('peminjaman.create') }}" class="btn btn-primary-modern">
                    <svg viewBox="0 0 24 24" fill="currentColor" width="20"><path d="M19 13h-6v6h-2v-6H5v-2h6V5h2v6h6v2z"/></svg>
                    Catat Peminjaman Baru
                </a>
                <a href="{{ route('pengembalian.create') }}" class="btn btn-success-modern">
                    <svg viewBox="0 0 24 24" fill="currentColor" width="20"><path d="M12 5V1L7 6l5 5V7c3.31 0 6 2.69 6 6s-2.69 6-6 6-6-2.69-6-6H4c0 4.42 3.58 8 8 8s8-3.58 8-8-3.58-8-8-8z"/></svg>
                    Proses Pengembalian
                </a>
                <a href="{{ route('aset.create') }}" class="btn btn-outline-modern">
                    <svg viewBox="0 0 24 24" fill="currentColor" width="20"><path d="M19 13h-6v6h-2v-6H5v-2h6V5h2v6h6v2z"/></svg>
                    Tambah Aset Baru
                </a>
                <a href="{{ route('laporan.peminjaman') }}" class="btn btn-outline-modern">
                    <svg viewBox="0 0 24 24" fill="currentColor" width="20"><path d="M19 3H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm-5 14H7v-2h7v2zm3-4H7v-2h10v2zm0-4H7V7h10v2z"/></svg>
                    Lihat Laporan Sesi
                </a>
            </div>
        </div>
    </div>

    <div class="card glass-effect animate-fade-up delay-3">
        <div class="card-header">
            <span class="card-title">📋 Log Peminjaman Terbaru</span>
            <a href="{{ route('peminjaman.index') }}" class="btn-ghost">Lihat Semua &rarr;</a>
        </div>
        <div class="table-wrap">
            <table class="modern-table">
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Peminjam</th>
                        <th>Aset</th>
                        <th>Tgl Pinjam</th>
                        <th>Rencana Kembali</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($peminjamanTerbaru as $p)
                    <tr class="table-row-animate">
                        <td><a href="{{ route('peminjaman.show', $p) }}" class="text-link">{{ $p->kode_peminjaman }}</a></td>
                        <td><span class="fw-medium">{{ $p->peminjam->name }}</span></td>
                        <td>{{ $p->aset->nama_aset }}</td>
                        <td>{{ \Carbon\Carbon::parse($p->tanggal_pinjam)->format('d M Y') }}</td>
                        <td>{{ \Carbon\Carbon::parse($p->tanggal_rencana_kembali)->format('d M Y') }}</td>
                        <td>
                            @if($p->status === 'aktif')
                                @if(\Carbon\Carbon::parse($p->tanggal_rencana_kembali)->isPast())
                                    <span class="badge badge-danger-soft pulse-animation">Terlambat</span>
                                @else
                                    <span class="badge badge-info-soft">Aktif</span>
                                @endif
                            @elseif($p->status === 'dikembalikan')
                                <span class="badge badge-success-soft">Dikembalikan</span>
                            @else
                                <span class="badge badge-gray-soft">{{ ucfirst($p->status) }}</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="empty-state">Belum ada data peminjaman sirkulasi saat ini.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    /* Global Variables & Tokens Ala Web Desa Modern */
    :root {
        --color-primary: #10B981; /* Emerald Green */
        --color-primary-hover: #059669;
        --color-success: #34D399;
        --color-bg: #F3F4F6;
        --color-card: #FFFFFF;
        --text-dark: #1F2937;
        --text-gray: #6B7280;
        --border-color: #E5E7EB;
        --radius-lg: 16px;
        --radius-md: 12px;
        --shadow-soft: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -1px rgba(0, 0, 0, 0.03);
        --shadow-hover: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
    }

    /* Core Layout Configurations */
    .dashboard-wrapper {
        display: flex;
        flex-direction: column;
        gap: 24px;
        padding: 16px 0;
    }

    .glass-effect {
        background: var(--color-card);
        border: 1px solid var(--border-color);
        border-radius: var(--radius-lg);
        box-shadow: var(--shadow-soft);
    }

    /* --- ANIMATIONS ENGINE --- */
    @keyframes fadeUp {
        from { opacity: 0; transform: translateY(18px); }
        to { opacity: 1; transform: translateY(0); }
    }

    @keyframes pulse {
        0% { box-shadow: 0 0 0 0 rgba(220, 38, 38, 0.4); }
        70% { box-shadow: 0 0 0 6px rgba(220, 38, 38, 0); }
        100% { box-shadow: 0 0 0 0 rgba(220, 38, 38, 0); }
    }

    .animate-fade-up {
        animation: fadeUp 0.6s cubic-bezier(0.16, 1, 0.3, 1) forwards;
        opacity: 0;
    }

    .delay-1 { animation-delay: 0.08s; }
    .delay-2 { animation-delay: 0.16s; }
    .delay-3 { animation-delay: 0.24s; }

    .hover-animate {
        transition: transform 0.3s cubic-bezier(0.16, 1, 0.3, 1), box-shadow 0.3s ease;
    }
    
    .hover-animate:hover {
        transform: translateY(-4px);
        box-shadow: var(--shadow-hover);
    }

    .table-row-animate {
        transition: background-color 0.2s ease;
    }
    
    .table-row-animate:hover {
        background-color: #F9FAFB !important;
    }

    .pulse-animation {
        animation: pulse 2s infinite;
    }

    /* --- WELCOME BANNER STYLE --- */
    .welcome-banner {
        background: url('https://www.transparenttextures.com/patterns/cubes.png'), linear-gradient(135deg, #ffffff 0%, #f0fdf4 100%);
        border: 1px solid rgba(16, 185, 129, 0.15);
        padding: 32px 40px;
        position: relative;
    }

    .welcome-banner::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 5px;
        height: 100%;
        background: linear-gradient(to bottom, var(--color-primary), #0D9488);
        border-radius: 6px 0 0 6px;
    }

    .greeting-time {
        font-size: 12px;
        font-weight: 600;
        color: var(--text-gray);
        text-transform: uppercase;
        letter-spacing: 1.5px;
        display: block;
        margin-bottom: 4px;
    }

    .aesthetic-name {
        font-size: 30px;
        font-weight: 800;
        margin: 0 0 6px 0;
        background: linear-gradient(45deg, #059669, #0D9488);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        letter-spacing: -0.5px;
    }

    .greeting-sub {
        font-size: 14px;
        color: var(--text-gray);
        margin: 0;
    }

    /* --- STATS GRID ENGINE --- */
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
        gap: 20px;
    }

    .stat-card {
        padding: 20px;
        display: flex;
        align-items: center;
        gap: 16px;
    }

    .stat-icon {
        width: 46px;
        height: 46px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .stat-icon svg { width: 22px; height: 22px; }
    .icon-blue { background: #DBEAFE; color: #2563EB; }
    .icon-green { background: #D1FAE5; color: #059669; }
    .icon-yellow { background: #FEF3C7; color: #D97706; }
    .icon-purple { background: #EDE9FE; color: #7C3AED; }
    .icon-teal { background: #CCFBF1; color: #0D9488; }
    .icon-red { background: #FEE2E2; color: #DC2626; }

    .stat-info { display: flex; flex-direction: column; }
    .stat-label { font-size: 13px; color: var(--text-gray); font-weight: 500; }
    .stat-value { font-size: 24px; font-weight: 700; color: var(--text-dark); }

    /* --- MIDDLE CONTENT CONFIG --- */
    .middle-grid {
        display: grid;
        grid-template-columns: 2fr 1fr;
        gap: 24px;
    }

    .card-header {
        padding: 18px 24px;
        border-bottom: 1px solid var(--border-color);
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .card-title { font-size: 15px; font-weight: 600; color: var(--text-dark); }
    .card-body { padding: 24px; }

    /* Modern Simple Custom Chart Bar */
    .chart-container {
        display: flex;
        align-items: flex-end;
        gap: 12px;
        height: 180px;
    }

    .chart-bar-wrap {
        flex: 1;
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 6px;
        height: 100%;
    }

    .chart-bar-bg {
        flex: 1;
        width: 100%;
        background: #F3F4F6;
        border-radius: 6px 6px 0 0;
        display: flex;
        align-items: flex-end;
    }

    .chart-bar-fill {
        width: 100%;
        background: var(--color-primary);
        border-radius: 6px 6px 0 0;
        transition: height 0.6s cubic-bezier(0.16, 1, 0.3, 1);
    }

    .chart-value { font-size: 11px; font-weight: 600; }
    .chart-label { font-size: 11px; color: var(--text-gray); }

    /* --- MODERN COMPONENT STRINGS --- */
    .action-buttons { display: flex; flex-direction: column; gap: 12px; }
    
    .btn {
        display: flex;
        align-items: center;
        gap: 8px;
        padding: 11px 16px;
        border-radius: var(--radius-md);
        font-weight: 500;
        font-size: 14px;
        text-decoration: none;
        transition: all 0.2s ease;
        justify-content: center;
    }

    .btn-primary-modern { background: var(--color-primary); color: white; border: none; }
    .btn-primary-modern:hover { background: var(--color-primary-hover); transform: translateY(-2px); }
    
    .btn-success-modern { background: #0D9488; color: white; border: none; }
    .btn-success-modern:hover { background: #0F766E; transform: translateY(-2px); }

    .btn-outline-modern { background: transparent; color: var(--text-dark); border: 1px solid var(--border-color); }
    .btn-outline-modern:hover { background: #F9FAFB; border-color: #D1D5DB; }

    .btn-ghost { color: var(--color-primary); text-decoration: none; font-weight: 600; font-size: 14px; }
    .btn-ghost:hover { text-decoration: underline; }

    /* Data Table Engine */
    .table-wrap { width: 100%; overflow-x: auto; }
    .modern-table { width: 100%; border-collapse: collapse; text-align: left; }
    
    .modern-table th {
        background: #F9FAFB;
        padding: 14px 24px;
        font-size: 12px;
        font-weight: 600;
        color: var(--text-gray);
        text-transform: uppercase;
        letter-spacing: 0.05em;
    }

    .modern-table td { padding: 15px 24px; border-bottom: 1px solid var(--border-color); font-size: 14px; }
    .text-link { color: var(--color-primary); font-weight: 600; text-decoration: none; }
    .text-link:hover { text-decoration: underline; }
    .fw-medium { font-weight: 500; }

    /* Badges Setup */
    .badge { padding: 5px 12px; border-radius: 999px; font-size: 12px; font-weight: 500; display: inline-block; }
    .badge-info-soft { background: #DBEAFE; color: #1D4ED8; }
    .badge-success-soft { background: #D1FAE5; color: #047857; }
    .badge-danger-soft { background: #FEE2E2; color: #B91C1C; }
    .badge-gray-soft { background: #F3F4F6; color: #374151; }

    .empty-state { text-align: center; padding: 32px; color: var(--text-gray); font-style: italic; }

    /* Media Responsive Layout */
    @media(max-width: 992px){
        .middle-grid { grid-template-columns: 1fr !important; }
    }
</style>
@endpush