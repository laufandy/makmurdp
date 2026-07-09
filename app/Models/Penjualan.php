<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Penjualan extends Model
{
    protected $fillable = [
        'pesanan_id',
        'kode_unik',
        'customer_nama',
        'total',
        'jenis_pembayaran',
        'status_pembayaran',
        'kasir_id',
    ];

    public function pesanan()
    {
        return $this->belongsTo(Pesanan::class);
    }

    public function kasir()
    {
        return $this->belongsTo(User::class, 'kasir_id');
    }

    public function detailPenjualans()
    {
        return $this->hasMany(DetailPenjualan::class);
    }
}
