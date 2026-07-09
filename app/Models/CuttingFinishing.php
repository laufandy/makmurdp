<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CuttingFinishing extends Model
{
    protected $table = 'cutting_finishings';

    protected $fillable = [
        'nama_finishing',
        'aktif',
    ];
}

