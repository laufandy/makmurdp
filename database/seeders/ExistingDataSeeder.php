<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class ExistingDataSeeder extends Seeder
{
    /**
     * Urutan insert mengikuti foreign key.
     */
    private array $tableOrder = [
        'users',
        'customers',
        'bahans',
        'slider_banners',
        'paket_produks',
        'paket_produk_hargas',
        'sub_paket_produks',
        'a3_bahans',
        'a3_finishings',
        'a3_hargas',
        'a3_finishing_hargas',
        'banner_bahans',
        'banner_finishings',
        'banner_hargas',
        'banner_finishing_hargas',
        'dtf_bahans',
        'dtf_finishings',
        'dtf_hargas',
        'dtf_finishing_hargas',
        'indoor_bahans',
        'indoor_finishings',
        'indoor_hargas',
        'indoor_finishing_hargas',
        'textile_bahans',
        'textile_finishings',
        'textile_hargas',
        'textile_finishing_hargas',
        'pesanans',
        'detail_pesanans',
    ];

    public function run(): void
    {
        $path = database_path('seeders/data/existing_data.json');

        if (! file_exists($path)) {
            $this->command?->error('File existing_data.json tidak ditemukan. Jalankan: php database/scripts/export_existing_data.php');

            return;
        }

        $data = json_decode(file_get_contents($path), true);

        if (! is_array($data)) {
            $this->command?->error('existing_data.json tidak valid.');

            return;
        }

        Schema::disableForeignKeyConstraints();

        foreach ($this->tableOrder as $table) {
            if (! Schema::hasTable($table)) {
                continue;
            }

            DB::table($table)->truncate();

            $rows = $data[$table] ?? [];

            if ($rows === []) {
                $this->command?->line("  {$table}: (kosong)");

                continue;
            }

            foreach (array_chunk($rows, 100) as $chunk) {
                DB::table($table)->insert($chunk);
            }

            $maxId = collect($rows)->max('id');

            if ($maxId) {
                DB::statement(
                    "ALTER TABLE `{$table}` AUTO_INCREMENT = ".((int) $maxId + 1)
                );
            }

            $this->command?->line('  '.$table.': '.count($rows).' baris');
        }

        Schema::enableForeignKeyConstraints();
    }
}
