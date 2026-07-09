<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('produk_hargas', function (Blueprint $table) {

            $table->id();

            $table->foreignId('produk_id')
                  ->constrained('produks')
                  ->cascadeOnDelete();

            $table->string('nama_varian');

            $table->integer('minimal_qty')
                  ->default(1);

            $table->integer('harga');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('produk_hargas');
    }
};