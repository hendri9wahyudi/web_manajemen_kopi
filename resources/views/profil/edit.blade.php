@extends('layouts.app')

@section('title', 'Profil Saya')
@section('page_title', 'Profil Saya')
@section('page_subtitle', 'Perbarui data akun pribadi Anda.')

@section('content')
<div class="card">
    <form action="{{ route('profil.update') }}" method="POST" class="form-grid">
        @csrf
        @method('PUT')

        <div>
            <label class="label">Nama Lengkap</label>
            <input type="text" name="nama_user" class="input" value="{{ old('nama_user', $user->nama_user) }}">
            @error('nama_user')
                <div class="error-text">{{ $message }}</div>
            @enderror
        </div>

        <div>
            <label class="label">Username</label>
            <input type="text" name="username" class="input" value="{{ old('username', $user->username) }}">
            @error('username')
                <div class="error-text">{{ $message }}</div>
            @enderror
        </div>

        <div>
            <label class="label">Email</label>
            <input type="email" name="email" class="input" value="{{ old('email', $user->email) }}">
            @error('email')
                <div class="error-text">{{ $message }}</div>
            @enderror
        </div>

        <div>
            <label class="label">No. HP</label>
            <input type="text" name="no_hp" class="input" value="{{ old('no_hp', $user->no_hp) }}">
            @error('no_hp')
                <div class="error-text">{{ $message }}</div>
            @enderror
        </div>

        <hr style="border:none; border-top:1px solid var(--line); margin:8px 0;">

        <div>
            <label class="label">Password Lama</label>
            <input type="password" name="password_lama" class="input" placeholder="Isi jika ingin mengganti password">
            @error('password_lama')
                <div class="error-text">{{ $message }}</div>
            @enderror
        </div>

        <div>
            <label class="label">Password Baru</label>
            <input type="password" name="password" class="input" placeholder="Minimal 8 karakter">
            @error('password')
                <div class="error-text">{{ $message }}</div>
            @enderror
        </div>

        <div>
            <label class="label">Konfirmasi Password Baru</label>
            <input type="password" name="password_confirmation" class="input" placeholder="Ulangi password baru">
        </div>

        <div class="footer-actions">
            <button type="submit" class="btn btn-primary">Simpan Profil</button>
            <a href="{{ route('dashboard') }}" class="btn btn-light">Kembali</a>
        </div>
    </form>
</div>
@endsection