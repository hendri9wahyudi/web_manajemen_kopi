<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Satuan extends Model
{
    use HasFactory;

    protected $table = 'satuan';
    protected $primaryKey = 'id_satuan';
    public $timestamps = false;

    protected $fillable = [
        'nama_satuan',
    ];

    public function bahanBaku()
    {
        return $this->hasMany(BahanBaku::class, 'id_satuan', 'id_satuan');
    }
}