<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('banners')) {
            Schema::rename('banners', 'slider_banners');

            return;
        }

        if (! Schema::hasTable('slider_banners')) {
            Schema::create('slider_banners', function (Blueprint $table) {
                $table->id();
                $table->string('judul');
                $table->string('gambar');
                $table->boolean('aktif')->default(true);
                $table->integer('urutan')->default(1);
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('slider_banners') && ! Schema::hasTable('banners')) {
            Schema::rename('slider_banners', 'banners');
        }
    }
};
