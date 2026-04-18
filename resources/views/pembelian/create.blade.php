@extends('layouts.app')

@section('title', 'Tambah Pembelian')
@section('page_title', 'Tambah Pembelian / Restok')
@section('page_subtitle', 'Catat pembelian bahan baku baru dan tambahkan stok secara otomatis.')

@section('content')
<div class="card">
    @include('pembelian._form', [
        'action' => route('pembelian.store'),
        'method' => 'POST',
        'submitLabel' => 'Simpan Pembelian'
    ])
</div>
@endsection