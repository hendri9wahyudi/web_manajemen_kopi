@extends('layouts.app')

@section('title', 'Resep Menu')
@section('page_title', 'Resep Menu')
@section('page_subtitle', 'Kelola komposisi bahan baku untuk setiap menu agar stok otomatis sinkron saat penjualan.')

@section('content')
<div class="card">
    <div class="toolbar">
        <form method="GET" action="{{ route('resep-menu.index') }}" class="search-form">
            <input
                type="text"
                name="q"
                class="input"
                placeholder="Cari nama menu atau kategori..."
                value="{{ $q }}"
                style="min-width: 280px;"
            >
            <button type="submit" class="btn btn-light">Cari</button>
        </form>

        @if(in_array(auth()->user()->role->nama_role, ['kepala', 'owner']))
            <a href="{{ route('resep-menu.create') }}" class="btn btn-primary">+ Tambah Resep</a>
        @endif
    </div>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Menu</th>
                    <th>Kategori</th>
                    <th>Jumlah Bahan</th>
                    <th>Komposisi Resep</th>
                    @if(in_array(auth()->user()->role->nama_role, ['kepala', 'owner']))
                        <th width="220">Aksi</th>
                    @endif
                </tr>
            </thead>
            <tbody>
                @forelse($menus as $menu)
                    <tr>
                        <td><span class="badge">#{{ $menu->id_menu }}</span></td>
                        <td><strong>{{ $menu->nama_menu }}</strong></td>
                        <td>{{ $menu->kategori->nama_kategori ?? '-' }}</td>
                        <td>{{ $menu->resepMenu->count() }} bahan</td>
                        <td>
                            @if($menu->resepMenu->count())
                                <ul style="margin:0; padding-left:18px;">
                                    @foreach($menu->resepMenu as $resep)
                                        <li>
                                            {{ $resep->bahan->nama_bahan ?? '-' }}
                                            — {{ rtrim(rtrim(number_format($resep->qty_pakai, 2, ',', '.'), '0'), ',') }}
                                            {{ $resep->bahan->satuan->nama_satuan ?? '' }}
                                        </li>
                                    @endforeach
                                </ul>
                            @else
                                <span style="color:var(--muted);">Belum ada resep</span>
                            @endif
                        </td>

                        @if(in_array(auth()->user()->role->nama_role, ['kepala', 'owner']))
                            <td>
                                <div class="actions">
                                    @if($menu->resepMenu->count())
                                        <a href="{{ route('resep-menu.edit', $menu->id_menu) }}" class="btn btn-light">Edit</a>

                                        <form method="POST" action="{{ route('resep-menu.destroy', $menu->id_menu) }}" onsubmit="return confirm('Yakin ingin menghapus resep menu ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger">Hapus</button>
                                        </form>
                                    @else
                                        <a href="{{ route('resep-menu.create', ['menu' => $menu->id_menu]) }}" class="btn btn-primary">Buat Resep</a>
                                    @endif
                                </div>
                            </td>
                        @endif
                    </tr>
                @empty
                    <tr>
                        <td colspan="{{ in_array(auth()->user()->role->nama_role, ['kepala', 'owner']) ? 6 : 5 }}">
                            <div class="empty-state">
                                <h3>Belum ada data menu</h3>
                                <p>Tambahkan menu terlebih dahulu sebelum membuat resep.</p>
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