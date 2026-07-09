<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CuttingFinishingHarga extends Model
{
    protected $table = 'cutting_finishing_hargas';

    protected $fillable = [
        'cutting_finishing_id',
        'luas_min',
        'luas_max',
        'harga',
        'aktif',
    ];

    public function finishing()
    {
        return $this->belongsTo(CuttingFinishing::class, 'cutting_finishing_id');
    }
}

