<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TextileBahan extends Model
{
    protected $table = 'textile_bahans';

    protected $fillable = [
        'nama_bahan',
        'aktif',
    ];
}
