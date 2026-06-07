@extends('layouts.app')
@section('title', 'Catat Peminjaman')
@section('page-title', 'Catat Peminjaman')

@section('content')
    <div class="page-header">
        <div>
            <h1 class="page-title">Catat Peminjaman Baru</h1>
            <p class="text-muted text-sm mt-1">Isi form untuk mencatat transaksi peminjaman</p>
        </div>
        <a href="{{ auth()->user()->role === 'peminjam' ? route('dashboard') : route('peminjaman.index') }}" class="btn btn-outline">← Kembali</a>
    </div>

    <div class="card" style="max-width:680px">
        <div class="card-body">
            <form method="POST" action="{{ route('peminjaman.store') }}">
                @csrf

                <div class="form-group" @if(auth()->user()->role === 'peminjam') style="display:none;" @endif>
                    <label>Peminjam <span style="color:red">*</span></label>
                    <select name="user_id" class="{{ $errors->has('user_id') ? 'is-invalid' : '' }}">
                        <option value="">-- Pilih Peminjam --</option>
                        @foreach ($peminjam as $u)
                            <option value="{{ $u->id }}" {{ (old('user_id') == $u->id || auth()->user()->id == $u->id) ? 'selected' : '' }}>
                                {{ $u->name }} {{ $u->no_hp ? '(' . $u->no_hp . ')' : '' }}
                            </option>
                        @endforeach
                    </select>
                    @error('user_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Aset yang Dipinjam <span style="color:red">*</span></label>
                    <select name="aset_id" class="{{ $errors->has('aset_id') ? 'is-invalid' : '' }}">
                        <option value="">-- Pilih Aset --</option>
                        @foreach ($aset as $a)
                            <option value="{{ $a->id }}" {{ old('aset_id') == $a->id ? 'selected' : '' }}>
                                [{{ $a->kode_aset }}] {{ $a->nama_aset }} – {{ $a->lokasi }}
                            </option>
                        @endforeach
                    </select>
                    @error('aset_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                    @if ($aset->isEmpty())
                        <p style="color:var(--warning);font-size:12px;margin-top:4px">⚠ Tidak ada aset yang tersedia saat ini.</p>
                    @endif
                </div>

                <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px">
                    <div class="form-group">
                        <label>Tanggal Pinjam <span style="color:red">*</span></label>
                        <input type="date" name="tanggal_pinjam" id="tanggal_pinjam" 
                            value="{{ old('tanggal_pinjam', date('Y-m-d')) }}"
                            min="{{ date('Y-m-d') }}"
                            class="{{ $errors->has('tanggal_pinjam') ? 'is-invalid' : '' }}"
                            onchange="cekTanggalPinjam(this)">
                        @error('tanggal_pinjam')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label>Rencana Kembali <span style="color:red">*</span></label>
                        <input type="date" name="tanggal_rencana_kembali" value="{{ old('tanggal_rencana_kembali') }}"
                            class="{{ $errors->has('tanggal_rencana_kembali') ? 'is-invalid' : '' }}">
                        @error('tanggal_rencana_kembali')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="form-group">
                    <label>Keperluan <span style="color:red">*</span></label>
                    <textarea name="keperluan" rows="3" placeholder="Jelaskan keperluan peminjaman..."
                        class="{{ $errors->has('keperluan') ? 'is-invalid' : '' }}">{{ old('keperluan') }}</textarea>
                    @error('keperluan')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Catatan Tambahan</label>
                    <textarea name="catatan" rows="2" placeholder="Catatan opsional...">{{ old('catatan') }}</textarea>
                </div>

                <div style="display:flex;gap:10px;justify-content:flex-end">
                    <a href="{{ auth()->user()->role === 'peminjam' ? route('dashboard') : route('peminjaman.index') }}" class="btn btn-outline">Batal</a>
                    <button type="submit" class="btn btn-primary" {{ $aset->isEmpty() ? 'disabled' : '' }}>
                        Simpan Peminjaman
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function cekTanggalPinjam(input) {
            let selectedDate = new Date(input.value);
            let today = new Date();
            today.setHours(0,0,0,0);

            if(selectedDate < today) {
                alert("⚠ Peringatan: Tanggal pinjam tidak boleh hari sebelumnya! Silakan pilih hari ini atau setelahnya.");
                input.value = "{{ date('Y-m-d') }}";
            }
        }
    </script>
@endsection