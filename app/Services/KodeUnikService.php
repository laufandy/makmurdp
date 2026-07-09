<?php

namespace App\Services;

use App\Models\Pesanan;
use Illuminate\Support\Str;

class KodeUnikService
{
    public function generate(): string
    {
        do {
            $kode = Str::upper(Str::random(10));
        } while (Pesanan::where('kode_unik', $kode)->exists());

        return $kode;
    }
}
