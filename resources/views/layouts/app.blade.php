<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'SIPAS') – {{ \App\Models\Pengaturan::getValue('nama_desa', 'Desa') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        [x-cloak] { display: none !important; }

        :root {
            --primary: #1a56db;
            --primary-dark: #1241b0;
            --primary-light: #e8f0fe;
            --sidebar-w: 240px;
            --topbar-h: 56px;
            --text: #111827;
            --text-muted: #6b7280;
            --border: #e5e7eb;
            --bg: #f9fafb;
            --white: #ffffff;
            --success: #059669;
            --danger: #dc2626;
            --warning: #d97706;
            --info: #0284c7;
            --radius: 8px;
            --shadow: 0 1px 3px rgba(0,0,0,.08);
        }

        body {
            font-family: 'Inter', sans-serif;
            font-size: 14px;
            color: var(--text);
            background: var(--bg);
            display: flex;
            min-height: 100vh;
            overflow-x: hidden;
        }

        /* ===== SIDEBAR ===== */
        .sidebar {
            width: var(--sidebar-w);
            background: var(--white);
            border-right: 1px solid var(--border);
            display: flex;
            flex-direction: column;
            position: fixed;
            top: 0; left: 0; bottom: 0;
            z-index: 100;
            /* Transisi yang lebih smooth untuk kesan fresh */
            transition: transform .3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .sidebar.closed {
            transform: translateX(-100%);
        }

        .sidebar-brand {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 0 20px;
            height: var(--topbar-h);
            border-bottom: 1px solid var(--border);
            text-decoration: none;
        }

        .brand-icon {
            width: 32px; height: 32px;
            background: var(--primary);
            border-radius: 8px;
            display: flex; align-items: center; justify-content: center;
        }

        .brand-icon svg { width: 18px; height: 18px; fill: white; }

        .brand-text { font-weight: 700; font-size: 15px; color: var(--text); }
        .brand-sub { font-size: 10px; color: var(--text-muted); font-weight: 400; }

        .sidebar-nav { flex: 1; overflow-y: auto; padding: 12px 0; }

        .nav-label {
            font-size: 10px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: .08em;
            color: var(--text-muted);
            padding: 12px 20px 4px;
        }

        .nav-item {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 9px 20px;
            color: var(--text-muted);
            text-decoration: none;
            border-radius: 0;
            transition: all .15s;
            font-weight: 500;
            position: relative;
        }

        .nav-item:hover { background: var(--bg); color: var(--text); }

        .nav-item.active {
            background: var(--primary-light);
            color: var(--primary);
        }

        .nav-item.active::before {
            content: '';
            position: absolute;
            left: 0; top: 4px; bottom: 4px;
            width: 3px;
            background: var(--primary);
            border-radius: 0 3px 3px 0;
        }

        .nav-item svg { width: 16px; height: 16px; flex-shrink: 0; }

        .sidebar-footer {
            border-top: 1px solid var(--border);
            padding: 16px 20px;
        }

        .user-info { display: flex; align-items: center; gap: 10px; }

        .user-avatar {
            width: 32px; height: 32px;
            background: var(--primary-light);
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            font-weight: 700;
            font-size: 12px;
            color: var(--primary);
            flex-shrink: 0;
        }

        .user-name { font-weight: 600; font-size: 13px; line-height: 1.2; }
        .user-role { font-size: 11px; color: var(--text-muted); }

        .logout-btn {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-top: 10px;
            padding: 7px 10px;
            width: 100%;
            background: none;
            border: 1px solid var(--border);
            border-radius: var(--radius);
            color: var(--danger);
            font-size: 13px;
            font-weight: 500;
            cursor: pointer;
            text-decoration: none;
            transition: background .15s;
        }
        .logout-btn:hover { background: #fef2f2; }

        /* ===== MAIN ===== */
        .main-wrapper {
            margin-left: var(--sidebar-w);
            flex: 1;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
            transition: margin-left .3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .main-wrapper.expanded {
            margin-left: 0;
        }

        .topbar {
            height: var(--topbar-h);
            background: var(--white);
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            padding: 0 24px;
            gap: 12px;
            position: sticky;
            top: 0;
            z-index: 50;
        }

        .topbar-title { font-weight: 600; font-size: 15px; }
        .topbar-spacer { flex: 1; }

        .hamburger {
            display: flex; /* Selalu tampil agar bisa ditutup-buka di desktop */
            background: none;
            border: none;
            cursor: pointer;
            padding: 6px;
            margin-left: -8px;
            border-radius: 6px;
            color: var(--text-muted);
            transition: all .2s;
        }
        
        .hamburger:hover {
            background: var(--bg);
            color: var(--primary);
        }

        .page-content { padding: 24px; flex: 1; }

        /* ===== CARDS, STATS, TABLES, BADGES, BUTTONS DLL TETAP SAMA ===== */
        .card { background: var(--white); border: 1px solid var(--border); border-radius: var(--radius); box-shadow: var(--shadow); }
        .card-header { display: flex; align-items: center; justify-content: space-between; padding: 16px 20px; border-bottom: 1px solid var(--border); gap: 12px; flex-wrap: wrap; }
        .card-title { font-weight: 600; font-size: 15px; }
        .card-body { padding: 20px; }
        .stats-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(180px, 1fr)); gap: 16px; margin-bottom: 24px; }
        .stat-card { background: var(--white); border: 1px solid var(--border); border-radius: var(--radius); padding: 18px 20px; display: flex; align-items: flex-start; gap: 14px; }
        .stat-icon { width: 40px; height: 40px; border-radius: 10px; display: flex; align-items: center; justify-content: center; flex-shrink: 0; }
        .stat-icon svg { width: 20px; height: 20px; }
        .stat-value { font-size: 24px; font-weight: 700; line-height: 1; }
        .stat-label { font-size: 12px; color: var(--text-muted); margin-top: 3px; }
        .icon-blue { background: #dbeafe; color: #1d4ed8; }
        .icon-green { background: #d1fae5; color: #059669; }
        .icon-yellow { background: #fef3c7; color: #d97706; }
        .icon-red { background: #fee2e2; color: #dc2626; }
        .icon-purple { background: #ede9fe; color: #7c3aed; }
        .icon-teal { background: #ccfbf1; color: #0d9488; }
        .table-wrap { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; }
        th { font-size: 11px; font-weight: 600; text-transform: uppercase; letter-spacing: .05em; color: var(--text-muted); padding: 10px 16px; text-align: left; border-bottom: 1px solid var(--border); white-space: nowrap; }
        td { padding: 12px 16px; border-bottom: 1px solid var(--border); vertical-align: middle; }
        tr:last-child td { border-bottom: none; }
        tr:hover td { background: var(--bg); }
        .badge { display: inline-flex; align-items: center; padding: 2px 9px; border-radius: 999px; font-size: 11px; font-weight: 600; white-space: nowrap; }
        .badge-success { background: #d1fae5; color: #065f46; }
        .badge-danger { background: #fee2e2; color: #991b1b; }
        .badge-warning { background: #fef3c7; color: #92400e; }
        .badge-info { background: #dbeafe; color: #1e40af; }
        .badge-gray { background: #f3f4f6; color: #374151; }
        .badge-purple { background: #ede9fe; color: #5b21b6; }
        .btn { display: inline-flex; align-items: center; gap: 6px; padding: 7px 14px; border-radius: var(--radius); font-size: 13px; font-weight: 500; cursor: pointer; text-decoration: none; border: 1px solid transparent; transition: all .15s; white-space: nowrap; }
        .btn svg { width: 14px; height: 14px; }
        .btn-primary { background: var(--primary); color: white; }
        .btn-primary:hover { background: var(--primary-dark); }
        .btn-outline { background: white; border-color: var(--border); color: var(--text); }
        .btn-outline:hover { background: var(--bg); }
        .btn-danger { background: var(--danger); color: white; }
        .btn-danger:hover { background: #b91c1c; }
        .btn-success { background: var(--success); color: white; }
        .btn-success:hover { background: #047857; }
        .btn-sm { padding: 5px 10px; font-size: 12px; }
        .btn-icon { padding: 6px; }
        .form-group { margin-bottom: 16px; }
        label { display: block; font-weight: 500; font-size: 13px; margin-bottom: 5px; }
        input[type="text"], input[type="email"], input[type="password"], input[type="date"], input[type="number"], select, textarea { width: 100%; padding: 8px 12px; border: 1px solid var(--border); border-radius: var(--radius); font-size: 13px; color: var(--text); background: white; transition: border-color .15s, box-shadow .15s; font-family: inherit; }
        input:focus, select:focus, textarea:focus { outline: none; border-color: var(--primary); box-shadow: 0 0 0 3px rgba(26,86,219,.1); }
        .invalid-feedback { color: var(--danger); font-size: 12px; margin-top: 4px; }
        .is-invalid { border-color: var(--danger) !important; }
        .alert { display: flex; align-items: flex-start; gap: 10px; padding: 12px 16px; border-radius: var(--radius); margin-bottom: 16px; font-size: 13px; }
        .alert svg { width: 16px; height: 16px; flex-shrink: 0; margin-top: 1px; }
        .alert-success { background: #d1fae5; color: #065f46; border: 1px solid #a7f3d0; }
        .alert-error { background: #fee2e2; color: #991b1b; border: 1px solid #fca5a5; }
        .pagination-wrap { padding: 14px 20px; border-top: 1px solid var(--border); }
        .pagination-wrap nav { display: flex; align-items: center; justify-content: space-between; gap: 8px; flex-wrap: wrap; }
        .pagination { display: flex; gap: 4px; }
        .pagination a, .pagination span { min-width: 32px; height: 32px; display: flex; align-items: center; justify-content: center; border-radius: 6px; font-size: 13px; text-decoration: none; color: var(--text); border: 1px solid var(--border); padding: 0 6px; }
        .pagination .active { background: var(--primary); color: white; border-color: var(--primary); }
        .pagination .disabled { color: var(--text-muted); pointer-events: none; }
        .page-header { display: flex; align-items: center; justify-content: space-between; margin-bottom: 20px; gap: 12px; flex-wrap: wrap; }
        .page-title { font-size: 20px; font-weight: 700; }
        .text-muted { color: var(--text-muted); }
        .text-sm { font-size: 12px; }
        .mt-1 { margin-top: 4px; }
        .mt-2 { margin-top: 8px; }
        .mt-4 { margin-top: 16px; }
        .flex { display: flex; }
        .items-center { align-items: center; }
        .gap-2 { gap: 8px; }
        .gap-3 { gap: 12px; }
        .empty-state { text-align: center; padding: 40px 20px; color: var(--text-muted); }
        .empty-state svg { width: 40px; height: 40px; margin: 0 auto 12px; opacity: .4; }

        /* ===== RESPONSIVE ===== */
        @media (max-width: 768px) {
            .sidebar { transform: translateX(-100%); }
            .sidebar.mobile-open { 
                transform: translateX(0); 
                box-shadow: 4px 0 20px rgba(0,0,0,.15); 
            }
            .main-wrapper { margin-left: 0 !important; }
            .page-content { padding: 16px; }
            .stats-grid { grid-template-columns: repeat(2, 1fr); }
        }
    </style>
    @stack('styles')
</head>

<!-- Inisialisasi logika deteksi mobile vs desktop pada Alpine -->
<body x-data="{
        sidebarOpen: window.innerWidth > 768,
        isMobile: window.innerWidth <= 768
    }"
    @resize.window="
        isMobile = window.innerWidth <= 768;
        if (isMobile) { sidebarOpen = false; } 
        else { sidebarOpen = true; }
    ">

<!-- Overlay Gelap (Hanya tampil di tampilan Mobile) -->
<div x-show="isMobile && sidebarOpen" @click="sidebarOpen=false"
     style="position:fixed;inset:0;background:rgba(0,0,0,.4);z-index:99"
     x-transition.opacity x-cloak></div>

<!-- Binding Class Sidebar menyesuaikan status -->
<aside class="sidebar" :class="{ 'closed': !sidebarOpen && !isMobile, 'mobile-open': sidebarOpen && isMobile }">
    <a href="{{ route('dashboard') }}" class="sidebar-brand">
        <div class="nav-logo">🏛️</div>
        <div>
            <div class="brand-text">SIPAS</div>
            <div class="brand-sub">{{ \App\Models\Pengaturan::getValue('nama_desa', 'Manajemen Aset Desa') }}</div>
        </div>
    </a>

    <nav class="sidebar-nav">
        <div class="nav-label">Utama</div>

        <a href="{{ route('dashboard') }}" class="nav-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <svg viewBox="0 0 24 24" fill="currentColor"><path d="M3 13h8V3H3v10zm0 8h8v-6H3v6zm10 0h8V11h-8v10zm0-18v6h8V3h-8z"/></svg>
            Dashboard
        </a>

        @if(!auth()->user()->isPeminjam())
        <div class="nav-label">Aset</div>

        <a href="{{ route('aset.index') }}" class="nav-item {{ request()->routeIs('aset.*') ? 'active' : '' }}">
            <svg viewBox="0 0 24 24" fill="currentColor"><path d="M20 6h-2.18c.07-.44.18-.88.18-1.33C18 2.55 16.45 1 14.58 1c-1.24 0-2.18.69-2.99 1.48L12 3.06l-.59-.58C10.77 1.69 9.83 1 8.59 1 6.72 1 5.17 2.55 5.17 4.67c0 .45.11.89.18 1.33H3v14h18V6zm-5.42-3.42c.78 0 1.42.64 1.42 1.42s-.64 1.42-1.42 1.42-1.42-.64-1.42-1.42.64-1.42 1.42-1.42zM8.59 4.25c.78 0 1.42.64 1.42 1.42s-.64 1.42-1.42 1.42-1.42-.64-1.42-1.42.64-1.42 1.42-1.42zM12 18H5V8h7v10zm7 0h-7V8h7v10z"/></svg>
            Data Aset
        </a>

        <a href="{{ route('kategori.index') }}" class="nav-item {{ request()->routeIs('kategori.*') ? 'active' : '' }}">
            <svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 2l-5.5 9h11L12 2zm0 3.84L13.93 9h-3.87L12 5.84zM17.5 13c-2.49 0-4.5 2.01-4.5 4.5S15.01 22 17.5 22s4.5-2.01 4.5-4.5S19.99 13 17.5 13zm0 7c-1.38 0-2.5-1.12-2.5-2.5S16.12 15 17.5 15s2.5 1.12 2.5 2.5S18.88 20 17.5 20zM3 21.5h8v-8H3v8zm2-6h4v4H5v-4z"/></svg>
            Kategori Aset
        </a>

        <div class="nav-label">Transaksi</div>

        <a href="{{ route('peminjaman.index') }}" class="nav-item {{ request()->routeIs('peminjaman.*') ? 'active' : '' }}">
            <svg viewBox="0 0 24 24" fill="currentColor"><path d="M19 3H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm-7 14l-5-5 1.41-1.41L12 14.17l7.59-7.59L21 8l-9 9z"/></svg>
            Peminjaman
        </a>

        <a href="{{ route('pengembalian.index') }}" class="nav-item {{ request()->routeIs('pengembalian.*') ? 'active' : '' }}">
            <svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 5V1L7 6l5 5V7c3.31 0 6 2.69 6 6s-2.69 6-6 6-6-2.69-6-6H4c0 4.42 3.58 8 8 8s8-3.58 8-8-3.58-8-8-8z"/></svg>
            Pengembalian
        </a>

        <div class="nav-label">Laporan</div>

        <a href="{{ route('laporan.index') }}" class="nav-item {{ request()->routeIs('laporan.*') ? 'active' : '' }}">
            <svg viewBox="0 0 24 24" fill="currentColor"><path d="M19 3H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm-5 14H7v-2h7v2zm3-4H7v-2h10v2zm0-4H7V7h10v2z"/></svg>
            Laporan
        </a>

        @if(auth()->user()->isAdmin())
        <div class="nav-label">Manajemen</div>

        <a href="{{ route('pengguna.index') }}" class="nav-item {{ request()->routeIs('pengguna.*') ? 'active' : '' }}">
            <svg viewBox="0 0 24 24" fill="currentColor"><path d="M16 11c1.66 0 2.99-1.34 2.99-3S17.66 5 16 5c-1.66 0-3 1.34-3 3s1.34 3 3 3zm-8 0c1.66 0 2.99-1.34 2.99-3S9.66 5 8 5C6.34 5 5 6.34 5 8s1.34 3 3 3zm0 2c-2.33 0-7 1.17-7 3.5V19h14v-2.5c0-2.33-4.67-3.5-7-3.5zm8 0c-.29 0-.62.02-.97.05 1.16.84 1.97 1.97 1.97 3.45V19h6v-2.5c0-2.33-4.67-3.5-7-3.5z"/></svg>
            Pengguna
        </a>

        <a href="{{ route('pengaturan.index') }}" class="nav-item {{ request()->routeIs('pengaturan.*') ? 'active' : '' }}">
            <svg viewBox="0 0 24 24" fill="currentColor"><path d="M19.14,12.94c0.04-0.3,0.06-0.61,0.06-0.94c0-0.32-0.02-0.64-0.07-0.94l2.03-1.58c0.18-0.14,0.23-0.41,0.12-0.61 l-1.92-3.32c-0.12-0.22-0.37-0.29-0.59-0.22l-2.39,0.96c-0.5-0.38-1.03-0.7-1.62-0.94L14.4,2.81c-0.04-0.24-0.24-0.41-0.48-0.41 h-3.84c-0.24,0-0.43,0.17-0.47,0.41L9.25,5.35C8.66,5.59,8.12,5.92,7.63,6.29L5.24,5.33c-0.22-0.08-0.47,0-0.59,0.22L2.74,8.87 C2.62,9.08,2.66,9.34,2.86,9.48l2.03,1.58C4.84,11.36,4.8,11.69,4.8,12s0.02,0.64,0.07,0.94l-2.03,1.58 c-0.18,0.14-0.23,0.41-0.12,0.61l1.92,3.32c0.12,0.22,0.37,0.29,0.59,0.22l2.39-0.96c0.5,0.38,1.03,0.7,1.62,0.94l0.36,2.54 c0.05,0.24,0.24,0.41,0.48,0.41h3.84c0.24,0,0.44-0.17,0.47-0.41l0.36-2.54c0.59-0.24,1.13-0.56,1.62-0.94l2.39,0.96 c0.22,0.08,0.47,0,0.59-0.22l1.92-3.32c0.12-0.22,0.07-0.47-0.12-0.61L19.14,12.94z M12,15.6c-1.98,0-3.6-1.62-3.6-3.6 s1.62-3.6,3.6-3.6s3.6,1.62,3.6,3.6S13.98,15.6,12,15.6z"/></svg>
            Pengaturan
        </a>
        @endif

        @else
        {{-- Menu khusus peminjam --}}
        <div class="nav-label">Aset & Transaksi</div>
        
        <a href="{{ route('aset.index') }}" class="nav-item {{ request()->routeIs('aset.*') ? 'active' : '' }}">
            <svg viewBox="0 0 24 24" fill="currentColor"><path d="M20 6h-2.18c.07-.44.18-.88.18-1.33C18 2.55 16.45 1 14.58 1c-1.24 0-2.18.69-2.99 1.48L12 3.06l-.59-.58C10.77 1.69 9.83 1 8.59 1 6.72 1 5.17 2.55 5.17 4.67c0 .45.11.89.18 1.33H3v14h18V6z"/></svg>
            Daftar Aset
        </a>

        <a href="{{ route('peminjaman.create') }}" class="nav-item {{ request()->routeIs('peminjaman.create') ? 'active' : '' }}">
            <svg viewBox="0 0 24 24" fill="currentColor"><path d="M19 3H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm-7 14l-5-5 1.41-1.41L12 14.17l7.59-7.59L21 8l-9 9z"/></svg>
            Ajukan Peminjaman
        </a>
        @endif
    </nav>

    <div class="sidebar-footer">
        <div class="user-info">
            <div class="user-avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</div>
            <div>
                <div class="user-name">{{ auth()->user()->name }}</div>
                <div class="user-role">{{ auth()->user()->label_role }}</div>
            </div>
        </div>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="logout-btn">
                <svg viewBox="0 0 24 24" fill="currentColor" width="14" height="14"><path d="M17 7l-1.41 1.41L18.17 11H8v2h10.17l-2.58 2.58L17 17l5-5zM4 5h8V3H4c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h8v-2H4V5z"/></svg>
                Keluar
            </button>
        </form>
    </div>
</aside>

<!-- Binding Class Wrapper Content menyesuaikan status -->
<div class="main-wrapper" :class="{ 'expanded': !sidebarOpen }">
    <header class="topbar">
        <button class="hamburger" @click="sidebarOpen = !sidebarOpen">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor"><path d="M3 18h18v-2H3v2zm0-5h18v-2H3v2zm0-7v2h18V6H3z"/></svg>
        </button>
        <span class="topbar-spacer"></span>
        {{-- <span class="text-sm text-muted">{{ date('d M Y') }}</span> --}}
    </header>

    <main class="page-content">
        @if(session('success'))
        <div class="alert alert-success">
            <svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/></svg>
            {{ session('success') }}
        </div>
        @endif

        @if(session('error'))
        <div class="alert alert-error">
            <svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 15h-2v-2h2v2zm0-4h-2V7h2v6z"/></svg>
            {{ session('error') }}
        </div>
        @endif

        @yield('content')
    </main>
</div>

@stack('scripts')
</body>
</html>