<?php

namespace Database\Seeders;

use App\Models\TextileBahan;
use App\Models\TextileFinishing;
use App\Models\TextileFinishingHarga;
use App\Models\TextileHarga;
use Illuminate\Database\Seeder;

class TextileSeeder extends Seeder
{
    public function run(): void
    {
        if (TextileBahan::count() > 0) {
            $this->command?->line('  TextileSeeder: data sudah ada, dilewati.');

            return;
        }

        $bahans = [
            'Cotton Combed 24s',
            'Cotton Combed 30s',
            'Polyester',
            'Dri-Fit',
            'Fleece',
            'TC (Teteron Cotton)',
            'Rib Cotton',
        ];

        $bahanIds = [];

        foreach ($bahans as $nama) {
            $bahanIds[$nama] = TextileBahan::create([
                'nama_bahan' => $nama,
                'aktif' => true,
            ])->id;
        }

        $finishings = [
            'Sablon Plastisol',
            'Sablon DTF Transfer',
            'Bordir',
            'Jahit',
            'Potong Pola',
            'Press',
        ];

        $finishingIds = [];

        foreach ($finishings as $nama) {
            $finishingIds[$nama] = TextileFinishing::create([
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
            'Cotton Combed 24s' => [75000, 68000, 60000],
            'Cotton Combed 30s' => [80000, 72000, 65000],
            'Polyester' => [65000, 58000, 52000],
            'Dri-Fit' => [95000, 85000, 75000],
            'Fleece' => [110000, 98000, 88000],
            'TC (Teteron Cotton)' => [70000, 63000, 56000],
            'Rib Cotton' => [85000, 76000, 68000],
        ];

        foreach ($hargaPerBahan as $namaBahan => $hargas) {
            foreach ($hargaTiers as $i => $tier) {
                TextileHarga::create([
                    'textile_bahan_id' => $bahanIds[$namaBahan],
                    'luas_min' => $tier['luas_min'],
                    'luas_max' => $tier['luas_max'],
                    'harga' => $hargas[$i],
                    'aktif' => true,
                ]);
            }
        }

        $finishingHargas = [
            'Sablon Plastisol' => 20000,
            'Sablon DTF Transfer' => 18000,
            'Bordir' => 35000,
            'Jahit' => 15000,
            'Potong Pola' => 0,
            'Press' => 12000,
        ];

        foreach ($finishingHargas as $namaFinishing => $harga) {
            TextileFinishingHarga::create([
                'textile_finishing_id' => $finishingIds[$namaFinishing],
                'luas_min' => 1,
                'luas_max' => 999,
                'harga' => $harga,
                'aktif' => true,
            ]);
        }

        $this->command?->line('  TextileSeeder: '.count($bahans).' bahan, '.count($finishings).' finishing, harga terisi.');
    }
}
