<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PaketProdukHarga extends Model
{
    protected $table = 'paket_produk_hargas';

    protected $fillable = [
        'produk_id',
        'nama_varian',
        'minimal_qty',
        'harga',
    ];

    public function paketProduk()
    {
        return $this->belongsTo(
            PaketProduk::class,
            'produk_id'
        );
    }
}
