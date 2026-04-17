@extends('layouts.app')

@section('title', 'Kategori Menu')
@section('page_title', 'Kategori Menu')
@section('page_subtitle', 'Kelola pengelompokan menu agar data lebih rapi dan mudah dicari.')

@section('content')
<div class="card">
    <div class="toolbar">
        <form method="GET" action="{{ route('kategori-menu.index') }}" class="search-form">
            <input
                type="text"
                name="q"
                class="input"
                placeholder="Cari nama kategori atau deskripsi..."
                value="{{ $q }}"
                style="min-width: 280px;"
            >
            <button type="submit" class="btn btn-light">Cari</button>
        </form>

        @if(in_array(auth()->user()->role->nama_role, ['kepala', 'owner']))
            <a href="{{ route('kategori-menu.create') }}" class="btn btn-primary">+ Tambah Kategori</a>
        @endif
    </div>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th width="80">ID</th>
                    <th>Nama Kategori</th>
                    <th>Deskripsi</th>
                    <th width="180">Dibuat</th>
                    @if(in_array(auth()->user()->role->nama_role, ['kepala', 'owner']))
                        <th width="180">Aksi</th>
                    @endif
                </tr>
            </thead>
            <tbody>
                @forelse($kategori as $item)
                    <tr>
                        <td><span class="badge">#{{ $item->id_kategori }}</span></td>
                        <td>
                            <strong>{{ $item->nama_kategori }}</strong>
                        </td>
                        <td>{{ $item->deskripsi ?: '-' }}</td>
                        <td>{{ $item->created_at ? $item->created_at->format('d M Y H:i') : '-' }}</td>

                        @if(in_array(auth()->user()->role->nama_role, ['kepala', 'owner']))
                            <td>
                                <div class="actions">
                                    <a href="{{ route('kategori-menu.edit', $item->id_kategori) }}" class="btn btn-light">Edit</a>

                                    <form action="{{ route('kategori-menu.destroy', $item->id_kategori) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus kategori ini?')">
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
                        <td colspan="{{ in_array(auth()->user()->role->nama_role, ['kepala', 'owner']) ? 5 : 4 }}">
                            <div class="empty-state">
                                <h3>Belum ada data kategori</h3>
                                <p>Tambahkan kategori pertama untuk mulai mengelola menu kedai.</p>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="pagination">
        {{ $kategori->links() }}
    </div>
</div>
@endsection