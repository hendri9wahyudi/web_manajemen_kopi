@extends('layouts.app')

@section('title', 'Edit Kategori Menu')
@section('page_title', 'Edit Kategori Menu')
@section('page_subtitle', 'Perbarui data kategori menu sesuai kebutuhan operasional.')

@section('content')
<div class="card">
    <form action="{{ route('kategori-menu.update', $kategori->id_kategori) }}" method="POST" class="form-grid">
        @csrf
        @method('PUT')

        <div>
            <label class="label">Nama Kategori</label>
            <input
                type="text"
                name="nama_kategori"
                class="input"
                value="{{ old('nama_kategori', $kategori->nama_kategori) }}"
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
            >{{ old('deskripsi', $kategori->deskripsi) }}</textarea>
            @error('deskripsi')
                <div class="error-text">{{ $message }}</div>
            @enderror
        </div>

        <div class="footer-actions">
            <button type="submit" class="btn btn-primary">Update</button>
            <a href="{{ route('kategori-menu.index') }}" class="btn btn-light">Kembali</a>
        </div>
    </form>
</div>
@endsection