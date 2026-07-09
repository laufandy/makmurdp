<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CuttingHarga extends Model
{
    protected $table = 'cutting_hargas';

    protected $fillable = [
        'cutting_bahan_id',
        'luas_min',
        'luas_max',
        'harga',
        'aktif',
    ];

    public function bahan()
    {
        return $this->belongsTo(CuttingBahan::class, 'cutting_bahan_id');
    }
}

