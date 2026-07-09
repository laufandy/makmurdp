<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasColumn('paket_produks', 'prefix_produksi')
            && ! Schema::hasColumn('paket_produks', 'departemen_produksi')) {
            Schema::table('paket_produks', function (Blueprint $table) {
                $table->renameColumn('prefix_produksi', 'departemen_produksi');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('paket_produks', 'departemen_produksi')
            && ! Schema::hasColumn('paket_produks', 'prefix_produksi')) {
            Schema::table('paket_produks', function (Blueprint $table) {
                $table->renameColumn('departemen_produksi', 'prefix_produksi');
            });
        }
    }
};
