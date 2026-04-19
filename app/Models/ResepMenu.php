<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ResepMenu extends Model
{
    use HasFactory;

    protected $table = 'resep_menu';
    protected $primaryKey = 'id_resep';

    protected $fillable = [
        'id_menu',
        'id_bahan',
        'qty_pakai',
    ];

    public function menu()
    {
        return $this->belongsTo(Menu::class, 'id_menu', 'id_menu');
    }

    public function bahan()
    {
        return $this->belongsTo(BahanBaku::class, 'id_bahan', 'id_bahan');
    }
}