<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BannerFinishingHarga extends Model
{
    protected $table = 'banner_finishing_hargas';

    protected $fillable = [
        'banner_finishing_id',
        'luas_min',
        'luas_max',
        'harga',
        'aktif',
    ];

    public function finishing()
    {
        return $this->belongsTo(BannerFinishing::class, 'banner_finishing_id');
    }
}
