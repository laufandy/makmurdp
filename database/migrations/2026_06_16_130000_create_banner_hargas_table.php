<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('banner_hargas')) {
            return;
        }

        Schema::create('banner_hargas', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('banner_bahan_id')->nullable();
            $table->integer('luas_min')->nullable();
            $table->integer('luas_max')->nullable();
            $table->integer('harga')->nullable();
            $table->boolean('aktif')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('banner_hargas');
    }
};
