<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SubPaketProduk extends Model
{
    protected $table = 'sub_paket_produks';

    protected $fillable = [
        'produk_id',
        'nama_sub_produk',
        'aktif',
    ];

    public function paketProduk()
    {
        return $this->belongsTo(
            PaketProduk::class,
            'produk_id'
        );
    }
}
