@extends('layouts.app')

@section('title', 'Tambah User')
@section('page_title', 'Tambah User')
@section('page_subtitle', 'Buat akun pengguna baru untuk sistem manajemen kedai.')

@section('content')
<div class="card">
    <form action="{{ route('manajemen-user.store') }}" method="POST" class="form-grid">
        @csrf

        <div>
            <label class="label">Nama Lengkap</label>
            <input type="text" name="nama_user" class="input" value="{{ old('nama_user') }}" placeholder="Contoh: Rina Putri">
            @error('nama_user')
                <div class="error-text">{{ $message }}</div>
            @enderror
        </div>

        <div>
            <label class="label">Username</label>
            <input type="text" name="username" class="input" value="{{ old('username') }}" placeholder="Contoh: rina">
            @error('username')
                <div class="error-text">{{ $message }}</div>
            @enderror
        </div>

        <div>
            <label class="label">Email</label>
            <input type="email" name="email" class="input" value="{{ old('email') }}" placeholder="Contoh: rina@email.com">
            @error('email')
                <div class="error-text">{{ $message }}</div>
            @enderror
        </div>

        <div>
            <label class="label">No. HP</label>
            <input type="text" name="no_hp" class="input" value="{{ old('no_hp') }}" placeholder="Contoh: 081234567890">
            @error('no_hp')
                <div class="error-text">{{ $message }}</div>
            @enderror
        </div>

        <div>
            <label class="label">Role</label>
            <select name="id_role" class="select">
                <option value="">-- Pilih Role --</option>
                @foreach($roles as $role)
                    <option value="{{ $role->id_role }}" {{ old('id_role') == $role->id_role ? 'selected' : '' }}>
                        {{ ucfirst($role->nama_role) }}
                    </option>
                @endforeach
            </select>
            @error('id_role')
                <div class="error-text">{{ $message }}</div>
            @enderror
        </div>

        <div>
            <label class="label">Status User</label>
            <select name="status_user" class="select">
                <option value="">-- Pilih Status --</option>
                <option value="aktif" {{ old('status_user') == 'aktif' ? 'selected' : '' }}>Aktif</option>
                <option value="nonaktif" {{ old('status_user') == 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
            </select>
            @error('status_user')
                <div class="error-text">{{ $message }}</div>
            @enderror
        </div>

        <div>
            <label class="label">Password</label>
            <input type="password" name="password" class="input" placeholder="Minimal 8 karakter">
            @error('password')
                <div class="error-text">{{ $message }}</div>
            @enderror
        </div>

        <div>
            <label class="label">Konfirmasi Password</label>
            <input type="password" name="password_confirmation" class="input" placeholder="Ulangi password">
        </div>

        <div class="footer-actions">
            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="{{ route('manajemen-user.index') }}" class="btn btn-light">Kembali</a>
        </div>
    </form>
</div>
@endsection