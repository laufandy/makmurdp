<?php

namespace App\Services;

use App\Models\DetailPesanan;
use App\Models\Pesanan;
use App\Models\PesananStatusHistory;
use Illuminate\Support\Facades\Auth;

class OrderStatusService
{
    public function log(
        Pesanan $pesanan,
        string $statusKe,
        ?string $statusDari = null,
        ?string $divisi = null,
        ?string $keterangan = null,
        ?int $detailPesananId = null
    ): void {
        PesananStatusHistory::create([
            'pesanan_id' => $pesanan->id,
            'detail_pesanan_id' => $detailPesananId,
            'status_dari' => $statusDari ?? $pesanan->status,
            'status_ke' => $statusKe,
            'divisi' => $divisi ?? Auth::user()?->divisi,
            'user_id' => Auth::id(),
            'keterangan' => $keterangan,
            'created_at' => now(),
        ]);
    }

    public function ubahStatus(Pesanan $pesanan, string $statusBaru, ?string $keterangan = null): void
    {
        $lama = $pesanan->status;
        $pesanan->update(['status' => $statusBaru]);
        $this->log($pesanan, $statusBaru, $lama, null, $keterangan);
    }

    public function divisiUntukJenis(?string $jenis): ?string
    {
        if (! $jenis) {
            return null;
        }

        return config('produksi.jenis_ke_divisi.'.$jenis);
    }

    public function tentukanDivisiTugas(DetailPesanan $detail): ?string
    {
        $jenis = $detail->jenis_produksi;

        if (! $jenis) {
            return null;
        }

        return $this->divisiUntukJenis($jenis);
    }

    public function divisiAwalProduksi(Pesanan $pesanan): ?string
    {
        $divisis = $pesanan->detailPesanans
            ->map(fn ($d) => $d->divisi_tugas)
            ->filter()
            ->unique()
            ->values();

        return $divisis->first();
    }

    public function divisiDariItemBelumSelesai(Pesanan $pesanan): ?string
    {
        $divisi = $pesanan->detailPesanans
            ->filter(fn (DetailPesanan $d) => $d->bisaDikerjakanProduksi())
            ->map(fn (DetailPesanan $d) => $d->divisi_tugas)
            ->filter()
            ->first();

        return $divisi;
    }

    public function aktifkanMaintenanceItems(
        Pesanan $pesanan,
        array $itemIds,
        ?string $keterangan = null
    ): void {
        $pesanan->loadMissing('detailPesanans');
        $statusLama = $pesanan->status;
        $namaItem = [];

        foreach ($pesanan->detailPesanans as $detail) {
            if (! in_array($detail->id, $itemIds, true)) {
                continue;
            }

            $detail->update([
                'dalam_maintenance' => true,
                'keterangan_maintenance' => $keterangan,
                'status_produksi' => DetailPesanan::STATUS_PROSES,
            ]);

            $namaItem[] = $detail->namaTampilan();
        }

        if ($pesanan->status === Pesanan::STATUS_REVIEW_HEAD_PRODUKSI) {
            $pesanan->update([
                'status' => Pesanan::STATUS_PRODUKSI,
                'divisi_aktif' => $this->divisiDariItemBelumSelesai($pesanan->fresh(['detailPesanans'])),
            ]);

            $this->log(
                $pesanan,
                Pesanan::STATUS_PRODUKSI,
                $statusLama,
                'Head Produksi',
                'Item maintenance: '.implode(', ', $namaItem).($keterangan ? ' — '.$keterangan : '')
            );
        } else {
            $pesanan->update([
                'divisi_aktif' => $this->divisiDariItemBelumSelesai($pesanan->fresh(['detailPesanans'])),
            ]);

            $this->log(
                $pesanan,
                'Maintenance item',
                $statusLama,
                'Head Produksi',
                'Item maintenance: '.implode(', ', $namaItem).($keterangan ? ' — '.$keterangan : '')
            );
        }
    }

