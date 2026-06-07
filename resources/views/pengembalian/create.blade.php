@extends('layouts.app')

@section('title', 'Proses Pengembalian')

@section('content')
    <div class="page-header">
        <div>
            <h1 class="page-title">Proses Pengembalian</h1>
            <p class="page-sub">Catat pengembalian aset dan hitung denda keterlambatan</p>
        </div>
        <a href="{{ route('pengembalian.index') }}" class="btn btn-outline">← Kembali</a>
    </div>

    <div class="grid-pengembalian" x-data="pengembalianForm()" x-init="init()">

        <div>
            <form method="POST" action="{{ route('pengembalian.store') }}" id="formPengembalian">
                @csrf

                <div class="card mb-4">
                    <div class="card-head" style="padding:16px; border-bottom:1px solid var(--border); font-weight:600;">📋 Pilih Peminjaman</div>
                    <div class="card-body" style="padding:16px;">
                        @error('peminjaman_id')
                            <div class="alert alert-error mb-3">{{ $message }}</div>
                        @enderror

                        <label class="form-label" style="display:block; margin-bottom:8px;">Kode Peminjaman Aktif *</label>
                        <select name="peminjaman_id" class="form-select" required x-model="selectedId" @change="loadData()" style="width:100%; padding:8px; border:1px solid var(--border); border-radius:var(--radius);">
                            <option value="">— Pilih Peminjaman —</option>
                            @foreach ($peminjamanAktif as $p)
                                <option value="{{ $p->id }}" data-aset="{{ $p->aset->nama_aset }}"
                                    data-peminjam="{{ $p->peminjam->name }}" data-tanggal-pinjam="{{ $p->tanggal_pinjam }}"
                                    data-tanggal-kembali="{{ $p->tanggal_rencana_kembali }}"
                                    data-denda-per-hari="{{ $dendaPerHari }}"
                                    {{ old('peminjaman_id') == $p->id ? 'selected' : '' }}>
                                    {{ $p->kode_peminjaman }} — {{ $p->aset->nama_aset }} ({{ $p->peminjam->name }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="card mb-4" x-show="selectedId" x-transition style="display:none; margin-top:16px;">
                    <div class="card-head" style="padding:16px; border-bottom:1px solid var(--border); font-weight:600;">📦 Info Peminjaman</div>
                    <div class="card-body" style="padding:16px;">
                        <div class="info-grid">
                            <div class="info-item">
                                <span class="info-label">Aset</span>
                                <span class="info-value" x-text="info.aset || '—'"></span>
                            </div>
                            <div class="info-item">
                                <span class="info-label">Peminjam</span>
                                <span class="info-value" x-text="info.peminjam || '—'"></span>
                            </div>
                            <div class="info-item">
                                <span class="info-label">Tanggal Pinjam</span>
                                <span class="info-value" x-text="info.tglPinjam || '—'"></span>
                            </div>
                            <div class="info-item">
                                <span class="info-label">Rencana Kembali</span>
                                <span class="info-value" x-text="info.tglRencana || '—'"></span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card mb-4" style="margin-top:16px;">
                    <div class="card-head" style="padding:16px; border-bottom:1px solid var(--border); font-weight:600;">📝 Detail Pengembalian</div>
                    <div class="card-body" style="padding:16px;">

                        <div class="form-group mb-3">
                            <label class="form-label" style="display:block; margin-bottom:8px;">Tanggal Kembali Aktual *</label>
                            @error('tanggal_kembali')
                                <span class="form-error" style="color:red; font-size:12px;">{{ $message }}</span>
                            @enderror
                            <input type="date" name="tanggal_kembali" class="form-input" required
                                x-model="tanggalKembali" @change="hitungDenda()"
                                value="{{ old('tanggal_kembali', date('Y-m-d')) }}" max="{{ date('Y-m-d') }}" style="width:100%; padding:8px; border:1px solid var(--border); border-radius:var(--radius);">
                        </div>

                        <div class="form-group mb-3" style="margin-top:16px;">
                            <label class="form-label" style="display:block; margin-bottom:8px;">Kondisi Aset Saat Kembali *</label>
                            @error('kondisi_kembali')
                                <span class="form-error" style="color:red; font-size:12px;">{{ $message }}</span>
                            @enderror
                            <div class="radio-group">
                                @foreach ([['baik', '✅', 'Baik', 'Aset kembali dalam kondisi sempurna'], ['rusak_ringan', '⚠️', 'Rusak Ringan', 'Kerusakan minor, masih bisa digunakan'], ['rusak_berat', '❌', 'Rusak Berat', 'Kerusakan signifikan, perlu perbaikan']] as [$val, $icon, $label, $desc])
                                    <label class="radio-card {{ old('kondisi_kembali') == $val ? 'selected' : '' }}">
                                        <input type="radio" name="kondisi_kembali" value="{{ $val }}"
                                            {{ old('kondisi_kembali', 'baik') == $val ? 'checked' : '' }}
                                            @click="kondisi = '{{ $val }}'">
                                        <span class="radio-icon">{{ $icon }}</span>
                                        <span>
                                            <strong>{{ $label }}</strong>
                                            <small style="display:block;">{{ $desc }}</small>
                                        </span>
                                    </label>
                                @endforeach
                            </div>
                        </div>

                        <div class="form-group" style="margin-top:16px;">
                            <label class="form-label" style="display:block; margin-bottom:8px;">Keterangan Pengembalian</label>
                            @error('keterangan')
                                <span class="form-error" style="color:red; font-size:12px;">{{ $message }}</span>
                            @enderror
                            <textarea name="keterangan" class="form-textarea" rows="3" placeholder="Catatan kondisi, kejadian, dll. (opsional)" style="width:100%; padding:8px; border:1px solid var(--border); border-radius:var(--radius);">{{ old('keterangan') }}</textarea>
                        </div>

                    </div>
                </div>

                <button type="submit" class="btn btn-primary btn-block" :disabled="!selectedId" style="margin-top:16px;">
                    💾 Simpan Pengembalian
                </button>
            </form>
        </div>

        <div>
            <div class="card sticky-top">
                <div class="card-head" style="padding:16px; border-bottom:1px solid var(--border); font-weight:600;">⏱️ Kalkulasi Denda</div>
                <div class="card-body" style="padding:16px;">

                    <div class="denda-summary" :class="{ 'denda-ada': dendaTotal > 0, 'denda-aman': dendaTotal === 0 }">
                        <div class="denda-icon" x-text="dendaTotal > 0 ? '⚠️' : '✅'"></div>
                        <div class="denda-main">
                            <div class="denda-label"
                                x-text="dendaTotal > 0 ? 'Ada Denda Keterlambatan' : 'Tidak Ada Denda'"></div>
                            <div class="denda-amount" x-text="'Rp ' + formatRupiah(dendaTotal)"></div>
                        </div>
                    </div>

                    <div class="denda-breakdown" x-show="selectedId" style="display:none; margin-top:16px;">
                        <div class="breakdown-row">
                            <span>Rencana Kembali</span>
                            <strong x-text="info.tglRencana || '—'"></strong>
                        </div>
                        <div class="breakdown-row">
                            <span>Tanggal Kembali</span>
                            <strong x-text="tanggalKembaliFormatted || '—'"></strong>
                        </div>
                        <div class="breakdown-row" x-show="terlambatHari > 0">
                            <span>Terlambat</span>
                            <strong class="text-danger" x-text="terlambatHari + ' hari'" style="color:var(--danger)"></strong>
                        </div>
                        <div class="breakdown-row" x-show="terlambatHari > 0">
                            <span>Denda/hari</span>
                            <strong x-text="'Rp ' + formatRupiah(dendaPerHari)"></strong>
                        </div>
                        <hr class="breakdown-divider">
                        <div class="breakdown-row breakdown-total">
                            <span>Total Denda</span>
                            <strong :class="dendaTotal > 0 ? 'text-danger' : 'text-success'"
                                x-text="'Rp ' + formatRupiah(dendaTotal)" :style="dendaTotal > 0 ? 'color:var(--danger)' : 'color:var(--success)'"></strong>
                        </div>
                    </div>

                    <input type="hidden" name="denda_estimasi" :value="dendaTotal" form="formPengembalian">

                    <div class="alert alert-info mt-3" x-show="!selectedId" style="margin-top:16px; padding:12px; background:#e0f2fe; border:1px solid #bae6fd; border-radius:var(--radius); color:#0369a1; font-size:13px;">
                        <span>👆 Pilih peminjaman terlebih dahulu untuk melihat kalkulasi denda.</span>
                    </div>

                    <div class="denda-info mt-3" style="margin-top:16px;">
                        <div class="denda-info-row">
                            <span>💰 Tarif Denda</span>
                            <span>Rp {{ number_format($dendaPerHari, 0, ',', '.') }} / hari</span>
                        </div>
                    </div>

                </div>
            </div>
        </div>

    </div>

    <style>
        .grid-pengembalian { display: grid; grid-template-columns: 1fr 340px; gap: 24px; align-items: start; }
        .info-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; }
        .info-item { display: flex; flex-direction: column; gap: 3px; }
        .info-label { font-size: 11px; color: #64748b; text-transform: uppercase; letter-spacing: .05em; }
        .info-value { font-size: 13px; font-weight: 600; color: #1e293b; }
        .radio-group { display: flex; flex-direction: column; gap: 8px; }
        .radio-card { display: flex; align-items: center; gap: 12px; padding: 12px 14px; border: 1.5px solid #e2e8f0; border-radius: 10px; cursor: pointer; transition: border-color .2s, background .2s; }
        .radio-card:has(input:checked), .radio-card.selected { border-color: #1a56db; background: rgba(26, 86, 219, 0.04); }
        .radio-card input { display: none; }
        .radio-icon { font-size: 20px; }
        .radio-card strong { display: block; font-size: 13px; color: #1e293b; }
        .radio-card small { font-size: 11px; color: #64748b; }
        .denda-summary { display: flex; align-items: center; gap: 14px; padding: 18px; border-radius: 12px; }
        .denda-ada { background: #fef2f2; border: 1px solid #fca5a5; }
        .denda-aman { background: #f0fdf4; border: 1px solid #86efac; }
        .denda-icon { font-size: 28px; }
        .denda-label { font-size: 12px; color: #64748b; }
        .denda-amount { font-size: 22px; font-weight: 800; color: #1e293b; font-family: 'Courier New', monospace; }
        .denda-breakdown { display: flex; flex-direction: column; gap: 8px; }
        .breakdown-row { display: flex; justify-content: space-between; font-size: 13px; color: #475569; }
        .breakdown-row strong { color: #1e293b; }
        .breakdown-divider { border: none; border-top: 1px dashed #e2e8f0; margin: 4px 0; }
        .breakdown-total { font-size: 14px; font-weight: 700; }
        .denda-info { background: #f8fafc; border-radius: 10px; padding: 12px; }
        .denda-info-row { display: flex; justify-content: space-between; font-size: 12px; color: #64748b; padding: 4px 0; }
        .sticky-top { position: sticky; top: 88px; }
        .btn-block { width: 100%; justify-content: center; }
        @media (max-width: 768px) { .grid-pengembalian { grid-template-columns: 1fr; } .info-grid { grid-template-columns: 1fr; } .sticky-top { position: static; } }
    </style>

    <script>
        function pengembalianForm() {
            return {
                selectedId: '{{ old('peminjaman_id', '') }}',
                tanggalKembali: '{{ old('tanggal_kembali', date('Y-m-d')) }}',
                kondisi: '{{ old('kondisi_kembali', 'baik') }}',
                info: {},
                dendaPerHari: 0,
                terlambatHari: 0,
                dendaTotal: 0,
                tanggalKembaliFormatted: '',

                init() {
                    if (this.selectedId) this.loadData();
                },

                loadData() {
                    const sel = document.querySelector(`select[name="peminjaman_id"] option[value="${this.selectedId}"]`);
                    if (!sel) {
                        this.info = {};
                        return;
                    }

                    this.info = {
                        aset: sel.dataset.aset,
                        peminjam: sel.dataset.peminjam,
                        tglPinjam: this.formatTgl(sel.dataset.tanggalPinjam),
                        tglRencana: this.formatTgl(sel.dataset.tanggalKembali),
                        tglRencanaRaw: sel.dataset.tanggalKembali,
                    };
                    this.dendaPerHari = parseFloat(sel.dataset.dendaPerHari) || 0;
                    this.hitungDenda();
                },

                hitungDenda() {
                    if (!this.info.tglRencanaRaw || !this.tanggalKembali) {
                        this.dendaTotal = 0;
                        return;
                    }

                    const rencana = new Date(this.info.tglRencanaRaw);
                    const kembali = new Date(this.tanggalKembali);
                    const diff = Math.floor((kembali - rencana) / (1000 * 60 * 60 * 24));

                    this.terlambatHari = diff > 0 ? diff : 0;
                    this.dendaTotal = this.terlambatHari * this.dendaPerHari;
                    this.tanggalKembaliFormatted = this.formatTgl(this.tanggalKembali);
                },

                formatTgl(raw) {
                    if (!raw) return '—';
                    const d = new Date(raw);
                    return d.toLocaleDateString('id-ID', {
                        day: '2-digit',
                        month: 'short',
                        year: 'numeric'
                    });
                },

                formatRupiah(num) {
                    return num.toLocaleString('id-ID');
                }
            }
        }
    </script>
@endsection