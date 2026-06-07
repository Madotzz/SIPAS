@extends('layouts.app')

@section('title', 'Pengaturan Sistem')

@section('content')
    <div class="page-header">
        <div>
            <h1 class="page-title">Pengaturan Sistem</h1>
            <p class="page-subtitle">Konfigurasi umum aplikasi SIPAS</p>
        </div>
    </div>

    {{-- FLASH --}}
    @if (session('success'))
        <div class="alert alert-success">✅ {{ session('success') }}</div>
    @endif
    @if (session('error'))
        <div class="alert alert-error">⚠️ {{ session('error') }}</div>
    @endif

    <form method="POST" action="{{ route('pengaturan.update') }}">
        @csrf

        <div class="settings-grid">

            {{-- ── KOLOM KIRI ── --}}
            <div class="settings-col">

                {{-- Identitas Instansi --}}
                <div class="settings-card">
                    <div class="card-head">🏛️ Identitas Instansi</div>
                    <div class="card-body">

                        <div class="form-group">
                            <label for="nama_instansi">Nama Instansi / Desa <span class="req">*</span></label>
                            <input type="text" id="nama_instansi" name="settings[nama_instansi]"
                                value="{{ old('settings.nama_instansi', $settings['nama_instansi'] ?? '') }}"
                                placeholder="contoh: Desa Parengan"
                                class="@error('settings.nama_instansi') is-error @enderror">
                            @error('settings.nama_instansi')
                                <span class="error-msg">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="alamat_instansi">Alamat Lengkap</label>
                            <textarea id="alamat_instansi" name="settings[alamat_instansi]" rows="3"
                                placeholder="Jl. Raya No. 1, Kec. ..., Kab. ...">{{ old('settings.alamat_instansi', $settings['alamat_instansi'] ?? '') }}</textarea>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="nama_kota">Kota / Kabupaten</label>
                                <input type="text" id="nama_kota" name="settings[nama_kota]"
                                    value="{{ old('settings.nama_kota', $settings['nama_kota'] ?? '') }}"
                                    placeholder="contoh: Makassar">
                            </div>
                            <div class="form-group">
                                <label for="no_telp_instansi">No. Telp / WA</label>
                                <input type="text" id="no_telp_instansi" name="settings[no_telp_instansi]"
                                    value="{{ old('settings.no_telp_instansi', $settings['no_telp_instansi'] ?? '') }}"
                                    placeholder="08xxxxxxxxxx">
                            </div>
                        </div>

                    </div>
                </div>

                {{-- Aturan Peminjaman --}}
                <div class="settings-card">
                    <div class="card-head">📋 Aturan Peminjaman</div>
                    <div class="card-body">

                        <div class="form-row">
                            <div class="form-group">
                                <label for="maks_hari_pinjam">Maks. Durasi Pinjam (hari) <span
                                        class="req">*</span></label>
                                <input type="number" id="maks_hari_pinjam" name="settings[maks_hari_pinjam]"
                                    value="{{ old('settings.maks_hari_pinjam', $settings['maks_hari_pinjam'] ?? 14) }}"
                                    min="1" max="365">
                                <span class="hint-text">Batas maksimum durasi peminjaman per transaksi</span>
                            </div>
                            <div class="form-group">
                                <label for="maks_pinjam_aktif">Maks. Pinjam Aktif per Orang</label>
                                <input type="number" id="maks_pinjam_aktif" name="settings[maks_pinjam_aktif]"
                                    value="{{ old('settings.maks_pinjam_aktif', $settings['maks_pinjam_aktif'] ?? 3) }}"
                                    min="1" max="50">
                                <span class="hint-text">0 = tidak ada batasan</span>
                            </div>
                        </div>

                        <div class="form-group">
                            <label>Wajib Persetujuan Admin</label>
                            <div class="toggle-row">
                                <label class="toggle-switch" x-data>
                                    <input type="hidden" name="settings[perlu_persetujuan]" value="0">
                                    <input type="checkbox" name="settings[perlu_persetujuan]" value="1"
                                        id="perlu_persetujuan"
                                        {{ ($settings['perlu_persetujuan'] ?? '0') == '1' ? 'checked' : '' }}>
                                    <span class="slider"></span>
                                </label>
                                <span class="toggle-label" id="labelPersetujuan">
                                    {{ ($settings['perlu_persetujuan'] ?? '0') == '1' ? 'Aktif — peminjaman butuh persetujuan admin' : 'Nonaktif — peminjaman langsung diproses' }}
                                </span>
                            </div>
                        </div>

                    </div>
                </div>

            </div>

            {{-- ── KOLOM KANAN ── --}}
            <div class="settings-col">

                {{-- Pengaturan Denda --}}
                <div class="settings-card">
                    <div class="card-head">💰 Pengaturan Denda Keterlambatan</div>
                    <div class="card-body">

                        <div class="form-group">
                            <label>Status Denda</label>
                            <div class="toggle-row">
                                <label class="toggle-switch">
                                    <input type="hidden" name="settings[denda_aktif]" value="0">
                                    <input type="checkbox" name="settings[denda_aktif]" value="1" id="dendaAktif"
                                        {{ ($settings['denda_aktif'] ?? '1') == '1' ? 'checked' : '' }}
                                        onchange="toggleDendaFields(this.checked)">
                                    <span class="slider"></span>
                                </label>
                                <span class="toggle-label" id="labelDenda">
                                    {{ ($settings['denda_aktif'] ?? '1') == '1' ? 'Aktif — denda dihitung otomatis' : 'Nonaktif — tidak ada denda' }}
                                </span>
                            </div>
                        </div>

                        <div id="dendaFields"
                            style="{{ ($settings['denda_aktif'] ?? '1') != '1' ? 'opacity:.4;pointer-events:none' : '' }}">
                            <div class="form-row">
                                <div class="form-group">
                                    <label for="denda_per_hari">Denda per Hari (Rp) <span class="req">*</span></label>
                                    <div class="input-prefix">
                                        <span>Rp</span>
                                        <input type="number" id="denda_per_hari" name="settings[denda_per_hari]"
                                            value="{{ old('settings.denda_per_hari', $settings['denda_per_hari'] ?? 5000) }}"
                                            min="0" step="500">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label for="maks_denda">Maks. Total Denda (Rp)</label>
                                    <div class="input-prefix">
                                        <span>Rp</span>
                                        <input type="number" id="maks_denda" name="settings[maks_denda]"
                                            value="{{ old('settings.maks_denda', $settings['maks_denda'] ?? 500000) }}"
                                            min="0" step="1000">
                                    </div>
                                    <span class="hint-text">0 = tidak ada batas maksimum denda</span>
                                </div>
                            </div>

                            <div class="denda-preview" id="dendaPreview">
                                <b>Contoh kalkulasi:</b>
                                Terlambat <span id="previewHari">3</span> hari →
                                <b style="color:#dc2626">Rp <span id="previewTotal">15.000</span></b>
                                <input type="range" min="1" max="30" value="3" id="sliderHari"
                                    oninput="updatePreview()" style="width:100%;margin-top:8px;accent-color:#1a56db">
                            </div>
                        </div>

                    </div>
                </div>

                {{-- Notifikasi --}}
                <div class="settings-card">
                    <div class="card-head">🔔 Notifikasi & Pengingat</div>
                    <div class="card-body">

                        <div class="form-group">
                            <label for="notif_hari_sebelum">Ingatkan Sebelum Jatuh Tempo (hari)</label>
                            <input type="number" id="notif_hari_sebelum" name="settings[notif_hari_sebelum]"
                                value="{{ old('settings.notif_hari_sebelum', $settings['notif_hari_sebelum'] ?? 2) }}"
                                min="0" max="30">
                            <span class="hint-text">0 = matikan pengingat. Notifikasi muncul di dashboard.</span>
                        </div>

                        <div class="form-group" style="margin-top:12px">
                            <label>Tampilkan Peringatan Keterlambatan di Dashboard</label>
                            <div class="toggle-row">
                                <label class="toggle-switch">
                                    <input type="hidden" name="settings[tampil_peringatan]" value="0">
                                    <input type="checkbox" name="settings[tampil_peringatan]" value="1"
                                        {{ ($settings['tampil_peringatan'] ?? '1') == '1' ? 'checked' : '' }}>
                                    <span class="slider"></span>
                                </label>
                                <span class="toggle-label">Tampilkan banner peringatan aset terlambat</span>
                            </div>
                        </div>

                    </div>
                </div>

            </div>
        </div>

        {{-- SUBMIT --}}
        <div class="form-footer">
            <div class="save-hint">Perubahan akan langsung berlaku setelah disimpan.</div>
            <button type="submit" class="btn-submit">💾 Simpan Pengaturan</button>
        </div>

    </form>

    <style>
        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 22px;
        }

        .page-title {
            font-size: 20px;
            font-weight: 800;
            color: #1e293b;
        }

        .page-subtitle {
            font-size: 13px;
            color: #64748b;
            margin-top: 4px;
        }

        .alert {
            padding: 12px 16px;
            border-radius: 10px;
            margin-bottom: 16px;
            font-size: 13px;
            font-weight: 500;
        }

        .alert-success {
            background: #d1fae5;
            color: #065f46;
            border: 1px solid #6ee7b7;
        }

        .alert-error {
            background: #fee2e2;
            color: #991b1b;
            border: 1px solid #fca5a5;
        }

        .settings-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            align-items: start;
        }

        .settings-col {
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        .settings-card {
            background: #fff;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            overflow: hidden;
            box-shadow: 0 1px 3px rgba(0, 0, 0, .06);
        }

        .card-head {
            padding: 14px 20px;
            border-bottom: 1px solid #f1f5f9;
            font-weight: 700;
            font-size: 13px;
            color: #1e293b;
        }

        .card-body {
            padding: 20px;
            display: flex;
            flex-direction: column;
            gap: 16px;
        }

        .form-group {
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .form-group label {
            font-size: 13px;
            font-weight: 600;
            color: #374151;
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 14px;
        }

        .req {
            color: #dc2626;
        }

        .hint-text {
            font-size: 11px;
            color: #94a3b8;
        }

        .form-group input[type=text],
        .form-group input[type=email],
        .form-group input[type=number],
        .form-group textarea,
        .form-group select {
            border: 1px solid #e2e8f0;
            border-radius: 9px;
            padding: 9px 13px;
            font-size: 13px;
            color: #1e293b;
            background: #fff;
            outline: none;
            transition: border-color .15s, box-shadow .15s;
            font-family: inherit;
        }

        .form-group input:focus,
        .form-group textarea:focus {
            border-color: #1a56db;
            box-shadow: 0 0 0 3px rgba(26, 86, 219, .1);
        }

        .form-group textarea {
            resize: vertical;
        }

        .is-error {
            border-color: #dc2626 !important;
        }

        .error-msg {
            font-size: 11px;
            color: #dc2626;
        }

        .input-prefix {
            display: flex;
            align-items: center;
            border: 1px solid #e2e8f0;
            border-radius: 9px;
            overflow: hidden;
        }

        .input-prefix span {
            background: #f8fafc;
            padding: 9px 12px;
            font-size: 13px;
            font-weight: 600;
            color: #64748b;
            border-right: 1px solid #e2e8f0;
            white-space: nowrap;
        }

        .input-prefix input {
            border: none !important;
            border-radius: 0 !important;
            flex: 1;
            box-shadow: none !important;
        }

        .input-prefix:focus-within {
            box-shadow: 0 0 0 3px rgba(26, 86, 219, .1);
            border-color: #1a56db;
        }

        /* toggle switch */
        .toggle-row {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .toggle-switch {
            position: relative;
            display: inline-block;
            width: 44px;
            height: 24px;
            flex-shrink: 0;
            cursor: pointer;
        }

        .toggle-switch input {
            opacity: 0;
            width: 0;
            height: 0;
        }

        .slider {
            position: absolute;
            inset: 0;
            background: #e2e8f0;
            border-radius: 99px;
            transition: .3s;
        }

        .slider::before {
            content: '';
            position: absolute;
            width: 18px;
            height: 18px;
            left: 3px;
            top: 3px;
            background: #fff;
            border-radius: 50%;
            transition: .3s;
            box-shadow: 0 1px 3px rgba(0, 0, 0, .2);
        }

        input:checked+.slider {
            background: #1a56db;
        }

        input:checked+.slider::before {
            transform: translateX(20px);
        }

        .toggle-label {
            font-size: 12px;
            color: #475569;
        }

        /* denda preview */
        .denda-preview {
            background: #fff7ed;
            border: 1px solid #fed7aa;
            border-radius: 9px;
            padding: 12px 14px;
            font-size: 12px;
            color: #92400e;
            line-height: 1.8;
        }

        .form-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 24px;
            background: #fff;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 16px 24px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, .05);
        }

        .save-hint {
            font-size: 12px;
            color: #94a3b8;
        }

        .btn-submit {
            background: #1a56db;
            color: #fff;
            border: none;
            padding: 10px 28px;
            border-radius: 9px;
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
        }

        .btn-submit:hover {
            background: #1e40af;
        }

        @media(max-width:768px) {
            .settings-grid {
                grid-template-columns: 1fr;
            }

            .form-row {
                grid-template-columns: 1fr;
            }
        }
    </style>

    <script>
        function toggleDendaFields(checked) {
            const fields = document.getElementById('dendaFields');
            const label = document.getElementById('labelDenda');
            fields.style.opacity = checked ? '1' : '.4';
            fields.style.pointerEvents = checked ? '' : 'none';
            label.textContent = checked ? 'Aktif — denda dihitung otomatis' : 'Nonaktif — tidak ada denda';
        }

        function updatePreview() {
            const hari = parseInt(document.getElementById('sliderHari').value);
            const perHari = parseInt(document.getElementById('denda_per_hari').value) || 0;
            const maks = parseInt(document.getElementById('maks_denda').value) || 0;
            let total = hari * perHari;
            if (maks > 0 && total > maks) total = maks;
            document.getElementById('previewHari').textContent = hari;
            document.getElementById('previewTotal').textContent = total.toLocaleString('id-ID');
        }

        // update preview saat input denda berubah
        ['denda_per_hari', 'maks_denda'].forEach(id => {
            document.getElementById(id)?.addEventListener('input', updatePreview);
        });

        // label toggle persetujuan
        document.getElementById('perlu_persetujuan')?.addEventListener('change', function() {
            document.getElementById('labelPersetujuan').textContent = this.checked ?
                'Aktif — peminjaman butuh persetujuan admin' :
                'Nonaktif — peminjaman langsung diproses';
        });

        updatePreview();
    </script>
@endsection
