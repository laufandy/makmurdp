<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PembayaranPesanan extends Model
{
    protected $fillable = [
        'pesanan_id',
        'jumlah',
        'metode',
        'bukti_path',
        'keterangan',
        'user_id',
    ];

    public function pesanan()
    {
        return $this->belongsTo(Pesanan::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
