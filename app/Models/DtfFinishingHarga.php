<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DtfFinishingHarga extends Model
{
    protected $table = 'dtf_finishing_hargas';

    protected $fillable = [
        'dtf_finishing_id',
        'luas_min',
        'luas_max',
        'harga',
        'aktif',
    ];

    public function finishing()
    {
        return $this->belongsTo(DtfFinishing::class, 'dtf_finishing_id');
    }
}
