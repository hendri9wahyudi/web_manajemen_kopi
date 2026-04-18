@extends('layouts.app')

@section('title', 'Tambah Bahan Baku')
@section('page_title', 'Tambah Bahan Baku')
@section('page_subtitle', 'Masukkan data bahan baku baru beserta stok awalnya.')

@section('content')
<div class="card">
    <form action="{{ route('bahan-baku.store') }}" method="POST" class="form-grid">
        @csrf

        <div>
            <label class="label">Nama Bahan</label>
            <input
                type="text"
                name="nama_bahan"
                class="input"
                value="{{ old('nama_bahan') }}"
                placeholder="Contoh: Biji Kopi Arabica"
            >
            @error('nama_bahan')
                <div class="error-text">{{ $message }}</div>
            @enderror
        </div>

        <div>
            <label class="label">Satuan</label>
            <select name="id_satuan" class="select">
                <option value="">-- Pilih Satuan --</option>
                @foreach($satuanList as $satuan)
                    <option value="{{ $satuan->id_satuan }}" {{ old('id_satuan') == $satuan->id_satuan ? 'selected' : '' }}>
                        {{ $satuan->nama_satuan }}
                    </option>
                @endforeach
            </select>
            @error('id_satuan')
                <div class="error-text">{{ $message }}</div>
            @enderror
        </div>

        <div>
            <label class="label">Stok</label>
            <input
                type="number"
                step="0.01"
                min="0"
                name="stok"
                class="input"
                value="{{ old('stok') }}"
                placeholder="Contoh: 5"
            >
            @error('stok')
                <div class="error-text">{{ $message }}</div>
            @enderror
        </div>

        <div>
            <label class="label">Stok Minimum</label>
            <input
                type="number"
                step="0.01"
                min="0"
                name="stok_minimum"
                class="input"
                value="{{ old('stok_minimum') }}"
                placeholder="Contoh: 2"
            >
            @error('stok_minimum')
                <div class="error-text">{{ $message }}</div>
            @enderror
        </div>

        <div>
            <label class="label">Harga Beli Default</label>
            <input
                type="number"
                min="0"
                name="harga_beli_default"
                class="input"
                value="{{ old('harga_beli_default') }}"
                placeholder="Contoh: 85000"
            >
            @error('harga_beli_default')
                <div class="error-text">{{ $message }}</div>
            @enderror
        </div>

        <div class="footer-actions">
            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="{{ route('bahan-baku.index') }}" class="btn btn-light">Kembali</a>
        </div>
    </form>
</div>
@endsection