@extends('layouts.app')

@section('title', 'Menu')
@section('page_title', 'Menu')
@section('page_subtitle', 'Kelola daftar menu kedai dengan tampilan yang rapi dan mudah dipantau.')

@section('content')
<div class="card">
    <div class="toolbar">
        <form method="GET" action="{{ route('menu.index') }}" class="search-form">
            <input
                type="text"
                name="q"
                class="input"
                placeholder="Cari nama menu, kategori, harga, atau deskripsi..."
                value="{{ $q }}"
                style="min-width: 280px;"
            >
            <button type="submit" class="btn btn-light">Cari</button>
        </form>

        @if(in_array(auth()->user()->role->nama_role, ['kepala', 'owner']))
            <a href="{{ route('menu.create') }}" class="btn btn-primary">+ Tambah Menu</a>
        @endif
    </div>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th width="80">ID</th>
                    <th width="90">Foto</th>
                    <th>Nama Menu</th>
                    <th>Kategori</th>
                    <th>Harga</th>
                    <th>Status</th>
                    <th>Deskripsi</th>
                    @if(in_array(auth()->user()->role->nama_role, ['kepala', 'owner']))
                        <th width="180">Aksi</th>
                    @endif
                </tr>
            </thead>
            <tbody>
                @forelse($menus as $item)
                    <tr>
                        <td><span class="badge">#{{ $item->id_menu }}</span></td>
                        <td>
                            @if($item->foto_menu)
                                <img
                                    src="{{ asset('storage/' . $item->foto_menu) }}"
                                    alt="{{ $item->nama_menu }}"
                                    style="width:56px; height:56px; object-fit:cover; border-radius:14px; border:1px solid var(--line);"
                                >
                            @else
                                <div style="width:56px; height:56px; border-radius:14px; display:grid; place-items:center; background:#f3ebe3; color:#8b6a54; border:1px solid var(--line);">
                                    ☕
                                </div>
                            @endif
                        </td>
                        <td>
                            <strong>{{ $item->nama_menu }}</strong>
                        </td>
                        <td>{{ $item->kategori->nama_kategori ?? '-' }}</td>
                        <td>Rp {{ number_format($item->harga, 0, ',', '.') }}</td>
                        <td>
                            @if($item->status_menu === 'tersedia')
                                <span class="badge" style="background:#eaf8ef; color:#2f7d4a;">Tersedia</span>
                            @else
                                <span class="badge" style="background:#fff1f1; color:#b84c4c;">Habis</span>
                            @endif
                        </td>
                        <td>{{ $item->deskripsi ?: '-' }}</td>

                        @if(in_array(auth()->user()->role->nama_role, ['kepala', 'owner']))
                            <td>
                                <div class="actions">
                                    <a href="{{ route('menu.edit', $item->id_menu) }}" class="btn btn-light">Edit</a>

                                    <form action="{{ route('menu.destroy', $item->id_menu) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus menu ini?')">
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
                        <td colspan="{{ in_array(auth()->user()->role->nama_role, ['kepala', 'owner']) ? 8 : 7 }}">
                            <div class="empty-state">
                                <h3>Belum ada data menu</h3>
                                <p>Tambahkan menu pertama untuk mulai mengelola daftar sajian kedai.</p>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="pagination">
        {{ $menus->links() }}
    </div>
</div>
@endsection