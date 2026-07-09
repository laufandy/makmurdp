<?php

namespace Database\Seeders;

use App\Models\DtfBahan;
use App\Models\DtfFinishing;
use App\Models\DtfFinishingHarga;
use App\Models\DtfHarga;
use Illuminate\Database\Seeder;

class DtfSeeder extends Seeder
{
    public function run(): void
    {
        if (DtfBahan::count() > 0) {
            $this->command?->line('  DtfSeeder: data sudah ada, dilewati.');

            return;
        }

        $bahans = [
            'DTF Film 30cm',
            'DTF Film 60cm',
            'DTF Film Cold Peel',
            'DTF Film Hot Peel',
            'DTF Film Premium 75 micron',
            'DTF PET Transfer A4',
        ];

        $bahanIds = [];

        foreach ($bahans as $nama) {
            $bahanIds[$nama] = DtfBahan::create([
                'nama_bahan' => $nama,
                'aktif' => true,
            ])->id;
        }

        $finishings = [
            'Press / Setrika',
            'Weeding',
            'Potong Pola',
            'Double Hit (White + Color)',
            'Laminasi TPU',
        ];

        $finishingIds = [];

        foreach ($finishings as $nama) {
            $finishingIds[$nama] = DtfFinishing::create([
                'nama_finishing' => $nama,
                'aktif' => true,
            ])->id;
        }

        $hargaTiers = [
            ['luas_min' => 1, 'luas_max' => 5],
            ['luas_min' => 6, 'luas_max' => 20],
            ['luas_min' => 21, 'luas_max' => 999],
        ];

        $hargaPerBahan = [
            'DTF Film 30cm' => [90000, 80000, 70000],
            'DTF Film 60cm' => [95000, 85000, 75000],
            'DTF Film Cold Peel' => [100000, 90000, 80000],
            'DTF Film Hot Peel' => [100000, 90000, 80000],
            'DTF Film Premium 75 micron' => [120000, 105000, 90000],
            'DTF PET Transfer A4' => [85000, 75000, 65000],
        ];

        foreach ($hargaPerBahan as $namaBahan => $hargas) {
            foreach ($hargaTiers as $i => $tier) {
                DtfHarga::create([
                    'dtf_bahan_id' => $bahanIds[$namaBahan],
                    'luas_min' => $tier['luas_min'],
                    'luas_max' => $tier['luas_max'],
                    'harga' => $hargas[$i],
                    'aktif' => true,
                ]);
            }
        }

        $finishingHargas = [
            'Press / Setrika' => 15000,
            'Weeding' => 10000,
            'Potong Pola' => 0,
            'Double Hit (White + Color)' => 25000,
            'Laminasi TPU' => 12000,
        ];

        foreach ($finishingHargas as $namaFinishing => $harga) {
            DtfFinishingHarga::create([
                'dtf_finishing_id' => $finishingIds[$namaFinishing],
                'luas_min' => 1,
                'luas_max' => 999,
                'harga' => $harga,
                'aktif' => true,
            ]);
        }

        $this->command?->line('  DtfSeeder: '.count($bahans).' bahan, '.count($finishings).' finishing, harga terisi.');
    }
}
