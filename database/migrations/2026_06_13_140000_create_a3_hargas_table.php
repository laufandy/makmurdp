<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('a3_hargas')) {
            return;
        }

        Schema::create('a3_hargas', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('a3_bahan_id')->nullable();
            $table->string('sisi', 20)->nullable();
            $table->integer('qty_min')->nullable();
            $table->integer('qty_max')->nullable();
            $table->integer('harga')->nullable();
            $table->boolean('aktif')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('a3_hargas');
    }
};
