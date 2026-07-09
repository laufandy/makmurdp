<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasColumn('paket_produks', 'prefix_bahan')) {
            Schema::table('paket_produks', function (Blueprint $table) {
                $table->dropColumn('prefix_bahan');
            });
        }
    }

    public function down(): void
    {
        if (! Schema::hasColumn('paket_produks', 'prefix_bahan')) {
            Schema::table('paket_produks', function (Blueprint $table) {
                $table->string('prefix_bahan', 50)->nullable()->after('nama_produk');
            });
        }
    }
};
