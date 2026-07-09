<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('produks', function (Blueprint $table) {
            $table->id();
            $table->string('kategori');
            $table->string('nama_produk');
            $table->foreignId('bahan_id')
                ->nullable()
                ->constrained('bahans')
                ->nullOnDelete();
            $table->string('jenis_perhitungan');
            $table->bigInteger('harga_dasar')->nullable();
            $table->string('produk_sistem', 50)->nullable();
            $table->boolean('aktif')->default(true);
            $table->string('gambar')->nullable();
            $table->text('keterangan')->nullable();
            $table->timestamps();
            $table->boolean('unggulan')->default(false);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('produks');
    }
};
