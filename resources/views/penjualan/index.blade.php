@extends('layouts.app')

@section('title', 'Penjualan')
@section('page_title', 'Penjualan')
@section('page_subtitle', 'Catat transaksi penjualan menu harian kedai dengan tampilan yang rapi.')

@section('content')
<div class="card">
    <div class="toolbar">
        <form method="GET" action="{{ route('penjualan.index') }}" class="search-form">
            <input
                type="text"
                name="q"
                class="input"
                placeholder="Cari kasir, tanggal, metode bayar, total, atau catatan..."
                value="{{ $q }}"
                style="min-width: 280px;"
            >
            <button type="submit" class="btn btn-light">Cari</button>
        </form>

        @if(in_array(auth()->user()->role->nama_role, ['staff', 'kepala']))
            <a href="{{ route('penjualan.create') }}" class="btn btn-primary">+ Tambah Penjualan</a>
        @endif
    </div>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th width="80">ID</th>
                    <th>Tanggal</th>
                    <th>Kasir</th>
                    <th>Jumlah Item</th>
                    <th>Metode Bayar</th>
                    <th>Total</th>
                    <th>Catatan</th>
                    @if(in_array(auth()->user()->role->nama_role, ['staff', 'kepala']))
                        <th width="180">Aksi</th>
                    @endif
                </tr>
            </thead>
            <tbody>
                @forelse($penjualan as $item)
                    <tr>
                        <td><span class="badge">#{{ $item->id_penjualan }}</span></td>
                        <td>{{ $item->tanggal_penjualan ? \Carbon\Carbon::parse($item->tanggal_penjualan)->format('d M Y') : '-' }}</td>
                        <td><strong>{{ $item->user->nama_user ?? '-' }}</strong></td>
                        <td>{{ $item->details->count() }} item</td>
                        <td>
                            <span class="badge">
                                {{ strtoupper($item->metode_bayar) }}
                            </span>
                        </td>
                        <td>Rp {{ number_format($item->total_penjualan, 0, ',', '.') }}</td>
                        <td>{{ $item->catatan ?: '-' }}</td>

                        @if(in_array(auth()->user()->role->nama_role, ['staff', 'kepala']))
                            <td>
                                <div class="actions">
                                    <a href="{{ route('penjualan.nota', $item->id_penjualan) }}" class="btn btn-light" target="_blank">Nota</a>
                                    <a href="{{ route('penjualan.edit', $item->id_penjualan) }}" class="btn btn-light">Edit</a>

                                    <form action="{{ route('penjualan.destroy', $item->id_penjualan) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus transaksi penjualan ini?')">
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
                        <td colspan="{{ in_array(auth()->user()->role->nama_role, ['staff', 'kepala']) ? 8 : 7 }}">
                            <div class="empty-state">
                                <h3>Belum ada data penjualan</h3>
                                <p>Tambahkan transaksi penjualan pertama untuk mulai mencatat operasional kedai.</p>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="pagination">
        {{ $penjualan->links() }}
    </div>
</div>
@endsection