<?php

namespace App\Http\Controllers;

use App\Models\Penjualan;
use App\Models\Menu;
use App\Models\BahanBaku;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $today = Carbon::today();

        $totalPenjualanHariIni = Penjualan::whereDate('tanggal_penjualan', $today)
            ->sum('total_penjualan');

        $jumlahTransaksiHariIni = Penjualan::whereDate('tanggal_penjualan', $today)
            ->count();

        $jumlahMenu = Menu::count();

        $jumlahStokMenipis = BahanBaku::whereColumn('stok', '<=', 'stok_minimum')
            ->count();

        return view('dashboard.index', compact(
            'totalPenjualanHariIni',
            'jumlahTransaksiHariIni',
            'jumlahMenu',
            'jumlahStokMenipis'
        ));
    }
}