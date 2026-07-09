<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed data dari database produksi yang sudah ada.
     *
     * Untuk memperbarui data seed, jalankan sebelum migrate:fresh:
     *   php database/scripts/export_existing_data.php
     */
    public function run(): void
    {
        $this->call(ExistingDataSeeder::class);
        $this->call(PaketProdukSeeder::class);
        $this->call(BannerSeeder::class);
        $this->call(DtfSeeder::class);
        $this->call(IndoorSeeder::class);
        $this->call(TextileSeeder::class);
        $this->call(CuttingSeeder::class);
    }
}
