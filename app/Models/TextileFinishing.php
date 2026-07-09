<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TextileFinishing extends Model
{
    protected $table = 'textile_finishings';

    protected $fillable = [
        'nama_finishing',
        'aktif',
    ];
}
