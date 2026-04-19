@extends('layouts.app')

@section('title', 'Laporan Penjualan')
@section('page_title', 'Laporan Penjualan')
@section('page_subtitle', 'Pantau transaksi penjualan berdasarkan periode dan metode pembayaran.')

@section('content')
<div class="card">
    <form method="GET" action="{{ route('laporan.penjualan') }}" class="form-grid">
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
                <label class="label">Metode Bayar</label>
                <select name="metode_bayar" class="select">
                    <option value="">Semua</option>
                    <option value="cash" {{ $metodeBayar == 'cash' ? 'selected' : '' }}>Cash</option>
                    <option value="qris" {{ $metodeBayar == 'qris' ? 'selected' : '' }}>QRIS</option>
                    <option value="debit" {{ $metodeBayar == 'debit' ? 'selected' : '' }}>Debit</option>
                    <option value="transfer" {{ $metodeBayar == 'transfer' ? 'selected' : '' }}>Transfer</option>
                </select>
            </div>
        </div>

        <div class="footer-actions">
            <button type="submit" class="btn btn-primary">Tampilkan</button>
            <a href="{{ route('laporan.penjualan') }}" class="btn btn-light">Reset</a>
            @if(in_array(auth()->user()->role->nama_role, ['kepala', 'owner']))
                <a href="{{ route('laporan.penjualan.export.excel', request()->query()) }}" class="btn btn-success">
                    Export Excel
                </a>
                <a href="{{ route('laporan.penjualan.export.pdf', request()->query()) }}" class="btn btn-light">
                    Export PDF
                </a>
            @endif
        </div>
    </form>
</div>

<div style="display:grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap:18px; margin-top:18px;">
    <div class="card">
        <div class="badge">Total Penjualan</div>
        <h2 style="margin:14px 0 8px;">Rp {{ number_format($totalPenjualan, 0, ',', '.') }}</h2>
        <p style="color:var(--muted); margin:0;">Akumulasi transaksi sesuai filter.</p>
    </div>

    <div class="card">
        <div class="badge">Jumlah Transaksi</div>
        <h2 style="margin:14px 0 8px;">{{ $jumlahTransaksi }}</h2>
        <p style="color:var(--muted); margin:0;">Total transaksi yang tercatat.</p>
    </div>

    <div class="card">
        <div class="badge">Rata-rata / Transaksi</div>
        <h2 style="margin:14px 0 8px;">Rp {{ number_format($rataRataTransaksi, 0, ',', '.') }}</h2>
        <p style="color:var(--muted); margin:0;">Nilai rata-rata setiap transaksi.</p>
    </div>
</div>

<div class="card" style="margin-top:18px;">
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Tanggal</th>
                    <th>Kasir</th>
                    <th>Jumlah Item</th>
                    <th>Metode Bayar</th>
                    <th>Total</th>
                    <th>Catatan</th>
                </tr>
            </thead>
            <tbody>
                @forelse($penjualan as $item)
                    <tr>
                        <td><span class="badge">#{{ $item->id_penjualan }}</span></td>
                        <td>{{ \Carbon\Carbon::parse($item->tanggal_penjualan)->format('d M Y') }}</td>
                        <td>{{ $item->user->nama_user ?? '-' }}</td>
                        <td>{{ $item->details->count() }} item</td>
                        <td><span class="badge">{{ strtoupper($item->metode_bayar) }}</span></td>
                        <td>Rp {{ number_format($item->total_penjualan, 0, ',', '.') }}</td>
                        <td>{{ $item->catatan ?: '-' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7">
                            <div class="empty-state">
                                <h3>Tidak ada data penjualan</h3>
                                <p>Coba ubah filter laporan.</p>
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