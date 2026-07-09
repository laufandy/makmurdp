<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DtfHarga extends Model
{
    protected $table = 'dtf_hargas';

    protected $fillable = [
        'dtf_bahan_id',
        'luas_min',
        'luas_max',
        'harga',
        'aktif',
    ];

    public function bahan()
    {
        return $this->belongsTo(DtfBahan::class, 'dtf_bahan_id');
    }
}
