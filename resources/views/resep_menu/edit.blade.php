@extends('layouts.app')

@section('title', 'Edit Resep Menu')
@section('page_title', 'Edit Resep Menu')
@section('page_subtitle', 'Perbarui komposisi bahan baku menu sesuai kebutuhan operasional.')

@section('content')
<div class="card">
    @include('resep_menu._form', [
        'action' => route('resep-menu.update', $menu->id_menu),
        'method' => 'PUT',
        'submitLabel' => 'Update Resep'
    ])
</div>
@endsection