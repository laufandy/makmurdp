<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('a3_finishings')) {
            return;
        }

        Schema::create('a3_finishings', function (Blueprint $table) {
            $table->id();
            $table->string('nama_finishing')->nullable();
            $table->boolean('aktif')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('a3_finishings');
    }
};
