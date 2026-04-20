@extends('layouts.app')

@section('title', 'Manajemen User')
@section('page_title', 'Manajemen User')
@section('page_subtitle', 'Kelola akun pengguna sesuai struktur operasional kedai.')

@section('content')
<div class="card">
    <div class="toolbar">
        <form method="GET" action="{{ route('manajemen-user.index') }}" class="search-form">
            <input
                type="text"
                name="q"
                class="input"
                placeholder="Cari nama, username, email, role, atau status..."
                value="{{ $q }}"
                style="min-width: 280px;"
            >
            <button type="submit" class="btn btn-light">Cari</button>
        </form>

        @if(auth()->user()->role->nama_role === 'owner')
            <a href="{{ route('manajemen-user.create') }}" class="btn btn-primary">+ Tambah User</a>
        @endif
    </div>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nama</th>
                    <th>Username</th>
                    <th>Email</th>
                    <th>No. HP</th>
                    <th>Role</th>
                    <th>Status</th>
                    <th>Dibuat</th>
                    @if(auth()->user()->role->nama_role === 'owner')
                        <th width="180">Aksi</th>
                    @endif
                </tr>
            </thead>
            <tbody>
                @forelse($users as $item)
                    <tr>
                        <td><span class="badge">#{{ $item->id_user }}</span></td>
                        <td><strong>{{ $item->nama_user }}</strong></td>
                        <td>{{ $item->username }}</td>
                        <td>{{ $item->email }}</td>
                        <td>{{ $item->no_hp ?: '-' }}</td>
                        <td>{{ $item->role->nama_role ?? '-' }}</td>
                        <td>
                            @if($item->status_user === 'aktif')
                                <span class="badge" style="background:#eaf8ef; color:#2f7d4a;">Aktif</span>
                            @else
                                <span class="badge" style="background:#fff1f1; color:#b84c4c;">Nonaktif</span>
                            @endif
                        </td>
                        <td>{{ $item->created_at ? $item->created_at->format('d M Y H:i') : '-' }}</td>

                        @if(auth()->user()->role->nama_role === 'owner')
                            <td>
                                <div class="actions">
                                    <a href="{{ route('manajemen-user.edit', $item->id_user) }}" class="btn btn-light">Edit</a>

                                    <form action="{{ route('manajemen-user.destroy', $item->id_user) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus user ini?')">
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
                        <td colspan="{{ auth()->user()->role->nama_role === 'owner' ? 9 : 8 }}">
                            <div class="empty-state">
                                <h3>Belum ada data user</h3>
                                <p>Tambahkan user baru untuk mulai mengelola akses sistem.</p>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="pagination">
        {{ $users->links() }}
    </div>
</div>
@endsection