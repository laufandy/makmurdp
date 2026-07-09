<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class KeranjangLampiran extends Model
{
    protected $fillable = [
        'keranjang_item_id',
        'session_id',
        'nama_asli',
        'path',
        'mime',
        'ukuran_byte',
    ];

    public static function hapusUntukItem(string $itemId): void
    {
        $lampirans = static::where('keranjang_item_id', $itemId)->get();

        foreach ($lampirans as $lampiran) {
            Storage::disk('public')->delete($lampiran->path);
            $lampiran->delete();
        }

        Storage::disk('public')->deleteDirectory('keranjang-lampiran/'.$itemId);
    }
}
