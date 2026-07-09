<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TextileHarga extends Model
{
    protected $table = 'textile_hargas';

    protected $fillable = [
        'textile_bahan_id',
        'luas_min',
        'luas_max',
        'harga',
        'aktif',
    ];

    public function bahan()
    {
        return $this->belongsTo(TextileBahan::class, 'textile_bahan_id');
    }
}
