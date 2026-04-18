@extends('layouts.app')

@section('title', 'Tambah Supplier')
@section('page_title', 'Tambah Supplier')
@section('page_subtitle', 'Masukkan data supplier baru untuk kebutuhan pembelian bahan baku.')

@section('content')
<div class="card">
    <form action="{{ route('supplier.store') }}" method="POST" class="form-grid">
        @csrf

        <div>
            <label class="label">Nama Supplier</label>
            <input
                type="text"
                name="nama_supplier"
                class="input"
                value="{{ old('nama_supplier') }}"
                placeholder="Contoh: CV Sumber Kopi Nusantara"
            >
            @error('nama_supplier')
                <div class="error-text">{{ $message }}</div>
            @enderror
        </div>

        <div>
            <label class="label">Alamat</label>
            <textarea
                name="alamat"
                class="textarea"
                placeholder="Tulis alamat supplier..."
            >{{ old('alamat') }}</textarea>
            @error('alamat')
                <div class="error-text">{{ $message }}</div>
            @enderror
        </div>

        <div>
            <label class="label">No. HP</label>
            <input
                type="text"
                name="no_hp"
                class="input"
                value="{{ old('no_hp') }}"
                placeholder="Contoh: 081234567890"
            >
            @error('no_hp')
                <div class="error-text">{{ $message }}</div>
            @enderror
        </div>

        <div>
            <label class="label">Email</label>
            <input
                type="email"
                name="email"
                class="input"
                value="{{ old('email') }}"
                placeholder="Contoh: supplier@email.com"
            >
            @error('email')
                <div class="error-text">{{ $message }}</div>
            @enderror
        </div>

        <div class="footer-actions">
            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="{{ route('supplier.index') }}" class="btn btn-light">Kembali</a>
        </div>
    </form>
</div>
@endsection