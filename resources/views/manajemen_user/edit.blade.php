@extends('layouts.app')

@section('title', 'Edit User')
@section('page_title', 'Edit User')
@section('page_subtitle', 'Perbarui akun pengguna sesuai kebutuhan operasional.')

@section('content')
<div class="card">
    <form action="{{ route('manajemen-user.update', $user->id_user) }}" method="POST" class="form-grid">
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

        <div>
            <label class="label">Role</label>
            <select name="id_role" class="select">
                @foreach($roles as $role)
                    <option value="{{ $role->id_role }}" {{ old('id_role', $user->id_role) == $role->id_role ? 'selected' : '' }}>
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
                <option value="aktif" {{ old('status_user', $user->status_user) == 'aktif' ? 'selected' : '' }}>Aktif</option>
                <option value="nonaktif" {{ old('status_user', $user->status_user) == 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
            </select>
            @error('status_user')
                <div class="error-text">{{ $message }}</div>
            @enderror
        </div>

        <div>
            <label class="label">Password Baru (opsional)</label>
            <input type="password" name="password" class="input" placeholder="Kosongkan jika tidak diganti">
            @error('password')
                <div class="error-text">{{ $message }}</div>
            @enderror
        </div>

        <div>
            <label class="label">Konfirmasi Password Baru</label>
            <input type="password" name="password_confirmation" class="input" placeholder="Ulangi password baru">
        </div>

        <div class="footer-actions">
            <button type="submit" class="btn btn-primary">Update</button>
            <a href="{{ route('manajemen-user.index') }}" class="btn btn-light">Kembali</a>
        </div>
    </form>
</div>
@endsection