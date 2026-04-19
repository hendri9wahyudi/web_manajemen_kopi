<?php

namespace App\Exports;

use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;

class StokMenipisReportExport implements FromView
{
    public function __construct(
        public $rows,
        public $q,
        public $jumlahItemMenipis,
        public $totalNilaiDefault
    ) {}

    public function view(): View
    {
        return view('exports.stok_menipis', [
            'rows' => $this->rows,
            'q' => $this->q,
            'jumlahItemMenipis' => $this->jumlahItemMenipis,
            'totalNilaiDefault' => $this->totalNilaiDefault,
            'title' => 'Laporan Stok Menipis',
        ]);
    }
}