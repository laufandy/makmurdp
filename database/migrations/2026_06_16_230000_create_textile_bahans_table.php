<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('textile_bahans')) {
            return;
        }

        Schema::create('textile_bahans', function (Blueprint $table) {
            $table->id();
            $table->string('nama_bahan')->nullable();
            $table->boolean('aktif')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('textile_bahans');
    }
};
