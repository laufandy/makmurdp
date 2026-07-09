<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('produks', function (Blueprint $table) {
            if (! Schema::hasColumn('produks', 'harga_dasar')) {
                $table->bigInteger('harga_dasar')->nullable()->after('jenis_perhitungan');
            }

            if (! Schema::hasColumn('produks', 'unggulan')) {
                $table->boolean('unggulan')->default(false)->after('updated_at');
            }
        });
    }

    public function down(): void
    {
        Schema::table('produks', function (Blueprint $table) {
            if (Schema::hasColumn('produks', 'harga_dasar')) {
                $table->dropColumn('harga_dasar');
            }

            if (Schema::hasColumn('produks', 'unggulan')) {
                $table->dropColumn('unggulan');
            }
        });
    }
};
