@extends('layouts.app')

@section('title', 'Laporan Aset')
@section('page-title', 'Laporan Data Aset')

@section('content')
    <div class="card">
        <div class="card-header">
            <a href="{{ route('laporan.index') }}" class="btn btn-outline">← Kembali</a>
            <span class="card-title">Daftar Keseluruhan Aset</span>
            <a href="{{ route('laporan.aset', ['print' => true]) }}" target="_blank" class="btn btn-outline">
                <svg viewBox="0 0 24 24" fill="currentColor">
                    <path
                        d="M19 8H5c-1.66 0-3 1.34-3 3v6h4v4h12v-4h4v-6c0-1.66-1.34-3-3-3zm-3 11H8v-5h8v5zm3-7c-.55 0-1-.45-1-1s.45-1 1-1 1 .45 1 1-.45 1-1 1zm-1-9H6v4h12V3z" />
                </svg>
                Cetak Laporan
            </a>
        </div>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Kode Aset</th>
                        <th>Nama Aset</th>
                        <th>Kategori</th>
                        <th>Kondisi</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($asets as $index => $aset)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td style="font-weight: 500;">{{ $aset->kode_aset }}</td>
                            <td>{{ $aset->nama_aset }}</td>
                            <td>{{ $aset->kategori->nama ?? '-' }}</td>
                            <td>{{ ucfirst(str_replace('_', ' ', $aset->kondisi)) }}</td>
                            <td>
                                <span class="badge {{ $aset->status == 'tersedia' ? 'badge-success' : 'badge-danger' }}">
                                    {{ ucfirst($aset->status) }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="empty-state">
                                <svg viewBox="0 0 24 24" fill="currentColor">
                                    <path
                                        d="M19 3H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm-7 9h-2V7h2v5zm0 4h-2v-2h2v2z" />
                                </svg>
                                <div>Data aset belum tersedia.</div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
