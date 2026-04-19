<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>{{ $title }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; color: #2d221c; }
        h1 { margin-bottom: 6px; }
        .meta { margin-bottom: 16px; color: #555; }
        .summary { margin-bottom: 16px; }
        .summary p { margin: 4px 0; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #cfc7bf; padding: 8px; text-align: left; vertical-align: top; }
        th { background: #f2ebe4; }
    </style>
</head>
<body>
    <h1>{{ $title }}</h1>
    <div class="meta">
        Periode:
        {{ $tanggalMulai ?: '-' }} s/d {{ $tanggalSelesai ?: '-' }} |
        Supplier: {{ $supplier ?: 'Semua' }}
    </div>

    <div class="summary">
        <p><strong>Total Pembelian:</strong> Rp {{ number_format($totalPembelian, 0, ',', '.') }}</p>
        <p><strong>Jumlah Transaksi:</strong> {{ $jumlahTransaksi }}</p>
        <p><strong>Rata-rata / Pembelian:</strong> Rp {{ number_format($rataRataPembelian, 0, ',', '.') }}</p>
    </div>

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
            @foreach($rows as $item)
                <tr>
                    <td>{{ $item->id_pembelian }}</td>
                    <td>{{ \Carbon\Carbon::parse($item->tanggal_pembelian)->format('d-m-Y') }}</td>
                    <td>{{ $item->supplier->nama_supplier ?? '-' }}</td>
                    <td>{{ $item->user->nama_user ?? '-' }}</td>
                    <td>{{ $item->details->count() }}</td>
                    <td>{{ number_format($item->total_pembelian, 0, ',', '.') }}</td>
                    <td>{{ $item->catatan ?: '-' }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>