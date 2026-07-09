<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 */
class Pesanan extends Model
{
    public const STATUS_REVIEW_ADMIN = 'Review Admin';

    public const STATUS_MENUNGGU_PEMBAYARAN = 'Menunggu Pembayaran';

    public const STATUS_REVIEW_KASIR = 'Review Kasir';

    public const STATUS_PRODUKSI = 'Produksi';

    public const STATUS_REVIEW_HEAD_PRODUKSI = 'Review Head Produksi';

    public const STATUS_PELUNASAN_ORDER = 'Pelunasan Order';

    public const STATUS_ORDER_SELESAI = 'Order Selesai';

    public const STATUS_MAINTENANCE = 'Maintenance';

    public const STATUS_ORDER_DIAMBIL = 'Order Sudah Diambil';

    protected $fillable = [
        'kode_unik',
        'customer_id',
        'dibuat_oleh',
        'nama_customer',
        'nomor_hp',
        'total_harga',
        'status',
        'estimasi_selesai',
        'folder_cetak',
        'jenis_pembayaran',
        'status_pembayaran',
        'divisi_aktif',
        'bukti_transfer_path',
        'keterangan_admin',
        'diambil_at',
        'diambil_oleh',
    ];

    protected $casts = [
        'estimasi_selesai' => 'datetime',
        'diambil_at' => 'datetime',
        'total_harga' => 'integer',
    ];

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function dibuatOleh()
    {
        return $this->belongsTo(User::class, 'dibuat_oleh');
    }

    public function detailPesanans()
    {
        return $this->hasMany(DetailPesanan::class);
    }

    public function statusHistories()
    {
        return $this->hasMany(PesananStatusHistory::class)->orderByDesc('created_at');
    }

    public function pembayarans()
    {
        return $this->hasMany(PembayaranPesanan::class);
    }

    public function penjualan()
    {
        return $this->hasOne(Penjualan::class);
    }

    public function diambilOleh()
    {
        return $this->belongsTo(User::class, 'diambil_oleh');
    }

    public function totalDibayar(): int
    {
        if ($this->relationLoaded('pembayarans')) {
            return (int) $this->pembayarans->sum('jumlah');
        }

        return (int) $this->pembayarans()->sum('jumlah');
    }

    public function sisaPembayaran(): int
    {
        return max(0, $this->total_harga - $this->totalDibayar());
    }

    public function tampilkanRiwayatPembayaranPelanggan(): bool
    {
        if ($this->status_pembayaran === 'Bayar Saat Ambil') {
            return false;
        }

        return in_array($this->status_pembayaran, ['DP', 'Lunas'], true);
    }

    public function pembayaranCukup(): bool
    {
        return $this->totalDibayar() >= $this->total_harga;
    }

    public function siapDilunasi(): bool
    {
        return $this->status_pembayaran === 'Lunas' && $this->pembayaranCukup();
    }

    public function siapDiambil(): bool
    {
        return $this->status === self::STATUS_ORDER_SELESAI
            && $this->status_pembayaran === 'Lunas'
            && $this->pembayaranCukup();
    }

    public function perluPelunasan(): bool
    {
        if ($this->status === self::STATUS_PELUNASAN_ORDER) {
            return true;
        }

        return $this->status === self::STATUS_ORDER_SELESAI && ! $this->siapDiambil();
    }

    public function bolehCetakNotaPelanggan(): bool
    {
        return $this->status_pembayaran === 'Lunas' && $this->pembayaranCukup();
    }

    public function bisaAktifkanMaintenance(): bool
    {
        return in_array($this->status, [
            self::STATUS_PRODUKSI,
            self::STATUS_REVIEW_HEAD_PRODUKSI,
        ], true);
    }

    public function punyaItemMaintenance(): bool
    {
        if ($this->relationLoaded('detailPesanans')) {
            return $this->detailPesanans->contains(fn (DetailPesanan $d) => $d->dalamMaintenance());
        }

        return $this->detailPesanans()->where('dalam_maintenance', true)->exists();
    }

    public function labelStatusProduksi(): string
    {
        if ($this->punyaItemMaintenance()) {
            return 'Produksi (item maintenance)';
        }

        if ($this->status === self::STATUS_PRODUKSI && $this->divisi_aktif) {
            return 'Produksi - '.$this->divisi_aktif;
        }

        if ($this->status === self::STATUS_PELUNASAN_ORDER) {
            return $this->siapDilunasi() ? 'Siap Diambil' : 'Menunggu Pelunasan';
        }

        if ($this->status === self::STATUS_ORDER_SELESAI) {
            return $this->siapDiambil() ? 'Siap Diambil' : 'Menunggu Pelunasan';
        }

        if ($this->status === self::STATUS_ORDER_DIAMBIL && $this->diambil_at) {
            return 'Sudah Diambil ('.$this->diambil_at->format('d/m/Y H:i').')';
        }

        return $this->status;
    }

    public function scopeReviewHeadProduksi($query)
    {
        return $query->where('status', self::STATUS_REVIEW_HEAD_PRODUKSI);
    }

    public function scopeDenganItemMaintenance($query)
    {
        return $query->whereHas('detailPesanans', fn ($q) => $q->where('dalam_maintenance', true));
    }

    public static function hitungAntrianMaintenance(): int
    {
        return static::query()->denganItemMaintenance()->count();
    }

    public function scopePelunasanOrder($query)
    {
        return $query->where('status', self::STATUS_PELUNASAN_ORDER);
    }

    public function scopeSiapDiambil($query)
    {
        return $query->where('status', self::STATUS_ORDER_SELESAI)
            ->where('status_pembayaran', 'Lunas');
    }

    public static function hitungAntrianSiapDiambil(): int
    {
        return static::query()
            ->siapDiambil()
            ->with('pembayarans')
            ->get()
            ->filter(fn (self $p) => $p->pembayaranCukup())
            ->count();
    }

    public static function antrianPelunasan()
    {
        return static::query()
            ->whereIn('status', [self::STATUS_PELUNASAN_ORDER, self::STATUS_ORDER_SELESAI])
            ->with('pembayarans')
            ->latest()
            ->get()
            ->filter(fn (self $p) => $p->perluPelunasan())
            ->values();
    }

    public static function hitungAntrianPelunasan(): int
    {
        return static::antrianPelunasan()->count();
    }
}
