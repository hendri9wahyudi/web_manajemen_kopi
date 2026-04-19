<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Penjualan extends Model
{
    use HasFactory;

    protected $table = 'penjualan';
    protected $primaryKey = 'id_penjualan';

    protected $fillable = [
        'id_user',
        'tanggal_penjualan',
        'total_penjualan',
        'metode_bayar',
        'catatan',
    ];

    protected $casts = [
        'tanggal_penjualan' => 'date',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'id_user', 'id_user');
    }

    public function details()
    {
        return $this->hasMany(DetailPenjualan::class, 'id_penjualan', 'id_penjualan');
    }

    public function pemakaianBahan()
    {
        return $this->hasMany(PemakaianBahanPenjualan::class, 'id_penjualan', 'id_penjualan');
    }
}