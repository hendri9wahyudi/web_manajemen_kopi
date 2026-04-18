@extends('layouts.app')

@section('title', 'Bahan Baku')
@section('page_title', 'Bahan Baku')
@section('page_subtitle', 'Kelola stok bahan baku kedai agar operasional tetap terjaga.')

@section('content')
<div class="card">
    <div class="toolbar">
        <form method="GET" action="{{ route('bahan-baku.index') }}" class="search-form">
            <input
                type="text"
                name="q"
                class="input"
                placeholder="Cari nama bahan, satuan, stok, atau harga..."
                value="{{ $q }}"
                style="min-width: 280px;"
            >
            <button type="submit" class="btn btn-light">Cari</button>
        </form>

        @if(in_array(auth()->user()->role->nama_role, ['kepala', 'owner']))
            <a href="{{ route('bahan-baku.create') }}" class="btn btn-primary">+ Tambah Bahan</a>
        @endif
    </div>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th width="80">ID</th>
                    <th>Nama Bahan</th>
                    <th>Satuan</th>
                    <th>Stok</th>
                    <th>Stok Minimum</th>
                    <th>Harga Beli Default</th>
                    <th>Status</th>
                    @if(in_array(auth()->user()->role->nama_role, ['kepala', 'owner']))
                        <th width="180">Aksi</th>
                    @endif
                </tr>
            </thead>
            <tbody>
                @forelse($bahanBaku as $item)
                    <tr>
                        <td><span class="badge">#{{ $item->id_bahan }}</span></td>
                        <td><strong>{{ $item->nama_bahan }}</strong></td>
                        <td>{{ $item->satuan->nama_satuan ?? '-' }}</td>
                        <td>{{ rtrim(rtrim(number_format($item->stok, 2, ',', '.'), '0'), ',') }}</td>
                        <td>{{ rtrim(rtrim(number_format($item->stok_minimum, 2, ',', '.'), '0'), ',') }}</td>
                        <td>Rp {{ number_format($item->harga_beli_default, 0, ',', '.') }}</td>
                        <td>
                            @if($item->stok <= $item->stok_minimum)
                                <span class="badge" style="background:#fff1f1; color:#b84c4c;">Stok Menipis</span>
                            @else
                                <span class="badge" style="background:#eaf8ef; color:#2f7d4a;">Aman</span>
                            @endif
                        </td>

                        @if(in_array(auth()->user()->role->nama_role, ['kepala', 'owner']))
                            <td>
                                <div class="actions">
                                    <a href="{{ route('bahan-baku.edit', $item->id_bahan) }}" class="btn btn-light">Edit</a>

                                    <form action="{{ route('bahan-baku.destroy', $item->id_bahan) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus bahan baku ini?')">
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
                                <h3>Belum ada data bahan baku</h3>
                                <p>Tambahkan bahan baku untuk mulai memantau stok operasional kedai.</p>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="pagination">
        {{ $bahanBaku->links() }}
    </div>
</div>
@endsection