@extends('layouts.guest')

@section('title', 'Daftar Akun')

@section('content')
    <h3 style="margin-bottom: 10px; font-weight: 700; color: #111827;">Daftar Akun</h3>
    <p style="margin-bottom: 25px; color: #6b7280; font-size: 14px;">Silakan isi data diri Anda untuk bergabung.</p>

    <form method="POST" action="{{ route('register') }}">
        @csrf
        <input type="hidden" name="role" value="peminjam">

        <div class="form-group">
            <label for="name">Nama Lengkap</label>
            <input type="text" id="name" name="name" value="{{ old('name') }}" required 
                   class="@error('name') is-invalid @enderror" placeholder="Nama lengkap Anda">
            @error('name')
                <span class="invalid-feedback">{{ $message }}</span>
            @enderror
        </div>

        <div class="form-group">
            <label for="email">Alamat Email</label>
            <input type="email" id="email" name="email" value="{{ old('email') }}" required 
                   class="@error('email') is-invalid @enderror" placeholder="nama@email.com">
            @error('email')
                <span class="invalid-feedback">{{ $message }}</span>
            @enderror
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" required 
                       class="@error('password') is-invalid @enderror" placeholder="••••••••">
            </div>
            <div class="form-group">
                <label for="password_confirmation">Konfirmasi</label>
                <input type="password" id="password_confirmation" name="password_confirmation" required 
                       placeholder="••••••••">
            </div>
        </div>
        
        @error('password')
            <span class="invalid-feedback" style="margin-top: -15px; margin-bottom: 15px;">{{ $message }}</span>
        @enderror

        <button type="submit" class="btn-primary" style="margin-top: 5px;">
            Daftar Sekarang
        </button>
    </form>

    <div class="auth-footer">
        Sudah memiliki akun? <a href="{{ route('login') }}">Login di sini</a>
    </div>
@endsection