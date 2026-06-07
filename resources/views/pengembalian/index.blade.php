@extends('layouts.app')

@section('title', 'Daftar Pengembalian')

@section('content')
    <div class="page-header" style="display:flex; justify-content:space-between; align-items:center;">
        <div>
            <h1 class="page-title">Pengembalian Aset</h1>
            <p class="page-sub">Daftar seluruh proses pengembalian aset desa</p>
        </div>
        <a href="{{ route('pengembalian.create') }}" class="btn btn-primary">+ Catat Pengembalian</a>
    </div>

    <div class="card mb-4" style="margin-bottom:20px;">
        <div class="card-body">
            <form method="GET" action="{{ route('pengembalian.index') }}"
                style="display:flex; gap:12px; align-items:center;">
                <input type="text" name="search" class="form-input" placeholder="Cari nama peminjam / kode..."
                    value="{{ request('search') }}"
                    style="flex:1; padding:8px 12px; border:1px solid var(--border); border-radius:var(--radius);">

                <button type="submit" class="btn btn-primary">Cari</button>
                @if (request('search'))
                    <a href="{{ route('pengembalian.index') }}" class="btn btn-outline">Reset</a>
                @endif
            </form>
        </div>
    </div>

    <div class="card">
        <div class="card-body p-0">
            @if ($pengembalian->isEmpty())
                <div class="empty-state" style="padding:40px; text-align:center; color:var(--text-muted);">
                    <div style="font-size:40px; margin-bottom:12px; opacity:0.5;">📭</div>
                    <p>Belum ada data pengembalian.</p>
                </div>
            @else
                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Kode Peminjaman</th>
                                <th>Peminjam</th>
                                <th>Aset</th>
                                <th>Tgl Kembali</th>
                                <th>Kondisi Kembali</th>
                                <th>Denda</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($pengembalian as $i => $pg)
                            {{-- @dd($pg)s --}}
                                <tr>
                                    <td class="text-muted">{{ $pengembalian->firstItem() + $i }}</td>
                                    <td><strong style="color:var(--primary)">{{ $pg->peminjaman->kode_peminjaman }}</strong>
                                    </td>
                                    <td>{{ $pg->peminjaman->peminjam->name }}</td>
                                    <td>{{ $pg->peminjaman->aset->nama_aset }}</td>
                                    <td>{{ \Carbon\Carbon::parse($pg->tanggal_kembali)->format('d M Y') }}</td>
                                    <td>
                                        <span
                                            class="badge badge-{{ $pg->kondisi_kembali === 'baik' ? 'success' : ($pg->kondisi_kembali === 'rusak_ringan' ? 'warning' : 'danger') }}">
                                            {{ ucwords(str_replace('_', ' ', $pg->kondisi_kembali)) }}
                                        </span>
                                    </td>
                                    <td>
                                        @if ($pg->denda)
                                            <span style="color:var(--danger); font-weight:700;">Rp
                                                {{ number_format($pg->denda, 0, ',', '.') }}</span>
                                        @else
                                            <span style="color:var(--success); font-weight:600;">Rp 0</span>
                                        @endif
                                    </td>
                                    <td>
                                        <a href="{{ route('pengembalian.show', $pg->id) }}"
                                            class="btn btn-outline btn-sm">Detail</a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div style="padding:16px; border-top:1px solid var(--border);">
                    {{ $pengembalian->withQueryString()->links() }}
                </div>
            @endif
        </div>
    </div>
@endsection
