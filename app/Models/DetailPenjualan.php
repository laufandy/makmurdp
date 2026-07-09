<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetailPenjualan extends Model
{
    protected $fillable = [
        'penjualan_id',
        'nama_item',
        'qty',
        'harga',
        'jenis_produksi',
    ];

    public function penjualan()
    {
        return $this->belongsTo(Penjualan::class);
    }
}
