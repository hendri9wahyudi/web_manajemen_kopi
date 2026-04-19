<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class BahanBaku extends Model
{
    use HasFactory;

    protected $table = 'bahan_baku';
    protected $primaryKey = 'id_bahan';

    protected $fillable = [
        'id_satuan',
        'nama_bahan',
        'stok',
        'stok_minimum',
        'harga_beli_default',
    ];

    public function satuan()
    {
        return $this->belongsTo(Satuan::class, 'id_satuan', 'id_satuan');
    }

    public function detailPembelian()
    {
        return $this->hasMany(DetailPembelian::class, 'id_bahan', 'id_bahan');
    }

    public function resepMenu()
    {
        return $this->hasMany(ResepMenu::class, 'id_bahan', 'id_bahan');
    }

    public function pemakaianPenjualan()
    {
        return $this->hasMany(PemakaianBahanPenjualan::class, 'id_bahan', 'id_bahan');
    }
}