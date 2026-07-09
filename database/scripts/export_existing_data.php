<?php

/**
 * One-time script: export business tables to seeder PHP files.
 * Run: php database/scripts/export_existing_data.php
 */

require __DIR__.'/../../vendor/autoload.php';

$app = require __DIR__.'/../../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

$tables = [
    'users',
    'customers',
    'bahans',
    'slider_banners',
    'paket_produks',
    'paket_produk_hargas',
    'sub_paket_produks',
    'pesanans',
    'detail_pesanans',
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
];

$export = [];

foreach ($tables as $table) {
    if (! Schema::hasTable($table)) {
        echo "SKIP (no table): {$table}\n";
        continue;
    }

    $rows = DB::table($table)->orderBy('id')->get();
    $export[$table] = json_decode(json_encode($rows), true);
    echo "EXPORT {$table}: ".count($export[$table])." rows\n";
}

$jsonPath = __DIR__.'/../seeders/data/existing_data.json';
if (! is_dir(dirname($jsonPath))) {
    mkdir(dirname($jsonPath), 0755, true);
}

file_put_contents($jsonPath, json_encode($export, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
echo "Written: {$jsonPath}\n";
