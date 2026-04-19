@extends('layouts.app')

@section('title', 'Laporan Pembelian')
@section('page_title', 'Laporan Pembelian')
@section('page_subtitle', 'Pantau pembelian/restok bahan berdasarkan periode dan supplier.')

@section('content')
<div class="card">
    <form method="GET" action="{{ route('laporan.pembelian') }}" class="form-grid">
        <div style="display:grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap:16px;">
            <div>
                <label class="label">Tanggal Mulai</label>
                <input type="date" name="tanggal_mulai" class="input" value="{{ $tanggalMulai }}">
            </div>

            <div>
                <label class="label">Tanggal Selesai</label>
                <input type="date" name="tanggal_selesai" class="input" value="{{ $tanggalSelesai }}">
            </div>

            <div>
                <label class="label">Supplier</label>
                <input type="text" name="supplier" class="input" value="{{ $supplier }}" placeholder="Cari nama supplier...">
            </div>
        </div>

        <div class="footer-actions">
            <button type="submit" class="btn btn-primary">Tampilkan</button>
            <a href="{{ route('laporan.pembelian') }}" class="btn btn-light">Reset</a>
            @if(in_array(auth()->user()->role->nama_role, ['kepala', 'owner']))
                <a href="{{ route('laporan.pembelian.export.excel', request()->query()) }}" class="btn btn-success">
                    Export Excel
                </a>
                <a href="{{ route('laporan.pembelian.export.pdf', request()->query()) }}" class="btn btn-light">
                    Export PDF
                </a>
            @endif
        </div>
    </form>
</div>

<div style="display:grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap:18px; margin-top:18px;">
    <div class="card">
        <div class="badge">Total Pembelian</div>
        <h2 style="margin:14px 0 8px;">Rp {{ number_format($totalPembelian, 0, ',', '.') }}</h2>
        <p style="color:var(--muted); margin:0;">Akumulasi pembelian sesuai filter.</p>
    </div>

    <div class="card">
        <div class="badge">Jumlah Transaksi</div>
        <h2 style="margin:14px 0 8px;">{{ $jumlahTransaksi }}</h2>
        <p style="color:var(--muted); margin:0;">Total transaksi pembelian.</p>
    </div>

    <div class="card">
        <div class="badge">Rata-rata / Pembelian</div>
        <h2 style="margin:14px 0 8px;">Rp {{ number_format($rataRataPembelian, 0, ',', '.') }}</h2>
        <p style="color:var(--muted); margin:0;">Nilai rata-rata setiap pembelian.</p>
    </div>
</div>

<div class="card" style="margin-top:18px;">
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Tanggal</th>
                    <th>Supplier</th>
                    <th>Input Oleh</th>
                    <th>Jumlah Item</th>
                    <th>Total</th>
                    <th>Catatan</th>
                </tr>
            </thead>
            <tbody>
                @forelse($pembelian as $item)
                    <tr>
                        <td><span class="badge">#{{ $item->id_pembelian }}</span></td>
                        <td>{{ \Carbon\Carbon::parse($item->tanggal_pembelian)->format('d M Y') }}</td>
                        <td>{{ $item->supplier->nama_supplier ?? '-' }}</td>
                        <td>{{ $item->user->nama_user ?? '-' }}</td>
                        <td>{{ $item->details->count() }} item</td>
                        <td>Rp {{ number_format($item->total_pembelian, 0, ',', '.') }}</td>
                        <td>{{ $item->catatan ?: '-' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7">
                            <div class="empty-state">
                                <h3>Tidak ada data pembelian</h3>
                                <p>Coba ubah filter laporan.</p>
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