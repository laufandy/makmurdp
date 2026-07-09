<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetailPesanan extends Model
{
    public const STATUS_PROSES = 'Proses Produksi';

    public const STATUS_SELESAI_PRODUKSI = 'Selesai Produksi';

    public const STATUS_SELESAI_FINISHING = 'Selesai Finishing';

    protected $fillable = [
        'pesanan_id',
        'produk_id',
        'tipe',
        'jenis_produksi',
        'nama_item',
        'bahan_id',
        'sisi',
        'keterangan',
        'luas_m2',
        'finishing_ids',
        'finishing_labels',
        'divisi_tugas',
        'status_produksi',
        'keterangan_produksi',
        'dalam_maintenance',
        'keterangan_maintenance',
        'keranjang_item_id',
        'qty',
        'ukuran',
        'harga',
        'estimasi_selesai',
        'status',
    ];

    protected $casts = [
        'finishing_ids' => 'array',
        'finishing_labels' => 'array',
        'luas_m2' => 'float',
        'harga' => 'integer',
        'estimasi_selesai' => 'datetime',
        'dalam_maintenance' => 'boolean',
    ];

    public function pesanan()
    {
        return $this->belongsTo(Pesanan::class);
    }

    public function paketProduk()
    {
        return $this->belongsTo(PaketProduk::class, 'produk_id');
    }

    public function produk()
    {
        return $this->paketProduk();
    }

    public function lampirans()
    {
        return $this->hasMany(PesananLampiran::class);
    }

    public function namaTampilan(): string
    {
        if ($this->nama_item) {
            return $this->nama_item;
        }

        return $this->paketProduk?->nama_produk ?? 'Item';
    }

    public function punyaFinishing(): bool
    {
        return ! empty($this->finishing_ids);
    }

    public function selesai(): bool
    {
        return $this->status_produksi === self::STATUS_SELESAI_FINISHING;
    }

    public function dalamMaintenance(): bool
    {
        return (bool) $this->dalam_maintenance;
    }

    public function bisaDikerjakanProduksi(): bool
    {
        return ! $this->dalam_maintenance && ! $this->selesai();
    }

    public function ukuranPanjangCm(): ?int
    {
        if (preg_match('/(\d+(?:[.,]\d+)?)\s*x\s*(\d+(?:[.,]\d+)?)/i', (string) $this->ukuran, $m)) {
            return (int) round((float) str_replace(',', '.', $m[1]));
        }

        return null;
    }

    public function ukuranLebarCm(): ?int
    {
        if (preg_match('/(\d+(?:[.,]\d+)?)\s*x\s*(\d+(?:[.,]\d+)?)/i', (string) $this->ukuran, $m)) {
            return (int) round((float) str_replace(',', '.', $m[2]));
        }

        return null;
    }

    public function finishingNota(): string
    {
        if (! empty($this->finishing_labels)) {
            return strtoupper(implode(', ', $this->finishing_labels));
        }

        return '';
    }

    public function namaItemNota(): string
    {
        return strtoupper($this->namaTampilan());
    }

    public function hargaItemNota(): ?int
    {
        $qty = max(1, (int) $this->qty);

        if ($this->luas_m2 && $this->luas_m2 > 0) {
            return (int) round($this->harga / $this->luas_m2 / $qty);
        }

        return (int) round($this->harga / $qty);
    }

    public static function formatRupiahNota(?int $amount): string
    {
        if ($amount === null) {
            return '';
        }

        return 'Rp'.number_format($amount, 0, ',', '.');
    }
}
