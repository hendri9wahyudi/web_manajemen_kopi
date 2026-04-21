<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nota Penjualan #{{ $penjualan->id_penjualan }}</title>
    <style>
        :root{
            --bg:#f6f1eb;
            --card:#ffffff;
            --line:#e7ddd2;
            --text:#2d221c;
            --muted:#7c6b60;
            --primary:#6f4e37;
        }

        *{ box-sizing:border-box; }

        body{
            margin:0;
            font-family: "Segoe UI", Arial, sans-serif;
            background:var(--bg);
            color:var(--text);
            padding:24px;
        }

        .screen-actions{
            display:flex;
            gap:12px;
            justify-content:center;
            margin-bottom:20px;
            flex-wrap:wrap;
        }

        .btn{
            border:none;
            border-radius:14px;
            padding:12px 16px;
            cursor:pointer;
            font-weight:600;
            text-decoration:none;
            display:inline-flex;
            align-items:center;
            gap:8px;
        }

        .btn-primary{
            background:linear-gradient(135deg, #7b583f, #5f412f);
            color:#fff;
        }

        .btn-light{
            background:#fff;
            color:var(--text);
            border:1px solid var(--line);
        }

        .receipt{
            max-width:420px;
            margin:0 auto;
            background:var(--card);
            border:1px solid var(--line);
            border-radius:24px;
            padding:24px;
            box-shadow:0 10px 30px rgba(83,55,35,.10);
        }

        .brand{
            text-align:center;
            margin-bottom:18px;
        }

        .brand h1{
            margin:0;
            font-size:24px;
            color:var(--primary);
        }

        .brand p{
            margin:6px 0 0;
            color:var(--muted);
            font-size:13px;
        }

        .divider{
            border-top:1px dashed #cdbdad;
            margin:18px 0;
        }

        .meta{
            display:grid;
            gap:8px;
            font-size:14px;
        }

        .meta-row{
            display:flex;
            justify-content:space-between;
            gap:12px;
        }

        .meta-label{
            color:var(--muted);
        }

        table{
            width:100%;
            border-collapse:collapse;
            font-size:14px;
        }

        th, td{
            padding:10px 6px;
            border-bottom:1px solid #efe6dc;
            vertical-align:top;
        }

        th{
            text-align:left;
            color:var(--muted);
            font-size:12px;
            text-transform:uppercase;
            letter-spacing:.04em;
        }

        .item-name{
            font-weight:600;
        }

        .item-sub{
            font-size:12px;
            color:var(--muted);
            margin-top:2px;
        }

        .text-right{
            text-align:right;
        }

        .total-box{
            margin-top:16px;
            display:grid;
            gap:8px;
            font-size:14px;
        }

        .total-row{
            display:flex;
            justify-content:space-between;
            gap:12px;
        }

        .grand-total{
            font-size:18px;
            font-weight:700;
            color:var(--primary);
        }

        .footer{
            text-align:center;
            margin-top:20px;
            font-size:13px;
            color:var(--muted);
        }

        @media print{
            body{
                background:#fff;
                padding:0;
            }

            .screen-actions{
                display:none !important;
            }

            .receipt{
                max-width:none;
                width:100%;
                border:none;
                box-shadow:none;
                border-radius:0;
                margin:0;
                padding:0;
            }

            @page{
                margin:12mm;
            }
        }
    </style>
</head>
<body>
    <div class="screen-actions">
        <button onclick="window.print()" class="btn btn-primary">Print Nota</button>
        <a href="{{ route('penjualan.index') }}" class="btn btn-light">Kembali</a>
    </div>

    <div class="receipt">
        <div class="brand">
            <h1>Kopi Oemah Tentrem</h1>
            <p>Nota Transaksi Penjualan</p>
        </div>

        <div class="divider"></div>

        <div class="meta">
            <div class="meta-row">
                <span class="meta-label">No. Nota</span>
                <strong>#{{ $penjualan->id_penjualan }}</strong>
            </div>
            <div class="meta-row">
                <span class="meta-label">Tanggal</span>
                <strong>{{ \Carbon\Carbon::parse($penjualan->tanggal_penjualan)->format('d M Y') }}</strong>
            </div>
            <div class="meta-row">
                <span class="meta-label">Kasir</span>
                <strong>{{ $penjualan->user->nama_user ?? '-' }}</strong>
            </div>
            <div class="meta-row">
                <span class="meta-label">Metode Bayar</span>
                <strong>{{ strtoupper($penjualan->metode_bayar) }}</strong>
            </div>
        </div>

        <div class="divider"></div>

        <table>
            <thead>
                <tr>
                    <th>Item</th>
                    <th class="text-right">Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @foreach($penjualan->details as $detail)
                    <tr>
                        <td>
                            <div class="item-name">{{ $detail->menu->nama_menu ?? '-' }}</div>
                            <div class="item-sub">
                                {{ $detail->qty }} x Rp {{ number_format($detail->harga, 0, ',', '.') }}
                            </div>
                        </td>
                        <td class="text-right">
                            Rp {{ number_format($detail->subtotal, 0, ',', '.') }}
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="divider"></div>

        <div class="total-box">
            <div class="total-row grand-total">
                <span>Total</span>
                <span>Rp {{ number_format($penjualan->total_penjualan, 0, ',', '.') }}</span>
            </div>
        </div>

        @if($penjualan->catatan)
            <div class="divider"></div>
            <div style="font-size:14px;">
                <strong>Catatan:</strong><br>
                <span style="color:var(--muted);">{{ $penjualan->catatan }}</span>
            </div>
        @endif

        <div class="footer">
            Terima kasih telah bertransaksi<br>
            Kopi Oemah Tentrem
        </div>
    </div>
</body>
</html>