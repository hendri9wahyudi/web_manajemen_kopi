@extends('layouts.app')

@section('title', 'Dashboard')
@section('page_title', 'Dashboard')
@section('page_subtitle', 'Ringkasan operasional Kopi Oemah Tentrem hari ini.')

@section('content')
<div style="display:grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap:18px;">
    <div class="card">
        <div class="badge">Total Penjualan Hari Ini</div>
        <h2 style="margin:14px 0 8px;">
            Rp {{ number_format($totalPenjualanHariIni, 0, ',', '.') }}
        </h2>
        <p style="color:var(--muted); margin:0;">Akumulasi seluruh transaksi hari ini.</p>
    </div>

    <div class="card">
        <div class="badge">Transaksi Hari Ini</div>
        <h2 style="margin:14px 0 8px;">
            {{ $jumlahTransaksiHariIni }}
        </h2>
        <p style="color:var(--muted); margin:0;">Jumlah transaksi penjualan yang tercatat hari ini.</p>
    </div>

    <div class="card">
        <div class="badge">Jumlah Menu</div>
        <h2 style="margin:14px 0 8px;">
            {{ $jumlahMenu }}
        </h2>
        <p style="color:var(--muted); margin:0;">Total menu yang tersedia di sistem.</p>
    </div>

    <div class="card">
        <div class="badge">Stok Menipis</div>
        <h2 style="margin:14px 0 8px;">
            {{ $jumlahStokMenipis }}
        </h2>
        <p style="color:var(--muted); margin:0;">Jumlah bahan baku dengan stok di bawah batas minimum.</p>
    </div>
</div>

<div class="card" style="margin-top:18px;">
    <h3 style="margin-top:0;">Selamat datang</h3>
    <p>
        Halo, <strong>{{ auth()->user()->nama_user }}</strong>.
        Anda login sebagai <strong>{{ auth()->user()->role->nama_role }}</strong>.
    </p>
</div>

<div class="card" style="margin-top:18px;">
    <h3 style="margin-top:0;">Akses Menu Anda</h3>
    <p style="color:var(--muted); margin-top:0;">
        Menu yang tampil di bawah ini menyesuaikan dengan role pengguna.
    </p>

    <div style="display:grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap:14px; margin-top:16px;">
        <div style="padding:16px; border:1px solid var(--line); border-radius:18px; background:#fff;">
            <h4 style="margin:0 0 8px;">Dashboard</h4>
            <p style="margin:0; color:var(--muted);">Halaman utama ringkasan sistem.</p>
        </div>

        @if (in_array(auth()->user()->role->nama_role, ['kepala', 'owner']))
            <div style="padding:16px; border:1px solid var(--line); border-radius:18px; background:#fff;">
                <h4 style="margin:0 0 8px;">Menu & Kategori</h4>
                <p style="margin:0; color:var(--muted);">Kelola kategori menu dan daftar menu kedai.</p>
            </div>

            <div style="padding:16px; border:1px solid var(--line); border-radius:18px; background:#fff;">
                <h4 style="margin:0 0 8px;">Bahan Baku & Supplier</h4>
                <p style="margin:0; color:var(--muted);">Pantau stok bahan baku dan data supplier.</p>
            </div>

            <div style="padding:16px; border:1px solid var(--line); border-radius:18px; background:#fff;">
                <h4 style="margin:0 0 8px;">Pembelian / Restok</h4>
                <p style="margin:0; color:var(--muted);">Catat pembelian bahan baku dan penambahan stok.</p>
            </div>
        @endif

        @if (in_array(auth()->user()->role->nama_role, ['staff', 'kepala']))
            <div style="padding:16px; border:1px solid var(--line); border-radius:18px; background:#fff;">
                <h4 style="margin:0 0 8px;">Penjualan</h4>
                <p style="margin:0; color:var(--muted);">Input dan pantau transaksi penjualan harian.</p>
            </div>
        @endif

        @if (auth()->user()->role->nama_role === 'owner')
            <div style="padding:16px; border:1px solid var(--line); border-radius:18px; background:#fff;">
                <h4 style="margin:0 0 8px;">Monitoring Owner</h4>
                <p style="margin:0; color:var(--muted);">Pantau keseluruhan operasional kedai dari dashboard.</p>
            </div>
        @endif
    </div>
</div>
@endsection