@extends('layouts.app')

@section('title', 'Edit Menu')
@section('page_title', 'Edit Menu')
@section('page_subtitle', 'Perbarui informasi menu sesuai kondisi operasional kedai.')

@section('content')
<div class="card">
    <form action="{{ route('menu.update', $menu->id_menu) }}" method="POST" enctype="multipart/form-data" class="form-grid">
        @csrf
        @method('PUT')

        <div>
            <label class="label">Kategori Menu</label>
            <select name="id_kategori" class="select">
                <option value="">-- Pilih Kategori --</option>
                @foreach($kategoriList as $kategori)
                    <option value="{{ $kategori->id_kategori }}" {{ old('id_kategori', $menu->id_kategori) == $kategori->id_kategori ? 'selected' : '' }}>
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
                value="{{ old('nama_menu', $menu->nama_menu) }}"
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
                value="{{ old('harga', $menu->harga) }}"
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
                <option value="tersedia" {{ old('status_menu', $menu->status_menu) == 'tersedia' ? 'selected' : '' }}>Tersedia</option>
                <option value="habis" {{ old('status_menu', $menu->status_menu) == 'habis' ? 'selected' : '' }}>Habis</option>
            </select>
            @error('status_menu')
                <div class="error-text">{{ $message }}</div>
            @enderror
        </div>

        <div>
            <label class="label">Foto Menu (Opsional)</label>
            @if($menu->foto_menu)
                <div style="margin-bottom:12px;">
                    <img
                        src="{{ asset('storage/' . $menu->foto_menu) }}"
                        alt="{{ $menu->nama_menu }}"
                        style="width:96px; height:96px; object-fit:cover; border-radius:16px; border:1px solid var(--line);"
                    >
                </div>
            @endif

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
            >{{ old('deskripsi', $menu->deskripsi) }}</textarea>
            @error('deskripsi')
                <div class="error-text">{{ $message }}</div>
            @enderror
        </div>

        <div class="footer-actions">
            <button type="submit" class="btn btn-primary">Update</button>
            <a href="{{ route('menu.index') }}" class="btn btn-light">Kembali</a>
        </div>
    </form>
</div>
@endsection