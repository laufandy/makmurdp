<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BannerHarga extends Model
{
    protected $table = 'banner_hargas';

    protected $fillable = [
        'banner_bahan_id',
        'luas_min',
        'luas_max',
        'harga',
        'aktif',
    ];

    public function bahan()
    {
        return $this->belongsTo(BannerBahan::class, 'banner_bahan_id');
    }
}
