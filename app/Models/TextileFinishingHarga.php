<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TextileFinishingHarga extends Model
{
    protected $table = 'textile_finishing_hargas';

    protected $fillable = [
        'textile_finishing_id',
        'luas_min',
        'luas_max',
        'harga',
        'aktif',
    ];

    public function finishing()
    {
        return $this->belongsTo(TextileFinishing::class, 'textile_finishing_id');
    }
}
