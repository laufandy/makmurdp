<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
{
    Schema::create('pesanans', function (Blueprint $table) {

        $table->id();

        $table->string('kode_unik')->unique();

        $table->string('nama_customer');

        $table->string('nomor_hp');

        $table->enum('status', [
            'Menunggu Verifikasi',
            'Terverifikasi',
            'Menunggu Pembayaran',
            'DP',
            'Lunas',
            'Bayar Saat Ambil',
            'Produksi',
            'Done',
            'Diambil',
            'Maintenance'
        ])->default('Menunggu Verifikasi');

        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pesanans');
    }
};
