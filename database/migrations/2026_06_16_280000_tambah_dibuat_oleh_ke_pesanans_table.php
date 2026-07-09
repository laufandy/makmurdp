<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pesanans', function (Blueprint $table) {
            if (! Schema::hasColumn('pesanans', 'dibuat_oleh')) {
                $table->foreignId('dibuat_oleh')
                    ->nullable()
                    ->after('customer_id')
                    ->constrained('users')
                    ->nullOnDelete();
            }
        });
    }

    public function down(): void
    {
        Schema::table('pesanans', function (Blueprint $table) {
            if (Schema::hasColumn('pesanans', 'dibuat_oleh')) {
                $table->dropForeign(['dibuat_oleh']);
                $table->dropColumn('dibuat_oleh');
            }
        });
    }
};
