@extends('layouts.app')

@section('title', 'Kelola Pengguna')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Kelola Pengguna</h1>
        <p class="page-subtitle">Manajemen akun pengguna sistem SIPAS</p>
    </div>
    <a href="{{ route('pengguna.create') }}" class="btn-primary">
        + Tambah Pengguna
    </a>
</div>

{{-- FLASH --}}
@if(session('success'))
<div class="alert alert-success">✅ {{ session('success') }}</div>
@endif
@if(session('error'))
<div class="alert alert-error">⚠️ {{ session('error') }}</div>
@endif

{{-- FILTER --}}
<div class="filter-card">
    <form method="GET" action="{{ route('pengguna.index') }}" class="filter-form">
        <div class="filter-group">
            <label>Cari</label>
            <input type="text" name="q" placeholder="Nama / email..." value="{{ request('q') }}">
        </div>
        <div class="filter-group">
            <label>Role</label>
            <select name="role">
                <option value="">Semua Role</option>
                <option value="admin"           {{ request('role')=='admin'           ?'selected':'' }}>Admin</option>
                <option value="pengelola_aset"  {{ request('role')=='pengelola_aset'  ?'selected':'' }}>Pengelola Aset</option>
                <option value="peminjam"        {{ request('role')=='peminjam'        ?'selected':'' }}>Peminjam</option>
            </select>
        </div>
        <div class="filter-group">
            <label>Status</label>
            <select name="status">
                <option value="">Semua</option>
                <option value="1" {{ request('status')==='1' ?'selected':'' }}>Aktif</option>
                <option value="0" {{ request('status')==='0' ?'selected':'' }}>Nonaktif</option>
            </select>
        </div>
        <div class="filter-actions">
            <button type="submit" class="btn-filter">Filter</button>
            <a href="{{ route('pengguna.index') }}" class="btn-reset">Reset</a>
        </div>
    </form>
</div>

{{-- TABEL --}}
<div class="table-card">
    <div class="table-info">
        <span>Total: <b>{{ $pengguna->total() }}</b> pengguna</span>
    </div>
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>No. HP</th>
                    <th>Role</th>
                    <th>Status</th>
                    <th>Terdaftar</th>
                    <th class="tc">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($pengguna as $i => $u)
                @php
                    $roleMap = [
                        'admin'          => ['label'=>'Admin',         'bg'=>'#dbeafe','c'=>'#1d4ed8'],
                        'pengelola_aset' => ['label'=>'Pengelola Aset','bg'=>'#d1fae5','c'=>'#065f46'],
                        'peminjam'       => ['label'=>'Peminjam',      'bg'=>'#ede9fe','c'=>'#5b21b6'],
                    ];
                    $r = $roleMap[$u->role] ?? ['label'=>ucfirst($u->role),'bg'=>'#f1f5f9','c'=>'#64748b'];
                @endphp
                <tr>
                    <td class="tc text-muted">{{ $pengguna->firstItem() + $i }}</td>
                    <td>
                        <div class="user-cell">
                            <div class="avatar" style="background:{{ $r['bg'] }};color:{{ $r['c'] }}">
                                {{ strtoupper(substr($u->name,0,1)) }}
                            </div>
                            <div>
                                <b>{{ $u->name }}</b>
                                @if($u->id === auth()->id())
                                    <span class="badge-you">Anda</span>
                                @endif
                            </div>
                        </div>
                    </td>
                    <td style="color:#475569">{{ $u->email }}</td>
                    <td style="color:#475569">{{ $u->no_hp ?? '—' }}</td>
                    <td>
                        <span class="badge" style="background:{{ $r['bg'] }};color:{{ $r['c'] }}">
                            {{ $r['label'] }}
                        </span>
                    </td>
                    <td>
                        @if($u->is_active)
                            <span class="badge" style="background:#d1fae5;color:#065f46">● Aktif</span>
                        @else
                            <span class="badge" style="background:#fee2e2;color:#991b1b">● Nonaktif</span>
                        @endif
                    </td>
                    <td style="color:#94a3b8;font-size:12px">
                        {{ $u->created_at->format('d/m/Y') }}
                    </td>
                    <td class="tc">
                        <div class="action-group">
                            <a href="{{ route('pengguna.edit', $u->id) }}" class="btn-icon btn-edit" title="Edit">✏️</a>
                            @if($u->id !== auth()->id())
                            <form method="POST" action="{{ route('pengguna.destroy', $u->id) }}"
                                  onsubmit="return confirm('Hapus pengguna {{ $u->name }}? Aksi ini tidak bisa dibatalkan.')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-icon btn-delete" title="Hapus">🗑️</button>
                            </form>
                            @else
                            <span class="btn-icon btn-disabled" title="Tidak bisa hapus akun sendiri">🔒</span>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="empty-state">
                        <div>👤</div>
                        <p>Tidak ada pengguna yang sesuai filter</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($pengguna->hasPages())
    <div class="pagination-wrap">
        {{ $pengguna->appends(request()->query())->links() }}
    </div>
    @endif
