@extends('layouts.app')

@section('title', 'Pembelian / Restok')
@section('page_title', 'Pembelian / Restok Bahan')
@section('page_subtitle', 'Catat pembelian bahan baku dan sinkronkan stok secara otomatis.')

@section('content')
<div class="card">
    <div class="toolbar">
        <form method="GET" action="{{ route('pembelian.index') }}" class="search-form">
            <input
                type="text"
                name="q"
                class="input"
                placeholder="Cari supplier, user, tanggal, total, atau catatan..."
                value="{{ $q }}"
                style="min-width: 280px;"
            >
            <button type="submit" class="btn btn-light">Cari</button>
        </form>

        @if(in_array(auth()->user()->role->nama_role, ['kepala', 'owner']))
            <a href="{{ route('pembelian.create') }}" class="btn btn-primary">+ Tambah Pembelian</a>
        @endif
    </div>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th width="80">ID</th>
                    <th>Tanggal</th>
                    <th>Supplier</th>
                    <th>Input Oleh</th>
                    <th>Jumlah Item</th>
                    <th>Total</th>
                    <th>Catatan</th>
                    @if(in_array(auth()->user()->role->nama_role, ['kepala', 'owner']))
                        <th width="180">Aksi</th>
                    @endif
                </tr>
            </thead>
            <tbody>
                @forelse($pembelian as $item)
                    <tr>
                        <td><span class="badge">#{{ $item->id_pembelian }}</span></td>
                        <td>{{ $item->tanggal_pembelian ? \Carbon\Carbon::parse($item->tanggal_pembelian)->format('d M Y') : '-' }}</td>
                        <td><strong>{{ $item->supplier->nama_supplier ?? '-' }}</strong></td>
                        <td>{{ $item->user->nama_user ?? '-' }}</td>
                        <td>{{ $item->details->count() }} item</td>
                        <td>Rp {{ number_format($item->total_pembelian, 0, ',', '.') }}</td>
                        <td>{{ $item->catatan ?: '-' }}</td>

                        @if(in_array(auth()->user()->role->nama_role, ['kepala', 'owner']))
                            <td>
                                <div class="actions">
                                    <a href="{{ route('pembelian.edit', $item->id_pembelian) }}" class="btn btn-light">Edit</a>

                                    <form action="{{ route('pembelian.destroy', $item->id_pembelian) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus pembelian ini? Stok akan dikurangi kembali.')">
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
                                <h3>Belum ada data pembelian</h3>
                                <p>Tambahkan transaksi pembelian pertama untuk mulai menambah stok bahan baku.</p>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="pagination">
        {{ $pembelian->links() }}
    </div>
</div>
@endsection