<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pesanans', function (Blueprint $table) {
            if (! Schema::hasColumn('pesanans', 'diambil_at')) {
                $table->timestamp('diambil_at')->nullable()->after('keterangan_admin');
            }
            if (! Schema::hasColumn('pesanans', 'diambil_oleh')) {
                $table->foreignId('diambil_oleh')->nullable()->after('diambil_at')->constrained('users')->nullOnDelete();
            }
        });
    }

    public function down(): void
    {
        Schema::table('pesanans', function (Blueprint $table) {
            if (Schema::hasColumn('pesanans', 'diambil_oleh')) {
                $table->dropForeign(['diambil_oleh']);
                $table->dropColumn('diambil_oleh');
            }
            if (Schema::hasColumn('pesanans', 'diambil_at')) {
                $table->dropColumn('diambil_at');
            }
        });
    }
};