    public function lanjutProduksiItem(DetailPesanan $detail): void
    {
        $pesanan = $detail->pesanan()->with('detailPesanans')->firstOrFail();

        if (! $detail->dalamMaintenance()) {
            throw new \InvalidArgumentException('Item tidak dalam maintenance.');
        }

        $detail->update([
            'dalam_maintenance' => false,
            'keterangan_maintenance' => null,
        ]);

        $this->log(
            $pesanan,
            'Lanjut produksi item',
            $pesanan->status,
            'Head Produksi',
            $detail->namaTampilan().' dikembalikan ke antrian divisi '.$detail->divisi_tugas,
            $detail->id
        );

        $pesanan->refresh();
        $pesanan->load('detailPesanans');

        if ($pesanan->status === Pesanan::STATUS_PRODUKSI) {
            $pesanan->update([
                'divisi_aktif' => $this->divisiDariItemBelumSelesai($pesanan),
            ]);
            $this->cekDanSerahkanKeHeadProduksi($pesanan->fresh(['detailPesanans']));
        }
    }

    public function semuaItemSelesai(Pesanan $pesanan): bool
    {
        return $pesanan->detailPesanans->every(fn ($d) => $d->selesai());
    }

    public function cekDanSerahkanKeHeadProduksi(Pesanan $pesanan): void
    {
        $pesanan->loadMissing('detailPesanans');

        if ($pesanan->status !== Pesanan::STATUS_PRODUKSI) {
            return;
        }

        if (! $this->semuaItemSelesai($pesanan)) {
            return;
        }

        $pesanan->update(['divisi_aktif' => null]);
        $this->ubahStatus(
            $pesanan,
            Pesanan::STATUS_REVIEW_HEAD_PRODUKSI,
            'Semua item selesai finishing, menunggu review Head Produksi'
        );
    }

    public function handoffBannerKeFinishing(DetailPesanan $detail): void
    {
        if ($detail->jenis_produksi === 'banner' && $detail->punyaFinishing()) {
            $detail->update([
                'divisi_tugas' => config('produksi.jenis_ke_divisi.finishing_banner'),
                'status_produksi' => DetailPesanan::STATUS_PROSES,
            ]);
        }
    }

    public function selesaikanDariQc(Pesanan $pesanan): void
    {
        $pesanan->loadMissing('pembayarans');

        if ($pesanan->status_pembayaran === 'Lunas' && $pesanan->pembayaranCukup()) {
            $this->ubahStatus($pesanan, Pesanan::STATUS_ORDER_SELESAI, 'Order selesai produksi, siap diambil (pembayaran lunas)');

            return;
        }

        $this->ubahStatus($pesanan, Pesanan::STATUS_PELUNASAN_ORDER, 'Order selesai produksi, menunggu pelunasan di kasir');
    }

    public function selesaikanPelunasan(Pesanan $pesanan): void
    {
        $pesanan->loadMissing('pembayarans');

        if ($pesanan->status !== Pesanan::STATUS_PELUNASAN_ORDER) {
            throw new \InvalidArgumentException('Order tidak dalam tahap pelunasan.');
        }

        if (! $pesanan->siapDilunasi()) {
            throw new \InvalidArgumentException('Pembayaran belum lunas atau total bayar belum mencukupi.');
        }

        $this->ubahStatus($pesanan, Pesanan::STATUS_ORDER_SELESAI, 'Pelunasan selesai, order siap diambil');
    }

    public function tandaiDiambil(Pesanan $pesanan, int $userId): void
    {
        $pesanan->loadMissing('pembayarans');

        if ($pesanan->status !== Pesanan::STATUS_ORDER_SELESAI) {
            throw new \InvalidArgumentException('Order tidak dalam status siap diambil.');
        }

        if (! $pesanan->siapDiambil()) {
            throw new \InvalidArgumentException('Pembayaran belum lunas atau total bayar belum mencukupi.');
        }

        $pesanan->update([
            'diambil_at' => now(),
            'diambil_oleh' => $userId,
        ]);

        $this->ubahStatus($pesanan, Pesanan::STATUS_ORDER_DIAMBIL, 'Pesanan sudah diambil pelanggan');
    }
}
