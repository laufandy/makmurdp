<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class A3FinishingHarga extends Model
{
    protected $fillable = [

        'a3_finishing_id',

        'qty_min',

        'qty_max',

        'harga',

        'aktif',

    ];

    public function finishing()
    {
        return $this->belongsTo(
            A3Finishing::class,
            'a3_finishing_id'
        );
    }
}