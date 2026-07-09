<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class A3Harga extends Model
{
    protected $table = 'a3_hargas';

    protected $fillable = [

        'a3_bahan_id',

        'sisi',

        'qty_min',

        'qty_max',

        'harga',

        'aktif',

    ];

    public function bahan()
    {
        return $this->belongsTo(
            A3Bahan::class,
            'a3_bahan_id'
        );
    }
}