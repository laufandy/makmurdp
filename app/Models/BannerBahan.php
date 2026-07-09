<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BannerBahan extends Model
{
    protected $table = 'banner_bahans';

    protected $fillable = [
        'nama_bahan',
        'aktif',
    ];
}
