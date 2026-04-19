<?php

namespace App\Exports;

use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;

class PembelianReportExport implements FromView
{
    public function __construct(
        public $rows,
        public $tanggalMulai,
        public $tanggalSelesai,
        public $supplier,
        public $totalPembelian,
        public $jumlahTransaksi,
        public $rataRataPembelian
    ) {}

    public function view(): View
    {
        return view('exports.pembelian', [
            'rows' => $this->rows,
            'tanggalMulai' => $this->tanggalMulai,
            'tanggalSelesai' => $this->tanggalSelesai,
            'supplier' => $this->supplier,
            'totalPembelian' => $this->totalPembelian,
            'jumlahTransaksi' => $this->jumlahTransaksi,
            'rataRataPembelian' => $this->rataRataPembelian,
            'title' => 'Laporan Pembelian',
        ]);
    }
}