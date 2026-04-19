@extends('layouts.app')

@section('title', 'Edit Penjualan')
@section('page_title', 'Edit Penjualan')
@section('page_subtitle', 'Perbarui transaksi penjualan sesuai kebutuhan.')

@section('content')
<div class="card">
    @include('penjualan._form', [
        'action' => route('penjualan.update', $penjualan->id_penjualan),
        'method' => 'PUT',
        'submitLabel' => 'Update Penjualan'
    ])
</div>
@endsection