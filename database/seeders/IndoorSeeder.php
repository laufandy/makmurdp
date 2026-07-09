<?php

namespace Database\Seeders;

use App\Models\IndoorBahan;
use App\Models\IndoorFinishing;
use App\Models\IndoorFinishingHarga;
use App\Models\IndoorHarga;
use Illuminate\Database\Seeder;

class IndoorSeeder extends Seeder
{
    public function run(): void
    {
        if (IndoorBahan::count() > 0) {
            $this->command?->line('  IndoorSeeder: data sudah ada, dilewati.');

            return;
        }

        $bahans = [
            'HVS 80gr A3+',
            'HVS 100gr A3+',
            'Ivory 230gr',
            'Art Paper 150gr',
            'BC (Board Carton)',
            'Linen',
            'Concorde',
            'Photo Paper Glossy',
            'Vinyl Stiker Indoor',
        ];

        $bahanIds = [];

        foreach ($bahans as $nama) {
            $bahanIds[$nama] = IndoorBahan::create([
                'nama_bahan' => $nama,
                'aktif' => true,
            ])->id;
        }

        $finishings = [
            'Laminasi Glossy',
            'Laminasi Doff',
            'Potong Biasa',
            'Lipat',
            'Jahit Kawat (Spiral)',
            'Cutting Stiker',
        ];

        $finishingIds = [];

        foreach ($finishings as $nama) {
            $finishingIds[$nama] = IndoorFinishing::create([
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
            'HVS 80gr A3+' => [25000, 22000, 20000],
            'HVS 100gr A3+' => [28000, 25000, 23000],
            'Ivory 230gr' => [35000, 32000, 30000],
            'Art Paper 150gr' => [40000, 37000, 35000],
            'BC (Board Carton)' => [45000, 42000, 40000],
            'Linen' => [50000, 47000, 45000],
            'Concorde' => [48000, 45000, 43000],
            'Photo Paper Glossy' => [55000, 52000, 50000],
            'Vinyl Stiker Indoor' => [60000, 55000, 50000],
        ];

        foreach ($hargaPerBahan as $namaBahan => $hargas) {
            foreach ($hargaTiers as $i => $tier) {
                IndoorHarga::create([
                    'indoor_bahan_id' => $bahanIds[$namaBahan],
                    'luas_min' => $tier['luas_min'],
                    'luas_max' => $tier['luas_max'],
                    'harga' => $hargas[$i],
                    'aktif' => true,
                ]);
            }
        }

        $finishingHargas = [
            'Laminasi Glossy' => 12000,
            'Laminasi Doff' => 10000,
            'Potong Biasa' => 0,
            'Lipat' => 5000,
            'Jahit Kawat (Spiral)' => 15000,
            'Cutting Stiker' => 8000,
        ];

        foreach ($finishingHargas as $namaFinishing => $harga) {
            IndoorFinishingHarga::create([
                'indoor_finishing_id' => $finishingIds[$namaFinishing],
                'luas_min' => 1,
                'luas_max' => 999,
                'harga' => $harga,
                'aktif' => true,
            ]);
        }

        $this->command?->line('  IndoorSeeder: '.count($bahans).' bahan, '.count($finishings).' finishing, harga terisi.');
    }
}
