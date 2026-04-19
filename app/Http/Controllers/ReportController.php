<?php

namespace App\Http\Controllers;

use App\Exports\PenjualanReportExport;
use App\Exports\PembelianReportExport;
use App\Exports\StokMenipisReportExport;
use App\Models\Penjualan;
use App\Models\Pembelian;
use App\Models\BahanBaku;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class ReportController extends Controller
{
    public function penjualan(Request $request)
    {
        [$query, $tanggalMulai, $tanggalSelesai, $metodeBayar] = $this->penjualanQuery($request);

        $totalPenjualan = (clone $query)->sum('total_penjualan');
        $jumlahTransaksi = (clone $query)->count();
        $rataRataTransaksi = $jumlahTransaksi > 0 ? $totalPenjualan / $jumlahTransaksi : 0;

        $penjualan = $query->orderBy('tanggal_penjualan', 'desc')
            ->orderBy('id_penjualan', 'desc')
            ->paginate(10)
            ->withQueryString();

        return view('laporan.penjualan', compact(
            'penjualan',
            'tanggalMulai',
            'tanggalSelesai',
            'metodeBayar',
            'totalPenjualan',
            'jumlahTransaksi',
            'rataRataTransaksi'
        ));
    }

    public function exportPenjualanExcel(Request $request)
    {
        [$query, $tanggalMulai, $tanggalSelesai, $metodeBayar] = $this->penjualanQuery($request);

        $rows = $query->orderBy('tanggal_penjualan', 'desc')
            ->orderBy('id_penjualan', 'desc')
            ->get();

        $totalPenjualan = $rows->sum('total_penjualan');
        $jumlahTransaksi = $rows->count();
        $rataRataTransaksi = $jumlahTransaksi > 0 ? $totalPenjualan / $jumlahTransaksi : 0;

        $filename = 'laporan-penjualan-' . now()->format('Ymd-His') . '.xlsx';

        return Excel::download(
            new PenjualanReportExport(
                $rows,
                $tanggalMulai,
                $tanggalSelesai,
                $metodeBayar,
                $totalPenjualan,
                $jumlahTransaksi,
                $rataRataTransaksi
            ),
            $filename
        );
    }

    public function exportPenjualanPdf(Request $request)
    {
        [$query, $tanggalMulai, $tanggalSelesai, $metodeBayar] = $this->penjualanQuery($request);

        $rows = $query->orderBy('tanggal_penjualan', 'desc')
            ->orderBy('id_penjualan', 'desc')
            ->get();

        $totalPenjualan = $rows->sum('total_penjualan');
        $jumlahTransaksi = $rows->count();
        $rataRataTransaksi = $jumlahTransaksi > 0 ? $totalPenjualan / $jumlahTransaksi : 0;

        $filename = 'laporan-penjualan-' . now()->format('Ymd-His') . '.pdf';

        $pdf = Pdf::loadView('exports.penjualan', [
            'rows' => $rows,
            'tanggalMulai' => $tanggalMulai,
            'tanggalSelesai' => $tanggalSelesai,
            'metodeBayar' => $metodeBayar,
            'totalPenjualan' => $totalPenjualan,
            'jumlahTransaksi' => $jumlahTransaksi,
            'rataRataTransaksi' => $rataRataTransaksi,
            'title' => 'Laporan Penjualan',
        ]);

        return $pdf->download($filename);
    }

    public function pembelian(Request $request)
    {
        [$query, $tanggalMulai, $tanggalSelesai, $supplier] = $this->pembelianQuery($request);

        $totalPembelian = (clone $query)->sum('total_pembelian');
        $jumlahTransaksi = (clone $query)->count();
        $rataRataPembelian = $jumlahTransaksi > 0 ? $totalPembelian / $jumlahTransaksi : 0;

        $pembelian = $query->orderBy('tanggal_pembelian', 'desc')
            ->orderBy('id_pembelian', 'desc')
            ->paginate(10)
            ->withQueryString();

        return view('laporan.pembelian', compact(
            'pembelian',
            'tanggalMulai',
            'tanggalSelesai',
            'supplier',
            'totalPembelian',
            'jumlahTransaksi',
            'rataRataPembelian'
        ));
    }

    public function exportPembelianExcel(Request $request)
    {
        [$query, $tanggalMulai, $tanggalSelesai, $supplier] = $this->pembelianQuery($request);

        $rows = $query->orderBy('tanggal_pembelian', 'desc')
            ->orderBy('id_pembelian', 'desc')
            ->get();

        $totalPembelian = $rows->sum('total_pembelian');
        $jumlahTransaksi = $rows->count();
        $rataRataPembelian = $jumlahTransaksi > 0 ? $totalPembelian / $jumlahTransaksi : 0;

        $filename = 'laporan-pembelian-' . now()->format('Ymd-His') . '.xlsx';

        return Excel::download(
            new PembelianReportExport(
                $rows,
                $tanggalMulai,
                $tanggalSelesai,
                $supplier,
                $totalPembelian,
                $jumlahTransaksi,
                $rataRataPembelian
            ),
            $filename
        );
    }

    public function exportPembelianPdf(Request $request)
    {
        [$query, $tanggalMulai, $tanggalSelesai, $supplier] = $this->pembelianQuery($request);

        $rows = $query->orderBy('tanggal_pembelian', 'desc')
            ->orderBy('id_pembelian', 'desc')
            ->get();

        $totalPembelian = $rows->sum('total_pembelian');
        $jumlahTransaksi = $rows->count();
        $rataRataPembelian = $jumlahTransaksi > 0 ? $totalPembelian / $jumlahTransaksi : 0;

        $filename = 'laporan-pembelian-' . now()->format('Ymd-His') . '.pdf';

        $pdf = Pdf::loadView('exports.pembelian', [
            'rows' => $rows,
            'tanggalMulai' => $tanggalMulai,
            'tanggalSelesai' => $tanggalSelesai,
            'supplier' => $supplier,
            'totalPembelian' => $totalPembelian,
            'jumlahTransaksi' => $jumlahTransaksi,
            'rataRataPembelian' => $rataRataPembelian,
            'title' => 'Laporan Pembelian',
        ]);

        return $pdf->download($filename);
    }

    public function stokMenipis(Request $request)
    {
        [$query, $q] = $this->stokMenipisQuery($request);

        $jumlahItemMenipis = (clone $query)->count();
        $totalNilaiDefault = (clone $query)->get()->sum(function ($item) {
            return $item->stok * $item->harga_beli_default;
        });

        $stokMenipis = $query->orderBy('stok', 'asc')
            ->orderBy('id_bahan', 'desc')
            ->paginate(10)
            ->withQueryString();

        return view('laporan.stok-menipis', compact(
            'stokMenipis',
            'q',
            'jumlahItemMenipis',
            'totalNilaiDefault'
        ));
    }

    public function exportStokMenipisExcel(Request $request)
    {
        [$query, $q] = $this->stokMenipisQuery($request);

        $rows = $query->orderBy('stok', 'asc')
            ->orderBy('id_bahan', 'desc')
            ->get();

        $jumlahItemMenipis = $rows->count();
        $totalNilaiDefault = $rows->sum(function ($item) {
            return $item->stok * $item->harga_beli_default;
        });

        $filename = 'laporan-stok-menipis-' . now()->format('Ymd-His') . '.xlsx';

        return Excel::download(
            new StokMenipisReportExport(
                $rows,
                $q,
                $jumlahItemMenipis,
                $totalNilaiDefault
            ),
            $filename
        );
    }

    public function exportStokMenipisPdf(Request $request)
    {
        [$query, $q] = $this->stokMenipisQuery($request);

        $rows = $query->orderBy('stok', 'asc')
            ->orderBy('id_bahan', 'desc')
            ->get();

        $jumlahItemMenipis = $rows->count();
        $totalNilaiDefault = $rows->sum(function ($item) {
            return $item->stok * $item->harga_beli_default;
        });

        $filename = 'laporan-stok-menipis-' . now()->format('Ymd-His') . '.pdf';

        $pdf = Pdf::loadView('exports.stok_menipis', [
            'rows' => $rows,
            'q' => $q,
            'jumlahItemMenipis' => $jumlahItemMenipis,
            'totalNilaiDefault' => $totalNilaiDefault,
            'title' => 'Laporan Stok Menipis',
        ]);

        return $pdf->download($filename);
    }

    private function penjualanQuery(Request $request): array
    {
        $tanggalMulai = $request->tanggal_mulai;
        $tanggalSelesai = $request->tanggal_selesai;
        $metodeBayar = $request->metode_bayar;

        $query = Penjualan::with(['user', 'details.menu'])
            ->when($tanggalMulai, function ($q) use ($tanggalMulai) {
                $q->whereDate('tanggal_penjualan', '>=', $tanggalMulai);
            })
            ->when($tanggalSelesai, function ($q) use ($tanggalSelesai) {
                $q->whereDate('tanggal_penjualan', '<=', $tanggalSelesai);
            })
            ->when($metodeBayar, function ($q) use ($metodeBayar) {
                $q->where('metode_bayar', $metodeBayar);
            });

        return [$query, $tanggalMulai, $tanggalSelesai, $metodeBayar];
    }

    private function pembelianQuery(Request $request): array
    {
        $tanggalMulai = $request->tanggal_mulai;
        $tanggalSelesai = $request->tanggal_selesai;
        $supplier = $request->supplier;

        $query = Pembelian::with(['supplier', 'user', 'details.bahan'])
            ->when($tanggalMulai, function ($q) use ($tanggalMulai) {
                $q->whereDate('tanggal_pembelian', '>=', $tanggalMulai);
            })
            ->when($tanggalSelesai, function ($q) use ($tanggalSelesai) {
                $q->whereDate('tanggal_pembelian', '<=', $tanggalSelesai);
            })
            ->when($supplier, function ($q) use ($supplier) {
                $q->whereHas('supplier', function ($sub) use ($supplier) {
                    $sub->where('nama_supplier', 'like', "%{$supplier}%");
                });
            });

        return [$query, $tanggalMulai, $tanggalSelesai, $supplier];
    }

    private function stokMenipisQuery(Request $request): array
    {
        $q = $request->q;

        $query = BahanBaku::with('satuan')
            ->whereColumn('stok', '<=', 'stok_minimum')
            ->when($q, function ($query) use ($q) {
                $query->where(function ($sub) use ($q) {
                    $sub->where('nama_bahan', 'like', "%{$q}%")
                        ->orWhereHas('satuan', function ($satuanQuery) use ($q) {
                            $satuanQuery->where('nama_satuan', 'like', "%{$q}%");
                        });
                });
            });

        return [$query, $q];
    }
}