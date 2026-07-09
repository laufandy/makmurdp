<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('produks', function (Blueprint $table) {
            if (! Schema::hasColumn('produks', 'produk_sistem')) {
                $table->string('produk_sistem', 50)->nullable()->after('jenis_perhitungan');
            }

            if (! Schema::hasColumn('produks', 'aktif')) {
                $table->boolean('aktif')->default(true)->after('produk_sistem');
            }

            if (! Schema::hasColumn('produks', 'gambar')) {
                $table->string('gambar')->nullable()->after('aktif');
            }
        });
    }

    public function down(): void
    {
        Schema::table('produks', function (Blueprint $table) {
            $columns = ['produk_sistem', 'aktif', 'gambar'];

            foreach ($columns as $column) {
                if (Schema::hasColumn('produks', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
