@extends('layouts.app')

@section('title', 'Tambah Penjualan')
@section('page_title', 'Tambah Penjualan')
@section('page_subtitle', 'Catat transaksi penjualan menu baru.')

@section('content')
<div class="card">
    @include('penjualan._form', [
        'action' => route('penjualan.store'),
        'method' => 'POST',
        'submitLabel' => 'Simpan Penjualan'
    ])
</div>
@endsection