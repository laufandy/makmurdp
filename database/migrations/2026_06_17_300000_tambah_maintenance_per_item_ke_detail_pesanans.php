<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('detail_pesanans', function (Blueprint $table) {
            if (! Schema::hasColumn('detail_pesanans', 'dalam_maintenance')) {
                $table->boolean('dalam_maintenance')->default(false)->after('keterangan_produksi');
            }
            if (! Schema::hasColumn('detail_pesanans', 'keterangan_maintenance')) {
                $table->text('keterangan_maintenance')->nullable()->after('dalam_maintenance');
            }
        });

        $legacyMaintenance = \Illuminate\Support\Facades\DB::table('pesanans')
            ->where('status', 'Maintenance')
            ->pluck('id');

        foreach ($legacyMaintenance as $pesananId) {
            \Illuminate\Support\Facades\DB::table('detail_pesanans')
                ->where('pesanan_id', $pesananId)
                ->update([
                    'dalam_maintenance' => true,
                    'status_produksi' => 'Proses Produksi',
                ]);

            \Illuminate\Support\Facades\DB::table('pesanans')
                ->where('id', $pesananId)
                ->update(['status' => 'Produksi']);
        }
    }

    public function down(): void
    {
        Schema::table('detail_pesanans', function (Blueprint $table) {
            if (Schema::hasColumn('detail_pesanans', 'keterangan_maintenance')) {
                $table->dropColumn('keterangan_maintenance');
            }
            if (Schema::hasColumn('detail_pesanans', 'dalam_maintenance')) {
                $table->dropColumn('dalam_maintenance');
            }
        });
    }
};
