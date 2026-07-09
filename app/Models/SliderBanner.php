<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SliderBanner extends Model
{
    protected $table = 'slider_banners';

    protected $fillable = [
        'judul',
        'gambar',
        'aktif',
        'urutan',
    ];
}
