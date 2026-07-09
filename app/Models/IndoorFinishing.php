<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class IndoorFinishing extends Model
{
    protected $table = 'indoor_finishings';

    protected $fillable = [
        'nama_finishing',
        'aktif',
    ];
}
