<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BannerFinishing extends Model
{
    protected $table = 'banner_finishings';

    protected $fillable = [
        'nama_finishing',
        'aktif',
    ];
}
