<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DtfBahan extends Model
{
    protected $table = 'dtf_bahans';

    protected $fillable = [
        'nama_bahan',
        'aktif',
    ];
}
