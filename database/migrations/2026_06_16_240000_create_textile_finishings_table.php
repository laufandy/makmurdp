<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('textile_finishings')) {
            return;
        }

        Schema::create('textile_finishings', function (Blueprint $table) {
            $table->id();
            $table->string('nama_finishing')->nullable();
            $table->boolean('aktif')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('textile_finishings');
    }
};
