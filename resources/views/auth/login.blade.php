@extends('layouts.guest')

@section('title', 'Masuk ke Sistem')

@section('content')
    <h3 style="margin-bottom: 20px; font-weight: 700; color: #111827;">Selamat Datang!</h3>
    
    @if ($errors->any())
        <div class="alert-error">
            Email atau password salah. Silakan coba lagi.
        </div>
    @endif

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <div class="form-group">
            <label for="email">Alamat Email</label>
            <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus 
                   class="@error('email') is-invalid @enderror" placeholder="nama@email.com">
            @error('email')
                <span class="invalid-feedback">{{ $message }}</span>
            @enderror
        </div>

        <div class="form-group">
            <label for="password">Kata Sandi</label>
            <input type="password" id="password" name="password" required 
                   class="@error('password') is-invalid @enderror" placeholder="••••••••">
            @error('password')
                <span class="invalid-feedback">{{ $message }}</span>
            @enderror
        </div>

        <div class="form-group" style="display: flex; align-items: center; justify-content: space-between;">
            <div style="display: flex; align-items: center; gap: 8px;">
                <input type="checkbox" id="remember" name="remember" style="width: 16px; height: 16px; cursor: pointer;">
                <label for="remember" style="margin-bottom: 0; cursor: pointer; font-weight: 500; color: #6b7280;">Ingat Saya</label>
            </div>
            {{-- Tambahkan link lupa password jika ada --}}
        </div>

        <button type="submit" class="btn-primary">
            Masuk Sekarang
        </button>
    </form>

    <div class="auth-footer">
        Belum punya akun? <a href="{{ route('register') }}">Buat akun baru</a>
    </div>
@endsection