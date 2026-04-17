@extends('layouts.app')

@section('title', 'Tambah Menu')
@section('page_title', 'Tambah Menu')
@section('page_subtitle', 'Masukkan data menu baru beserta kategori dan harga.')

@section('content')
<div class="card">
    <form action="{{ route('menu.store') }}" method="POST" enctype="multipart/form-data" class="form-grid">
        @csrf

        <div>
            <label class="label">Kategori Menu</label>
            <select name="id_kategori" class="select">
                <option value="">-- Pilih Kategori --</option>
                @foreach($kategoriList as $kategori)
                    <option value="{{ $kategori->id_kategori }}" {{ old('id_kategori') == $kategori->id_kategori ? 'selected' : '' }}>
                        {{ $kategori->nama_kategori }}
                    </option>
                @endforeach
            </select>
            @error('id_kategori')
                <div class="error-text">{{ $message }}</div>
            @enderror
        </div>

        <div>
            <label class="label">Nama Menu</label>
            <input
                type="text"
                name="nama_menu"
                class="input"
                value="{{ old('nama_menu') }}"
                placeholder="Contoh: Es Kopi Susu Tentrem"
            >
            @error('nama_menu')
                <div class="error-text">{{ $message }}</div>
            @enderror
        </div>

        <div>
            <label class="label">Harga</label>
            <input
                type="number"
                name="harga"
                class="input"
                value="{{ old('harga') }}"
                placeholder="Contoh: 18000"
                min="0"
            >
            @error('harga')
                <div class="error-text">{{ $message }}</div>
            @enderror
        </div>

        <div>
            <label class="label">Status Menu</label>
            <select name="status_menu" class="select">
                <option value="">-- Pilih Status --</option>
                <option value="tersedia" {{ old('status_menu') == 'tersedia' ? 'selected' : '' }}>Tersedia</option>
                <option value="habis" {{ old('status_menu') == 'habis' ? 'selected' : '' }}>Habis</option>
            </select>
            @error('status_menu')
                <div class="error-text">{{ $message }}</div>
            @enderror
        </div>

        <div>
            <label class="label">Foto Menu (Opsional)</label>
            <input type="file" name="foto_menu" class="input" accept=".jpg,.jpeg,.png,.webp,image/*">
            @error('foto_menu')
                <div class="error-text">{{ $message }}</div>
            @enderror
        </div>

        <div>
            <label class="label">Deskripsi</label>
            <textarea
                name="deskripsi"
                class="textarea"
                placeholder="Tulis deskripsi singkat menu..."
            >{{ old('deskripsi') }}</textarea>
            @error('deskripsi')
                <div class="error-text">{{ $message }}</div>
            @enderror
        </div>

        <div class="footer-actions">
            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="{{ route('menu.index') }}" class="btn btn-light">Kembali</a>
        </div>
    </form>
</div>
@endsection