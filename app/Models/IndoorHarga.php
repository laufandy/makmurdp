<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class IndoorHarga extends Model
{
    protected $table = 'indoor_hargas';

    protected $fillable = [
        'indoor_bahan_id',
        'luas_min',
        'luas_max',
        'harga',
        'aktif',
    ];

    public function bahan()
    {
        return $this->belongsTo(IndoorBahan::class, 'indoor_bahan_id');
    }
}
