<?php

namespace App\Services;

use App\Models\DetailPesanan;
use App\Models\KeranjangLampiran;
use App\Models\PaketProduk;
use App\Models\Pesanan;
use App\Models\PesananLampiran;
use Illuminate\Support\Facades\DB;

class CheckoutService
{
    public function __construct(
        protected KodeUnikService $kodeUnikService,
        protected OrderStatusService $orderStatusService
    ) {}

    public function proses(
        array $keranjangItems,
        ?int $customerId,
        string $nama,
        string $hp,
        ?int $dibuatOlehUserId = null,
        ?string $logKeterangan = null
    ): Pesanan {
        return DB::transaction(function () use ($keranjangItems, $customerId, $nama, $hp, $dibuatOlehUserId, $logKeterangan) {
            $total = collect($keranjangItems)->sum('harga');

            $pesanan = Pesanan::create([
                'kode_unik' => $this->kodeUnikService->generate(),
                'customer_id' => $customerId,
                'dibuat_oleh' => $dibuatOlehUserId,
                'nama_customer' => $nama,
                'nomor_hp' => $hp,
                'total_harga' => $total,
                'status' => Pesanan::STATUS_REVIEW_ADMIN,
                'status_pembayaran' => 'Belum Lunas',
            ]);

            foreach ($keranjangItems as $item) {
                $detail = $this->buatDetail($pesanan, $item);
                $this->pindahkanLampiran($item['id'] ?? null, $detail);
            }

            $this->orderStatusService->log(
                $pesanan,
                Pesanan::STATUS_REVIEW_ADMIN,
                null,
                null,
                $logKeterangan ?? 'Pesanan dibuat dari checkout'
            );

            return $pesanan->load('detailPesanans');
        });
    }

    protected function buatDetail(Pesanan $pesanan, array $item): DetailPesanan
    {
        $tipe = $item['tipe'] ?? 'paket';
        $jenisProduksi = null;
        $produkId = null;

        if ($tipe === 'paket') {
            $paket = PaketProduk::find($item['paket_produk_id'] ?? null);
            $produkId = $paket?->id;
            $jenisProduksi = $paket?->departemen_produksi;
        } else {
            $jenisProduksi = $item['jenis'] ?? null;
        }

        $divisiTugas = $jenisProduksi
            ? $this->orderStatusService->divisiUntukJenis($jenisProduksi)
            : null;

        $luas = null;
        if (! empty($item['panjang']) && ! empty($item['lebar'])) {
            $luas = ((float) $item['panjang'] * (float) $item['lebar']) / 10000;
        }

        return DetailPesanan::create([
            'pesanan_id' => $pesanan->id,
            'produk_id' => $produkId,
            'tipe' => $tipe,
            'jenis_produksi' => $jenisProduksi,
            'nama_item' => $item['nama'] ?? 'Item',
            'bahan_id' => $item['bahan_id'] ?? null,
            'sisi' => $item['sisi'] ?? null,
            'keterangan' => $item['keterangan'] ?? null,
            'luas_m2' => $luas,
            'finishing_ids' => $item['finishing_ids'] ?? null,
            'finishing_labels' => $item['finishing_labels'] ?? null,
            'divisi_tugas' => $divisiTugas,
            'status_produksi' => DetailPesanan::STATUS_PROSES,
            'keranjang_item_id' => $item['id'] ?? null,
            'qty' => $item['qty'] ?? 1,
            'ukuran' => $item['ukuran'] ?? null,
            'harga' => (int) ($item['harga'] ?? 0),
            'status' => 'Menunggu Produksi',
        ]);
    }

    protected function pindahkanLampiran(?string $keranjangItemId, DetailPesanan $detail): void
    {
        if (! $keranjangItemId) {
            return;
        }

        $lampirans = KeranjangLampiran::where('keranjang_item_id', $keranjangItemId)->get();

        foreach ($lampirans as $lampiran) {
            PesananLampiran::create([
                'detail_pesanan_id' => $detail->id,
                'nama_asli' => $lampiran->nama_asli,
                'path' => $lampiran->path,
                'mime' => $lampiran->mime,
                'ukuran_byte' => $lampiran->ukuran_byte,
            ]);
            $lampiran->delete();
        }
    }
}
