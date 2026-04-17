@extends('layouts.app')

@section('title', 'Tambah Kategori Menu')
@section('page_title', 'Tambah Kategori Menu')
@section('page_subtitle', 'Masukkan data kategori baru untuk pengelompokan menu.')

@section('content')
<div class="card">
    <form action="{{ route('kategori-menu.store') }}" method="POST" class="form-grid">
        @csrf

        <div>
            <label class="label">Nama Kategori</label>
            <input
                type="text"
                name="nama_kategori"
                class="input"
                value="{{ old('nama_kategori') }}"
                placeholder="Contoh: Kopi Susu, Manual Brew, Non Coffee"
            >
            @error('nama_kategori')
                <div class="error-text">{{ $message }}</div>
            @enderror
        </div>

        <div>
            <label class="label">Deskripsi</label>
            <textarea
                name="deskripsi"
                class="textarea"
                placeholder="Tulis deskripsi singkat kategori..."
            >{{ old('deskripsi') }}</textarea>
            @error('deskripsi')
                <div class="error-text">{{ $message }}</div>
            @enderror
        </div>

        <div class="footer-actions">
            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="{{ route('kategori-menu.index') }}" class="btn btn-light">Kembali</a>
        </div>
    </form>
</div>
@endsection