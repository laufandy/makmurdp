<?php

namespace Database\Seeders;

use App\Models\CuttingBahan;
use App\Models\CuttingFinishing;
use App\Models\CuttingFinishingHarga;
use App\Models\CuttingHarga;
use Illuminate\Database\Seeder;

class CuttingSeeder extends Seeder
{
    public function run(): void
    {
        $bahans = [
            'Size A3+ — Vinyl',
            'Size A3+ — Bontax',
            'Size A3+ — Transparan',
            'Size A3+ — Art Paper 230 GSM',
            'Size A3+ — Art Paper 260 GSM',
            'Size A3+ — Art Paper 310 GSM',
            'Mesin UV 35x50 — Transparan (Tanpa Tinta Putih)',
            'Mesin UV 35x50 — Transparan (Tinta Putih)',
            'Mesin UV 35x50 — Ritrama',
        ];

        $bahanIds = [];

        foreach ($bahans as $nama) {
            $bahan = CuttingBahan::firstOrCreate(
                ['nama_bahan' => $nama],
                ['aktif' => true]
            );
            $bahanIds[$nama] = $bahan->id;
        }

        $finishings = ['Kiss Cut', 'Die Cut'];
        $finishingIds = [];

        foreach ($finishings as $nama) {
            $finishing = CuttingFinishing::firstOrCreate(
                ['nama_finishing' => $nama],
                ['aktif' => true]
            );
            $finishingIds[$nama] = $finishing->id;
        }

        foreach ($bahanIds as $namaBahan => $bahanId) {
            if (CuttingHarga::where('cutting_bahan_id', $bahanId)->exists()) {
                continue;
            }

            CuttingHarga::create([
                'cutting_bahan_id' => $bahanId,
                'luas_min' => 0,
                'luas_max' => 999,
                'harga' => 0,
                'aktif' => true,
            ]);
        }

        foreach ($finishingIds as $namaFinishing => $finishingId) {
            if (CuttingFinishingHarga::where('cutting_finishing_id', $finishingId)->exists()) {
                continue;
            }

            CuttingFinishingHarga::create([
                'cutting_finishing_id' => $finishingId,
                'luas_min' => 0,
                'luas_max' => 999,
                'harga' => 0,
                'aktif' => true,
            ]);
        }

        $this->command?->line('  CuttingSeeder: '.count($bahans).' bahan, '.count($finishings).' finishing.');
    }
}
