<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class A3Finishing extends Model
{
    protected $table =
        'a3_finishings';

    protected $fillable = [

        'nama_finishing',

        'aktif',

    ];
}