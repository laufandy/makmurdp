<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PesananStatusHistory extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'pesanan_id',
        'detail_pesanan_id',
        'status_dari',
        'status_ke',
        'divisi',
        'user_id',
        'keterangan',
        'created_at',
    ];

    protected $casts = [
        'created_at' => 'datetime',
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
