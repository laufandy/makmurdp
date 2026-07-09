<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('textile_hargas')) {
            return;
        }

        Schema::create('textile_hargas', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('textile_bahan_id')->nullable();
            $table->integer('luas_min')->nullable();
            $table->integer('luas_max')->nullable();
            $table->integer('harga')->nullable();
            $table->boolean('aktif')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('textile_hargas');
    }
};
