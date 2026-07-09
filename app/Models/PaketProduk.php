<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PaketProduk extends Model
{
    protected $table = 'paket_produks';

    protected $fillable = [
        'kategori',
        'nama_produk',
        'jenis_perhitungan',
        'harga_dasar',
        'departemen_produksi',
        'aktif',
        'unggulan',
        'gambar',
        'keterangan',
    ];

    protected $casts = [
        'aktif' => 'boolean',
        'unggulan' => 'boolean',
    ];

    public function detailPesanans()
    {
        return $this->hasMany(
            DetailPesanan::class,
            'produk_id'
        );
    }

    public function hargas()
    {
        return $this->hasMany(
            PaketProdukHarga::class,
            'produk_id'
        );
    }

    public function subPaketProduks()
    {
        return $this->hasMany(
            SubPaketProduk::class,
            'produk_id'
        );
    }

    /** Nama divisi penanggung jawab produksi (untuk tampilan). */
    public function labelDivisiProduksi(): ?string
    {
        if (! $this->departemen_produksi) {
            return null;
        }

        return config('produksi.jenis_ke_divisi.'.$this->departemen_produksi)
            ?? $this->departemen_produksi;
    }
}
