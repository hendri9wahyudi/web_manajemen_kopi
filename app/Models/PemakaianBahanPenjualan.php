<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class PemakaianBahanPenjualan extends Model
{
    use HasFactory;

    protected $table = 'pemakaian_bahan_penjualan';
    protected $primaryKey = 'id_pemakaian';

    protected $fillable = [
        'id_penjualan',
        'id_detail_penjualan',
        'id_bahan',
        'qty_pakai',
    ];

    public function penjualan()
    {
        return $this->belongsTo(Penjualan::class, 'id_penjualan', 'id_penjualan');
    }

    public function detailPenjualan()
    {
        return $this->belongsTo(DetailPenjualan::class, 'id_detail_penjualan', 'id_detail_penjualan');
    }

    public function bahan()
    {
        return $this->belongsTo(BahanBaku::class, 'id_bahan', 'id_bahan');
    }
}