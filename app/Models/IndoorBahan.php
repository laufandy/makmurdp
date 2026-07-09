<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class IndoorBahan extends Model
{
    protected $table = 'indoor_bahans';

    protected $fillable = [
        'nama_bahan',
        'aktif',
    ];
}
