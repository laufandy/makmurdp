<?php

namespace App\Services;

use App\Models\DetailPenjualan;
use App\Models\DetailPesanan;
use App\Models\PembayaranPesanan;
use App\Models\Penjualan;
use App\Models\Pesanan;
use App\Models\PesananLampiran;
use App\Models\PesananStatusHistory;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;

class ResetPenjualanService
{
    public function ringkasan(): array
    {
        return [
            'pesanan' => Pesanan::count(),
            'penjualan' => Penjualan::count(),
        ];
    }

    public function resetSemua(): array
    {
        return DB::transaction(function () {
            $ringkasan = $this->ringkasan();

            $this->hapusFilePesanan();

            Schema::disableForeignKeyConstraints();

            DetailPenjualan::query()->delete();
            Penjualan::query()->delete();
            PesananLampiran::query()->delete();
            PesananStatusHistory::query()->delete();
            PembayaranPesanan::query()->delete();
            DetailPesanan::query()->delete();
            Pesanan::query()->delete();

            Schema::enableForeignKeyConstraints();

            return $ringkasan;
        });
    }

    protected function hapusFilePesanan(): void
    {
        PesananLampiran::query()->pluck('path')->each(function (string $path) {
            Storage::disk('public')->delete($path);
        });

        Pesanan::query()->whereNotNull('bukti_transfer_path')->pluck('bukti_transfer_path')->each(function (string $path) {
            Storage::disk('public')->delete($path);
        });

        PembayaranPesanan::query()->whereNotNull('bukti_path')->pluck('bukti_path')->each(function (string $path) {
            Storage::disk('public')->delete($path);
        });
    }
}
