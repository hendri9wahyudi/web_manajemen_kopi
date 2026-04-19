@extends('layouts.app')

@section('title', 'Laporan Stok Menipis')
@section('page_title', 'Laporan Stok Menipis')
@section('page_subtitle', 'Pantau bahan baku yang sudah mencapai atau melewati batas minimum stok.')

@section('content')
<div class="card">
    <form method="GET" action="{{ route('laporan.stok-menipis') }}" class="search-form">
        <input
            type="text"
            name="q"
            class="input"
            placeholder="Cari nama bahan atau satuan..."
            value="{{ $q }}"
            style="min-width: 280px;"
        >
        <button type="submit" class="btn btn-primary">Cari</button>
        <a href="{{ route('laporan.stok-menipis') }}" class="btn btn-light">Reset</a>
            @if(in_array(auth()->user()->role->nama_role, ['kepala', 'owner']))
                <a href="{{ route('laporan.stok-menipis.export.excel', request()->query()) }}" class="btn btn-success">
                    Export Excel
                </a>
                <a href="{{ route('laporan.stok-menipis.export.pdf', request()->query()) }}" class="btn btn-light">
                    Export PDF
                </a>
            @endif
    </form>
</div>

<div style="display:grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap:18px; margin-top:18px;">
    <div class="card">
        <div class="badge">Jumlah Item Menipis</div>
        <h2 style="margin:14px 0 8px;">{{ $jumlahItemMenipis }}</h2>
        <p style="color:var(--muted); margin:0;">Total bahan baku dengan stok kritis.</p>
    </div>

    <div class="card">
        <div class="badge">Estimasi Nilai Stok</div>
        <h2 style="margin:14px 0 8px;">Rp {{ number_format($totalNilaiDefault, 0, ',', '.') }}</h2>
        <p style="color:var(--muted); margin:0;">Perkiraan nilai stok berdasarkan harga beli default.</p>
    </div>
</div>

<div class="card" style="margin-top:18px;">
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nama Bahan</th>
                    <th>Satuan</th>
                    <th>Stok</th>
                    <th>Stok Minimum</th>
                    <th>Harga Beli Default</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($stokMenipis as $item)
                    <tr>
                        <td><span class="badge">#{{ $item->id_bahan }}</span></td>
                        <td><strong>{{ $item->nama_bahan }}</strong></td>
                        <td>{{ $item->satuan->nama_satuan ?? '-' }}</td>
                        <td>{{ rtrim(rtrim(number_format($item->stok, 2, ',', '.'), '0'), ',') }}</td>
                        <td>{{ rtrim(rtrim(number_format($item->stok_minimum, 2, ',', '.'), '0'), ',') }}</td>
                        <td>Rp {{ number_format($item->harga_beli_default, 0, ',', '.') }}</td>
                        <td>
                            <span class="badge" style="background:#fff1f1; color:#b84c4c;">Stok Menipis</span>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7">
                            <div class="empty-state">
                                <h3>Tidak ada stok menipis</h3>
                                <p>Semua bahan baku masih dalam kondisi aman.</p>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="pagination">
        {{ $stokMenipis->links() }}
    </div>
</div>
@endsection