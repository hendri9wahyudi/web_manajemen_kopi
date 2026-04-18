@extends('layouts.app')

@section('title', 'Edit Pembelian')
@section('page_title', 'Edit Pembelian / Restok')
@section('page_subtitle', 'Perbarui transaksi pembelian dan sesuaikan stok bahan baku.')

@section('content')
<div class="card">
    @include('pembelian._form', [
        'action' => route('pembelian.update', $pembelian->id_pembelian),
        'method' => 'PUT',
        'submitLabel' => 'Update Pembelian'
    ])
</div>
@endsection