<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CuttingBahan extends Model
{
    protected $table = 'cutting_bahans';

    protected $fillable = [
        'nama_bahan',
        'aktif',
    ];
}

