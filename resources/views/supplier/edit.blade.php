@extends('layouts.app')

@section('title', 'Edit Supplier')
@section('page_title', 'Edit Supplier')
@section('page_subtitle', 'Perbarui data supplier sesuai kebutuhan operasional.')

@section('content')
<div class="card">
    <form action="{{ route('supplier.update', $supplier->id_supplier) }}" method="POST" class="form-grid">
        @csrf
        @method('PUT')

        <div>
            <label class="label">Nama Supplier</label>
            <input
                type="text"
                name="nama_supplier"
                class="input"
                value="{{ old('nama_supplier', $supplier->nama_supplier) }}"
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
            >{{ old('alamat', $supplier->alamat) }}</textarea>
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
                value="{{ old('no_hp', $supplier->no_hp) }}"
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
                value="{{ old('email', $supplier->email) }}"
                placeholder="Contoh: supplier@email.com"
            >
            @error('email')
                <div class="error-text">{{ $message }}</div>
            @enderror
        </div>

        <div class="footer-actions">
            <button type="submit" class="btn btn-primary">Update</button>
            <a href="{{ route('supplier.index') }}" class="btn btn-light">Kembali</a>
        </div>
    </form>
</div>
@endsection