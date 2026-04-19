@extends('layouts.app')

@section('title', 'Tambah Resep Menu')
@section('page_title', 'Tambah Resep Menu')
@section('page_subtitle', 'Susun komposisi bahan baku untuk 1 porsi menu.')

@section('content')
<div class="card">
    @include('resep_menu._form', [
        'action' => route('resep-menu.store'),
        'method' => 'POST',
        'submitLabel' => 'Simpan Resep'
    ])
</div>
@endsection