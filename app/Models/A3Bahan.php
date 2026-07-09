<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class A3Bahan extends Model
{
    protected $table =
        'a3_bahans';

    protected $fillable = [

        'nama_bahan',

        'aktif',

    ];
}