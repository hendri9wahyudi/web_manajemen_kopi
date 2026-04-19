<?php

namespace App\Exports;

use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;

class PenjualanReportExport implements FromView
{
    public function __construct(
        public $rows,
        public $tanggalMulai,
        public $tanggalSelesai,
        public $metodeBayar,
        public $totalPenjualan,
        public $jumlahTransaksi,
        public $rataRataTransaksi
    ) {}

    public function view(): View
    {
        return view('exports.penjualan', [
            'rows' => $this->rows,
            'tanggalMulai' => $this->tanggalMulai,
            'tanggalSelesai' => $this->tanggalSelesai,
            'metodeBayar' => $this->metodeBayar,
            'totalPenjualan' => $this->totalPenjualan,
            'jumlahTransaksi' => $this->jumlahTransaksi,
            'rataRataTransaksi' => $this->rataRataTransaksi,
            'title' => 'Laporan Penjualan',
        ]);
    }
}