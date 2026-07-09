<?php

namespace Database\Seeders;

use App\Models\BannerBahan;
use App\Models\BannerFinishing;
use App\Models\BannerFinishingHarga;
use App\Models\BannerHarga;
use Illuminate\Database\Seeder;

class BannerSeeder extends Seeder
{
    public function run(): void
    {
        if (BannerBahan::count() > 0) {
            $this->command?->line('  BannerSeeder: data sudah ada, dilewati.');

            return;
        }

        $bahans = [
            'Flexy China 280 gr',
            'Flexy Korea 440 gr',
            'Frontlit',
            'Backlit',
            'Blackout',
            'Vinyl Glossy',
            'Vinyl Matte',
            'Albatros',
            'Stiker Outdoor',
        ];

        $bahanIds = [];

        foreach ($bahans as $nama) {
            $bahanIds[$nama] = BannerBahan::create([
                'nama_bahan' => $nama,
                'aktif' => true,
            ])->id;
        }

        $finishings = [
            'Piping / Welding',
            'Mata Ayam (Grommet)',
            'Laminasi Glossy',
            'Laminasi Doff',
            'Potong',
            'Jahit',
        ];

        $finishingIds = [];

        foreach ($finishings as $nama) {
            $finishingIds[$nama] = BannerFinishing::create([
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
            'Flexy China 280 gr' => [35000, 30000, 25000],
            'Flexy Korea 440 gr' => [45000, 40000, 35000],
            'Frontlit' => [45000, 40000, 35000],
            'Backlit' => [60000, 55000, 50000],
            'Blackout' => [50000, 45000, 40000],
            'Vinyl Glossy' => [40000, 35000, 30000],
            'Vinyl Matte' => [42000, 37000, 32000],
            'Albatros' => [55000, 50000, 45000],
            'Stiker Outdoor' => [38000, 33000, 28000],
        ];

        foreach ($hargaPerBahan as $namaBahan => $hargas) {
            foreach ($hargaTiers as $i => $tier) {
                BannerHarga::create([
                    'banner_bahan_id' => $bahanIds[$namaBahan],
                    'luas_min' => $tier['luas_min'],
                    'luas_max' => $tier['luas_max'],
                    'harga' => $hargas[$i],
                    'aktif' => true,
                ]);
            }
        }

        $finishingHargas = [
            'Piping / Welding' => 8000,
            'Mata Ayam (Grommet)' => 3000,
            'Laminasi Glossy' => 15000,
            'Laminasi Doff' => 12000,
            'Potong' => 0,
            'Jahit' => 5000,
        ];

        foreach ($finishingHargas as $namaFinishing => $harga) {
            BannerFinishingHarga::create([
                'banner_finishing_id' => $finishingIds[$namaFinishing],
                'luas_min' => 1,
                'luas_max' => 999,
                'harga' => $harga,
                'aktif' => true,
            ]);
        }

        $this->command?->line('  BannerSeeder: '.count($bahans).' bahan, '.count($finishings).' finishing, harga terisi.');
    }
}
