<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('cutting_finishing_hargas')) {
            return;
        }

        Schema::create('cutting_finishing_hargas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cutting_finishing_id');
            $table->integer('luas_min');
            $table->integer('luas_max');
            $table->bigInteger('harga');
            $table->boolean('aktif')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cutting_finishing_hargas');
    }
};
