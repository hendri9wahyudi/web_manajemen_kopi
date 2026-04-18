@extends('layouts.app')

@section('title', 'Supplier')
@section('page_title', 'Supplier')
@section('page_subtitle', 'Kelola data pemasok bahan baku untuk kebutuhan operasional kedai.')

@section('content')
<div class="card">
    <div class="toolbar">
        <form method="GET" action="{{ route('supplier.index') }}" class="search-form">
            <input
                type="text"
                name="q"
                class="input"
                placeholder="Cari nama supplier, alamat, nomor HP, atau email..."
                value="{{ $q }}"
                style="min-width: 280px;"
            >
            <button type="submit" class="btn btn-light">Cari</button>
        </form>

        @if(in_array(auth()->user()->role->nama_role, ['kepala', 'owner']))
            <a href="{{ route('supplier.create') }}" class="btn btn-primary">+ Tambah Supplier</a>
        @endif
    </div>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th width="80">ID</th>
                    <th>Nama Supplier</th>
                    <th>Alamat</th>
                    <th>No. HP</th>
                    <th>Email</th>
                    <th width="180">Dibuat</th>
                    @if(in_array(auth()->user()->role->nama_role, ['kepala', 'owner']))
                        <th width="180">Aksi</th>
                    @endif
                </tr>
            </thead>
            <tbody>
                @forelse($suppliers as $item)
                    <tr>
                        <td><span class="badge">#{{ $item->id_supplier }}</span></td>
                        <td><strong>{{ $item->nama_supplier }}</strong></td>
                        <td>{{ $item->alamat ?: '-' }}</td>
                        <td>{{ $item->no_hp ?: '-' }}</td>
                        <td>{{ $item->email ?: '-' }}</td>
                        <td>{{ $item->created_at ? $item->created_at->format('d M Y H:i') : '-' }}</td>

                        @if(in_array(auth()->user()->role->nama_role, ['kepala', 'owner']))
                            <td>
                                <div class="actions">
                                    <a href="{{ route('supplier.edit', $item->id_supplier) }}" class="btn btn-light">Edit</a>

                                    <form action="{{ route('supplier.destroy', $item->id_supplier) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus supplier ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        @endif
                    </tr>
                @empty
                    <tr>
                        <td colspan="{{ in_array(auth()->user()->role->nama_role, ['kepala', 'owner']) ? 7 : 6 }}">
                            <div class="empty-state">
                                <h3>Belum ada data supplier</h3>
                                <p>Tambahkan supplier pertama untuk mulai mengelola data pemasok kedai.</p>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="pagination">
        {{ $suppliers->links() }}
    </div>
</div>
@endsection