<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('keranjang_lampirans', function (Blueprint $table) {
            $table->id();
            $table->uuid('keranjang_item_id')->index();
            $table->string('session_id', 100)->nullable()->index();
            $table->string('nama_asli');
            $table->string('path');
            $table->string('mime', 100)->nullable();
            $table->unsignedBigInteger('ukuran_byte')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('keranjang_lampirans');
    }
};