</div>

<style>
.page-header   { display:flex; justify-content:space-between; align-items:flex-start; margin-bottom:22px; }
.page-title    { font-size:20px; font-weight:800; color:#1e293b; }
.page-subtitle { font-size:13px; color:#64748b; margin-top:4px; }

.btn-primary { background:#1a56db; color:#fff; text-decoration:none; padding:9px 18px; border-radius:8px; font-size:13px; font-weight:600; white-space:nowrap; }
.btn-primary:hover { background:#1e40af; }

.alert { padding:12px 16px; border-radius:10px; margin-bottom:16px; font-size:13px; font-weight:500; }
.alert-success { background:#d1fae5; color:#065f46; border:1px solid #6ee7b7; }
.alert-error   { background:#fee2e2; color:#991b1b; border:1px solid #fca5a5; }

.filter-card  { background:#fff; border:1px solid #e2e8f0; border-radius:12px; padding:16px 20px; margin-bottom:20px; box-shadow:0 1px 3px rgba(0,0,0,.05); }
.filter-form  { display:flex; gap:12px; align-items:flex-end; flex-wrap:wrap; }
.filter-group { display:flex; flex-direction:column; gap:5px; }
.filter-group label  { font-size:11px; font-weight:600; color:#64748b; text-transform:uppercase; letter-spacing:.04em; }
.filter-group select,
.filter-group input  { border:1px solid #e2e8f0; border-radius:8px; padding:7px 12px; font-size:13px; color:#1e293b; background:#fff; min-width:160px; outline:none; }
.filter-group input:focus,
.filter-group select:focus { border-color:#1a56db; box-shadow:0 0 0 3px rgba(26,86,219,.1); }
.filter-actions { display:flex; gap:8px; }
.btn-filter { background:#1a56db; color:#fff; border:none; padding:8px 16px; border-radius:8px; font-size:13px; font-weight:600; cursor:pointer; }
.btn-filter:hover { background:#1e40af; }
.btn-reset  { border:1px solid #e2e8f0; background:#fff; color:#64748b; padding:8px 14px; border-radius:8px; font-size:13px; text-decoration:none; font-weight:500; }
.btn-reset:hover { background:#f8fafc; }

.table-card { background:#fff; border:1px solid #e2e8f0; border-radius:12px; overflow:hidden; box-shadow:0 1px 3px rgba(0,0,0,.05); }
.table-info { padding:12px 18px; border-bottom:1px solid #f1f5f9; font-size:12px; color:#64748b; }
.table-wrap { overflow-x:auto; }
table { width:100%; border-collapse:collapse; font-size:13px; }
th    { background:#f8fafc; padding:10px 14px; text-align:left; font-size:11px; font-weight:700; color:#64748b; text-transform:uppercase; letter-spacing:.04em; border-bottom:2px solid #e2e8f0; white-space:nowrap; }
td    { padding:11px 14px; border-bottom:1px solid #f1f5f9; vertical-align:middle; }
tr:last-child td { border-bottom:none; }
tr:hover td { background:#fafafa; }
.tc   { text-align:center; }
.text-muted { color:#94a3b8; font-size:12px; }
.badge { display:inline-block; padding:3px 9px; border-radius:99px; font-size:11px; font-weight:600; }
.badge-you { background:#fef3c7; color:#92400e; font-size:10px; font-weight:700; padding:2px 7px; border-radius:99px; margin-left:6px; }

.user-cell { display:flex; align-items:center; gap:10px; }
.avatar    { width:34px; height:34px; border-radius:50%; display:flex; align-items:center; justify-content:center; font-size:13px; font-weight:800; flex-shrink:0; }

.action-group { display:flex; gap:6px; justify-content:center; }
.btn-icon    { background:none; border:1px solid #e2e8f0; border-radius:7px; padding:5px 8px; font-size:14px; cursor:pointer; text-decoration:none; display:inline-flex; align-items:center; transition:background .15s; }
.btn-edit:hover   { background:#eff6ff; border-color:#93c5fd; }
.btn-delete:hover { background:#fee2e2; border-color:#fca5a5; }
.btn-disabled     { opacity:.35; cursor:not-allowed; }

.empty-state { text-align:center; padding:40px; color:#94a3b8; font-size:22px; }
.empty-state p { font-size:13px; margin-top:8px; }

.pagination-wrap { padding:14px 18px; border-top:1px solid #f1f5f9; }
</style>
@endsection