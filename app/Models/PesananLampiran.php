<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PesananLampiran extends Model
{
    protected $fillable = [
        'detail_pesanan_id',
        'nama_asli',
        'path',
        'mime',
        'ukuran_byte',
    ];

    public function detailPesanan()
    {
        return $this->belongsTo(DetailPesanan::class);
    }
}
