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
        Pencarian: {{ $q ?: 'Semua bahan baku' }}
    </div>

    <div class="summary">
        <p><strong>Jumlah Item Menipis:</strong> {{ $jumlahItemMenipis }}</p>
        <p><strong>Estimasi Nilai Stok:</strong> Rp {{ number_format($totalNilaiDefault, 0, ',', '.') }}</p>
    </div>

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
            @foreach($rows as $item)
                <tr>
                    <td>{{ $item->id_bahan }}</td>
                    <td>{{ $item->nama_bahan }}</td>
                    <td>{{ $item->satuan->nama_satuan ?? '-' }}</td>
                    <td>{{ rtrim(rtrim(number_format($item->stok, 2, ',', '.'), '0'), ',') }}</td>
                    <td>{{ rtrim(rtrim(number_format($item->stok_minimum, 2, ',', '.'), '0'), ',') }}</td>
                    <td>{{ number_format($item->harga_beli_default, 0, ',', '.') }}</td>
                    <td>Stok Menipis</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>