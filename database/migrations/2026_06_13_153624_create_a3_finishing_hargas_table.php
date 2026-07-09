<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('a3_finishing_hargas')) {
            return;
        }

        Schema::create('a3_finishing_hargas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('a3_finishing_id');
            $table->integer('qty_min');
            $table->integer('qty_max');
            $table->bigInteger('harga');
            $table->boolean('aktif')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('a3_finishing_hargas');
    }
};
