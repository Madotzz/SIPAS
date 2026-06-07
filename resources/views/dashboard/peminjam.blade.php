@extends('layouts.app')


@section('content')
<!-- Banner Ucapan Selamat Datang (Dengan Animasi) -->
<div class="welcome-banner glass-effect animate-fade-up">
    <div class="welcome-content">
        <span class="greeting-time">Selamat datang,</span>
        <!-- Nama User akan muncul dinamis di sini -->
        <h1 class="aesthetic-name">{{ auth()->user()->name ?? 'Pengguna' }} 👋</h1>
        <p class="greeting-sub">Pantau status, jadwal pengembalian, dan riwayat peminjaman asetmu dengan mudah di sini.</p>
    </div>
</div>

<!-- Grid Statistik Peminjam -->
<div class="stats-grid animate-fade-up delay-1" style="grid-template-columns:repeat(2,1fr); max-width:500px; margin-bottom: 24px;">
    <div class="stat-card glass-effect hover-animate">
        <div class="stat-icon icon-yellow">
            <svg viewBox="0 0 24 24" fill="currentColor"><path d="M11.99 2C6.47 2 2 6.48 2 12s4.47 10 9.99 10C17.52 22 22 17.52 22 12S17.52 2 11.99 2z"/></svg>
        </div>
        <div class="stat-info">
            <div class="stat-label">Sedang Dipinjam</div>
            <div class="stat-value">{{ $aktif }}</div>
        </div>
    </div>
    <div class="stat-card glass-effect hover-animate">
        <div class="stat-icon icon-green">
            <svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/></svg>
        </div>
        <div class="stat-info">
            <div class="stat-label">Selesai</div>
            <div class="stat-value">{{ $selesai }}</div>
        </div>
    </div>
</div>

<!-- Tabel Riwayat -->
<div class="card glass-effect animate-fade-up delay-2">
    <div class="card-header">
        <span class="card-title">🕰️ Riwayat Peminjaman Saya</span>
    </div>
    <div class="table-wrap">
        <table class="modern-table">
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Aset</th>
                    <th>Tgl Pinjam</th>
                    <th>Rencana Kembali</th>
                    <th>Tgl Kembali</th>
                    <th>Denda</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($peminjamanSaya as $p)
                <tr class="table-row-animate">
                    <td><span class="text-link">{{ $p->kode_peminjaman }}</span></td>
                    <td class="fw-medium">{{ $p->aset->nama_aset }}</td>
                    <td>{{ $p->tanggal_pinjam->format('d M Y') }}</td>
                    <td>{{ $p->tanggal_rencana_kembali->format('d M Y') }}</td>
                    <td>
                        @if($p->pengembalian)
                            {{ $p->pengembalian->tanggal_kembali->format('d M Y') }}
                        @else
                            <span style="color: var(--text-gray)">-</span>
                        @endif
                    </td>
                    <td>
                        @if($p->pengembalian && $p->pengembalian->denda)
                            <span class="text-danger fw-medium">Rp {{ number_format($p->pengembalian->denda,0,',','.') }}</span>
                        @else
                            <span style="color: var(--text-gray)">-</span>
                        @endif
                    </td>
                    <td>
                        @if($p->status === 'aktif')
                            @if($p->tanggal_rencana_kembali < today())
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
                    <td colspan="7">
                        <div class="empty-state animate-fade-up delay-3">
                            <svg viewBox="0 0 24 24" fill="currentColor" width="48" style="opacity: 0.5; margin-bottom: 12px;"><path d="M19 3H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm-5 14H7v-2h7v2zm3-4H7v-2h10v2zm0-4H7V7h10v2z"/></svg>
                            <p>Belum ada riwayat peminjaman.</p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

@push('styles')
<style>
    /* Pastikan kamu menyertakan style dasar dari index.blade.php sebelumnya di sini */
    
    /* --- ANIMASI TIPIS --- */
    @keyframes fadeUp {
        from { opacity: 0; transform: translateY(20px); }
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

    .delay-1 { animation-delay: 0.1s; }
    .delay-2 { animation-delay: 0.2s; }
    .delay-3 { animation-delay: 0.3s; }

    .hover-animate {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    
    .hover-animate:hover {
        transform: translateY(-4px);
        box-shadow: var(--shadow-hover);
    }

    .table-row-animate {
        transition: background-color 0.2s ease, transform 0.2s ease;
    }
    
    .table-row-animate:hover {
        background-color: #F9FAFB !important;
        transform: scale(1.002);
    }

    .pulse-animation {
        animation: pulse 2s infinite;
    }

    /* --- ESTETIKA WELCOME BANNER --- */
    .welcome-banner {
        background: url('https://www.transparenttextures.com/patterns/cubes.png'), linear-gradient(135deg, #ffffff 0%, #f0fdf4 100%);
        border: 1px solid rgba(16, 185, 129, 0.2);
        padding: 32px 40px;
        border-radius: var(--radius-lg);
        margin-bottom: 32px;
        position: relative;
        overflow: hidden;
    }

    /* Dekorasi aksen hijau di pojok banner */
    .welcome-banner::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 6px;
        height: 100%;
        background: linear-gradient(to bottom, var(--color-primary), var(--color-teal, #0D9488));
        border-radius: 6px 0 0 6px;
    }

    .greeting-time {
        font-size: 13px;
        font-weight: 600;
        color: var(--text-gray);
        text-transform: uppercase;
        letter-spacing: 1.5px;
        display: block;
        margin-bottom: 4px;
    }

    .aesthetic-name {
        font-size: 32px;
        font-weight: 800;
        margin: 0 0 8px 0;
        /* Efek teks gradasi */
        background: linear-gradient(45deg, #059669, #0D9488);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        letter-spacing: -0.5px;
    }

    .greeting-sub {
        font-size: 15px;
        color: var(--text-gray);
        margin: 0;
        line-height: 1.5;
    }

    .text-danger { color: #DC2626; }
</style>
@endpush