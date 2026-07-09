<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('detail_pesanans', function (Blueprint $table) {
            if (! Schema::hasColumn('detail_pesanans', 'a3_bahan_id')) {
                $table->unsignedBigInteger('a3_bahan_id')->nullable()->after('updated_at');
            }

            if (! Schema::hasColumn('detail_pesanans', 'sisi')) {
                $table->string('sisi', 20)->nullable()->after('a3_bahan_id');
            }

            if (! Schema::hasColumn('detail_pesanans', 'a3_finishing_id')) {
                $table->unsignedBigInteger('a3_finishing_id')->nullable()->after('sisi');
            }

            if (! Schema::hasColumn('detail_pesanans', 'file_desain')) {
                $table->string('file_desain')->nullable()->after('a3_finishing_id');
            }

            if (! Schema::hasColumn('detail_pesanans', 'catatan')) {
                $table->text('catatan')->nullable()->after('file_desain');
            }
        });
    }

    public function down(): void
    {
        Schema::table('detail_pesanans', function (Blueprint $table) {
            $columns = ['a3_bahan_id', 'sisi', 'a3_finishing_id', 'file_desain', 'catatan'];

            foreach ($columns as $column) {
                if (Schema::hasColumn('detail_pesanans', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
