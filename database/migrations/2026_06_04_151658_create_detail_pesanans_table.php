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
    Schema::create('detail_pesanans', function (Blueprint $table) {

        $table->id();

        $table->foreignId('pesanan_id')
              ->constrained('pesanans')
              ->cascadeOnDelete();

        $table->foreignId('produk_id')
              ->constrained('produks')
              ->cascadeOnDelete();

        $table->integer('qty')
              ->default(1);

        $table->string('ukuran')
              ->nullable();

        $table->integer('harga');

        $table->timestamp('estimasi_selesai')
              ->nullable();

        $table->string('status')
              ->default('Menunggu Produksi');

        $table->timestamps();
    });
}
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('detail_pesanans');
    }
};
