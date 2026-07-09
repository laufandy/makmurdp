<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DtfFinishing extends Model
{
    protected $table = 'dtf_finishings';

    protected $fillable = [
        'nama_finishing',
        'aktif',
    ];
}
