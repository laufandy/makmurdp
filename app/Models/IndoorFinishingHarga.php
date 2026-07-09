<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class IndoorFinishingHarga extends Model
{
    protected $table = 'indoor_finishing_hargas';

    protected $fillable = [
        'indoor_finishing_id',
        'luas_min',
        'luas_max',
        'harga',
        'aktif',
    ];

    public function finishing()
    {
        return $this->belongsTo(IndoorFinishing::class, 'indoor_finishing_id');
    }
}
