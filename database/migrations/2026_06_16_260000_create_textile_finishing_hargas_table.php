<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('textile_finishing_hargas')) {
            return;
        }

        Schema::create('textile_finishing_hargas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('textile_finishing_id');
            $table->integer('luas_min');
            $table->integer('luas_max');
            $table->bigInteger('harga');
            $table->boolean('aktif')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('textile_finishing_hargas');
    }
};
