<?php

namespace App\Services;

use App\Models\A3FinishingHarga;
use App\Models\A3Harga;
use App\Models\BannerFinishingHarga;
use App\Models\BannerHarga;
use App\Models\CuttingBahan;
use App\Models\CuttingFinishing;
use App\Models\CuttingFinishingHarga;
use App\Models\CuttingHarga;
use App\Models\IndoorFinishingHarga;
use App\Models\IndoorHarga;
use App\Models\DtfFinishingHarga;
use App\Models\DtfHarga;
use App\Models\TextileFinishingHarga;
use App\Models\TextileHarga;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;

class HargaProduksiService
{
    public function filterBahansSiapPesan(Builder $query, string $hargaModel, string $foreignKey): Collection
    {
        $bahanIds = $hargaModel::query()
            ->where('aktif', true)
            ->distinct()
            ->pluck($foreignKey);

        return $query->whereIn('id', $bahanIds)->get();
    }

    public function bahanPunyaHargaAktif(string $jenis, int $bahanId): bool
    {
        if ($bahanId <= 0) {
            return false;
        }

        return match ($jenis) {
            'a3' => A3Harga::where('a3_bahan_id', $bahanId)->where('aktif', true)->exists(),
            'banner' => BannerHarga::where('banner_bahan_id', $bahanId)->where('aktif', true)->exists(),
            'dtf' => DtfHarga::where('dtf_bahan_id', $bahanId)->where('aktif', true)->exists(),
            'indoor' => IndoorHarga::where('indoor_bahan_id', $bahanId)->where('aktif', true)->exists(),
            'textile' => TextileHarga::where('textile_bahan_id', $bahanId)->where('aktif', true)->exists(),
            'cutting' => CuttingHarga::where('cutting_bahan_id', $bahanId)->where('aktif', true)->exists(),
            default => false,
        };
    }

    public function hitungA3(int $bahanId, string $sisi, int $qty, array $finishingIds = []): int
    {
        if ($bahanId <= 0 || $qty <= 0) {
            return 0;
        }

        $hargaSatuan = A3Harga::where('a3_bahan_id', $bahanId)
            ->whereRaw('LOWER(sisi) = ?', [strtolower(trim($sisi))])
            ->where('aktif', true)
            ->get();

        $tier = $this->cariHargaTier($hargaSatuan, $qty);

        if (! $tier) {
            return 0;
        }

        $total = (int) $tier->harga * $qty;

        foreach ($finishingIds as $finishingId) {
            $finishingHarga = A3FinishingHarga::where('a3_finishing_id', $finishingId)
                ->where('aktif', true)
                ->get();

            $finTier = $this->cariHargaTier($finishingHarga, $qty);

            if ($finTier) {
                $total += (int) $finTier->harga * $qty;
            }
        }

        return $total;
    }

    public function hitungPerLuas(string $jenis, int $bahanId, float $luasM2, array $finishingIds = []): int
    {
        $luas = max(1, (int) ceil($luasM2));

        $hargaQuery = match ($jenis) {
            'banner' => BannerHarga::where('banner_bahan_id', $bahanId)->where('aktif', true),
            'dtf' => DtfHarga::where('dtf_bahan_id', $bahanId)->where('aktif', true),
            'indoor' => IndoorHarga::where('indoor_bahan_id', $bahanId)->where('aktif', true),
            'textile' => TextileHarga::where('textile_bahan_id', $bahanId)->where('aktif', true),
            'cutting' => CuttingHarga::where('cutting_bahan_id', $bahanId)->where('aktif', true),
            default => null,
        };

        if (! $hargaQuery) {
            return 0;
        }

        $tier = $this->cariHargaTier($hargaQuery->get(), $luas);
        $total = $tier ? (int) $tier->harga * $luas : 0;

        $finishingQuery = match ($jenis) {
            'banner' => BannerFinishingHarga::query(),
            'dtf' => DtfFinishingHarga::query(),
            'indoor' => IndoorFinishingHarga::query(),
            'textile' => TextileFinishingHarga::query(),
            'cutting' => CuttingFinishingHarga::query(),
            default => null,
        };

        if (! $finishingQuery) {
            return $total;
        }

        $finishingIdColumn = match ($jenis) {
            'banner' => 'banner_finishing_id',
            'dtf' => 'dtf_finishing_id',
            'indoor' => 'indoor_finishing_id',
            'textile' => 'textile_finishing_id',
            'cutting' => 'cutting_finishing_id',
            default => null,
        };

        foreach ($finishingIds as $finishingId) {
            $finishingHarga = (clone $finishingQuery)
                ->where($finishingIdColumn, $finishingId)
                ->where('aktif', true)
                ->get();

            $finTier = $this->cariHargaTier($finishingHarga, $luas);

            if ($finTier) {
                $total += (int) $finTier->harga * $luas;
            }
        }

        return $total;
    }

    public function validasiFinishingCutting(int $bahanId, array $finishingIds): bool
    {
        $bahan = CuttingBahan::find($bahanId);

        if (! $bahan) {
            return false;
        }

        $bolehKissCut = str_contains($bahan->nama_bahan, 'Size A3+');

        foreach ($finishingIds as $finishingId) {
            $finishing = CuttingFinishing::find($finishingId);

            if (! $finishing) {
                return false;
            }

            if ($finishing->nama_finishing === 'Kiss Cut' && ! $bolehKissCut) {
                return false;
            }
        }

        return true;
    }

    public function cariHargaTier(Collection $hargas, int $nilai): ?object
    {
        foreach ($hargas as $harga) {
            $min = $harga->qty_min ?? $harga->luas_min ?? 0;
            $max = $harga->qty_max ?? $harga->luas_max ?? PHP_INT_MAX;

            if ($nilai >= $min && $nilai <= $max) {
                return $harga;
            }
        }

        return $hargas->first();
    }
}
