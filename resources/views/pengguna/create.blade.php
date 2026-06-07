@extends('layouts.app')

@section('title', 'Tambah Pengguna')

@section('content')
    <div class="page-header">
        <div>
            <a href="{{ route('pengguna.index') }}" class="btn-back">← Kembali ke Daftar Pengguna</a>
            <h1 class="page-title" style="margin-top:8px">Tambah Pengguna Baru</h1>
        </div>
    </div>

    <div class="form-card">
        <form method="POST" action="{{ route('pengguna.store') }}">
            @csrf

            {{-- INFORMASI DASAR --}}
            <div class="section-title">Informasi Akun</div>

            <div class="form-grid">
                <div class="form-group col-span-2">
                    <label for="name">Nama Lengkap <span class="req">*</span></label>
                    <input type="text" id="name" name="name" value="{{ old('name') }}"
                        placeholder="Masukkan nama lengkap" class="@error('name') is-error @enderror" required>
                    @error('name')
                        <span class="error-msg">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="email">Email <span class="req">*</span></label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}"
                        placeholder="contoh@email.com" class="@error('email') is-error @enderror" required>
                    @error('email')
                        <span class="error-msg">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="no_hp">No. HP</label>
                    <input type="text" id="no_hp" name="no_hp" value="{{ old('no_hp') }}"
                        placeholder="08xxxxxxxxxx" class="@error('no_hp') is-error @enderror">
                    @error('no_hp')
                        <span class="error-msg">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group col-span-2">
                    <label for="alamat">Alamat</label>
                    <textarea id="alamat" name="alamat" rows="3" placeholder="Alamat lengkap pengguna"
                        class="@error('alamat') is-error @enderror">{{ old('alamat') }}</textarea>
                    @error('alamat')
                        <span class="error-msg">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <hr class="divider">

            {{-- ROLE & STATUS --}}
            <div class="section-title">Role & Hak Akses</div>

            <div class="form-grid">
                <div class="form-group">
                    <label for="role">Role <span class="req">*</span></label>
                    <select id="role" name="role" class="@error('role') is-error @enderror" required>
                        <option value="">-- Pilih Role --</option>
                        <option value="admin" {{ old('role') == 'admin' ? 'selected' : '' }}>Admin</option>
                        <option value="pengelola_aset" {{ old('role') == 'pengelola_aset' ? 'selected' : '' }}>Pengelola Aset
                        </option>
                        <option value="peminjam" {{ old('role') == 'peminjam' ? 'selected' : '' }}>Peminjam</option>
                    </select>
                    @error('role')
                        <span class="error-msg">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Status Akun</label>
                    <div class="radio-group">
                        <label class="radio-opt">
                            <input type="radio" name="is_active" value="1"
                                {{ old('is_active', '1') == '1' ? 'checked' : '' }}>
                            <span class="radio-label active">● Aktif</span>
                        </label>
                        <label class="radio-opt">
                            <input type="radio" name="is_active" value="0"
                                {{ old('is_active') == '0' ? 'checked' : '' }}>
                            <span class="radio-label inactive">● Nonaktif</span>
                        </label>
                    </div>
                </div>
            </div>

            {{-- ROLE HINT --}}
            <div class="role-hint" id="roleHint" style="display:none"></div>

            <hr class="divider">

            {{-- PASSWORD --}}
            <div class="section-title">Password</div>

            <div class="form-grid">
                <div class="form-group">
                    <label for="password">Password <span class="req">*</span></label>
                    <div class="input-pw">
                        <input type="password" id="password" name="password" placeholder="Minimal 8 karakter"
                            class="@error('password') is-error @enderror" required>
                        <button type="button" class="toggle-pw" onclick="togglePw('password', this)">👁️</button>
                    </div>
                    @error('password')
                        <span class="error-msg">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="password_confirmation">Konfirmasi Password <span class="req">*</span></label>
                    <div class="input-pw">
                        <input type="password" id="password_confirmation" name="password_confirmation"
                            placeholder="Ulangi password" required>
                        <button type="button" class="toggle-pw"
                            onclick="togglePw('password_confirmation', this)">👁️</button>
                    </div>
                </div>
            </div>

            {{-- SUBMIT --}}
            <div class="form-footer">
                <a href="{{ route('pengguna.index') }}" class="btn-cancel">Batal</a>
                <button type="submit" class="btn-submit">Simpan Pengguna</button>
            </div>
        </form>
    </div>

    <style>
        .page-header {
            margin-bottom: 24px;
        }

        .page-title {
            font-size: 20px;
            font-weight: 800;
            color: #1e293b;
        }

        .btn-back {
            font-size: 12px;
            color: #1a56db;
            text-decoration: none;
            font-weight: 600;
        }

        .btn-back:hover {
            text-decoration: underline;
        }

        .form-card {
            background: #fff;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            padding: 28px 32px;
            box-shadow: 0 1px 4px rgba(0, 0, 0, .06);
            max-width: 760px;
        }

        .section-title {
            font-size: 11px;
            font-weight: 700;
            color: #64748b;
            text-transform: uppercase;
            letter-spacing: .06em;
            margin-bottom: 16px;
        }

        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
            margin-bottom: 4px;
        }

        .col-span-2 {
            grid-column: span 2;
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

        .req {
            color: #dc2626;
        }

        .form-group input,
        .form-group select,
        .form-group textarea {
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
        .form-group select:focus,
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

        .radio-group {
            display: flex;
            gap: 12px;
            margin-top: 4px;
        }

        .radio-opt {
            display: flex;
            align-items: center;
            gap: 7px;
            cursor: pointer;
            font-size: 13px;
        }

        .radio-label.active {
            color: #059669;
            font-weight: 600;
        }

        .radio-label.inactive {
            color: #dc2626;
            font-weight: 600;
        }

        .role-hint {
            background: #eff6ff;
            border: 1px solid #bfdbfe;
            border-radius: 9px;
            padding: 10px 14px;
            font-size: 12px;
            color: #1d4ed8;
            margin-top: 4px;
            margin-bottom: 4px;
            line-height: 1.7;
        }

        .input-pw {
            position: relative;
        }

        .input-pw input {
            width: 100%;
            padding-right: 40px;
        }

        .toggle-pw {
            position: absolute;
            right: 10px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            cursor: pointer;
            font-size: 16px;
            padding: 0;
            line-height: 1;
        }

        .divider {
            border: none;
            border-top: 1px solid #f1f5f9;
            margin: 20px 0;
        }

        .form-footer {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            margin-top: 24px;
        }

        .btn-cancel {
            border: 1px solid #e2e8f0;
            background: #fff;
            color: #64748b;
            padding: 9px 20px;
            border-radius: 9px;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
        }

        .btn-cancel:hover {
            background: #f8fafc;
        }

        .btn-submit {
            background: #1a56db;
            color: #fff;
            border: none;
            padding: 9px 24px;
            border-radius: 9px;
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
        }

        .btn-submit:hover {
            background: #1e40af;
        }

        @media(max-width:600px) {
            .form-grid {
                grid-template-columns: 1fr;
            }

            .col-span-2 {
                grid-column: span 1;
            }
        }
    </style>

    <script>
        const roleHints = {
            admin: '🔑 <b>Admin</b> — Akses penuh ke seluruh fitur termasuk kelola pengguna dan pengaturan sistem.',
            pengelola_aset: '🏢 <b>Pengelola Aset</b> — Dapat mengelola aset, mencatat peminjaman & pengembalian, dan mencetak laporan. Tidak bisa kelola pengguna.',
            peminjam: '📋 <b>Peminjam</b> — Hanya dapat melihat status peminjaman milik sendiri di dashboard.',
        };
        document.getElementById('role').addEventListener('change', function() {
            const hint = document.getElementById('roleHint');
            if (roleHints[this.value]) {
                hint.innerHTML = roleHints[this.value];
                hint.style.display = 'block';
            } else {
                hint.style.display = 'none';
            }
        });
        // trigger on page load if old value
        const roleVal = document.getElementById('role').value;
        if (roleHints[roleVal]) {
            const hint = document.getElementById('roleHint');
            hint.innerHTML = roleHints[roleVal];
            hint.style.display = 'block';
        }

        function togglePw(id, btn) {
            const input = document.getElementById(id);
            if (input.type === 'password') {
                input.type = 'text';
                btn.textContent = '🙈';
            } else {
                input.type = 'password';
                btn.textContent = '👁️';
            }
        }
    </script>
@endsection
