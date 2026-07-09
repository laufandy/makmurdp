<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('produks')) {
            return;
        }

        Schema::disableForeignKeyConstraints();

        if (Schema::hasTable('detail_pesanans')) {
            Schema::table('detail_pesanans', function (Blueprint $table) {
                $table->dropForeign(['produk_id']);
            });
        }

        if (Schema::hasTable('produk_hargas')) {
            Schema::table('produk_hargas', function (Blueprint $table) {
                $table->dropForeign(['produk_id']);
            });
        }

        if (Schema::hasTable('sub_produks')) {
            Schema::table('sub_produks', function (Blueprint $table) {
                $table->dropForeign(['produk_id']);
            });
        }

        if (Schema::hasColumn('produks', 'bahan_id')) {
            Schema::table('produks', function (Blueprint $table) {
                $table->dropForeign(['bahan_id']);
            });
        }

        Schema::rename('produks', 'paket_produks');

        if (Schema::hasTable('produk_hargas')) {
            Schema::rename('produk_hargas', 'paket_produk_hargas');
        }

        if (Schema::hasTable('sub_produks')) {
            Schema::rename('sub_produks', 'sub_paket_produks');
        }

        Schema::table('paket_produks', function (Blueprint $table) {
            if (Schema::hasColumn('paket_produks', 'bahan_id')) {
                $table->dropColumn('bahan_id');
            }

            if (! Schema::hasColumn('paket_produks', 'prefix_bahan')) {
                $table->string('prefix_bahan', 50)->nullable()->after('nama_produk');
            }
        });

        if (Schema::hasColumn('paket_produks', 'produk_sistem')) {
            Schema::table('paket_produks', function (Blueprint $table) {
                $table->renameColumn('produk_sistem', 'prefix_produksi');
            });
        }

        DB::table('paket_produks')
            ->where('prefix_produksi', 'A3')
            ->update(['prefix_produksi' => 'a3']);

        DB::table('paket_produks')
            ->where('prefix_produksi', 'Indoor')
            ->update(['prefix_produksi' => 'indoor']);

        DB::table('paket_produks')
            ->where('prefix_produksi', 'Outdoor')
            ->update(['prefix_produksi' => 'banner']);

        DB::table('paket_produks')
            ->where('prefix_produksi', '1')
            ->update(['prefix_produksi' => 'banner']);

        if (Schema::hasTable('paket_produk_hargas')) {
            Schema::table('paket_produk_hargas', function (Blueprint $table) {
                $table->foreign('produk_id')
                    ->references('id')
                    ->on('paket_produks')
                    ->cascadeOnDelete();
            });
        }

        if (Schema::hasTable('sub_paket_produks')) {
            Schema::table('sub_paket_produks', function (Blueprint $table) {
                $table->foreign('produk_id')
                    ->references('id')
                    ->on('paket_produks')
                    ->cascadeOnDelete();
            });
        }

        if (Schema::hasTable('detail_pesanans')) {
            Schema::table('detail_pesanans', function (Blueprint $table) {
                $table->foreign('produk_id')
                    ->references('id')
                    ->on('paket_produks')
                    ->cascadeOnDelete();
            });
        }

        Schema::enableForeignKeyConstraints();
    }

    public function down(): void
    {
        if (! Schema::hasTable('paket_produks')) {
            return;
        }

        Schema::disableForeignKeyConstraints();

        if (Schema::hasTable('detail_pesanans')) {
            Schema::table('detail_pesanans', function (Blueprint $table) {
                $table->dropForeign(['produk_id']);
            });
        }

        if (Schema::hasTable('paket_produk_hargas')) {
            Schema::table('paket_produk_hargas', function (Blueprint $table) {
                $table->dropForeign(['produk_id']);
            });
        }

        if (Schema::hasTable('sub_paket_produks')) {
            Schema::table('sub_paket_produks', function (Blueprint $table) {
                $table->dropForeign(['produk_id']);
            });
        }

        if (Schema::hasColumn('paket_produks', 'prefix_produksi')) {
            Schema::table('paket_produks', function (Blueprint $table) {
                $table->renameColumn('prefix_produksi', 'produk_sistem');
            });
        }

        Schema::table('paket_produks', function (Blueprint $table) {
            if (Schema::hasColumn('paket_produks', 'prefix_bahan')) {
                $table->dropColumn('prefix_bahan');
            }

            if (! Schema::hasColumn('paket_produks', 'bahan_id')) {
                $table->foreignId('bahan_id')
                    ->nullable()
                    ->after('nama_produk')
                    ->constrained('bahans')
                    ->nullOnDelete();
            }
        });

        if (Schema::hasTable('sub_paket_produks')) {
            Schema::rename('sub_paket_produks', 'sub_produks');
        }

        if (Schema::hasTable('paket_produk_hargas')) {
            Schema::rename('paket_produk_hargas', 'produk_hargas');
        }

        Schema::rename('paket_produks', 'produks');

        if (Schema::hasTable('produk_hargas')) {
            Schema::table('produk_hargas', function (Blueprint $table) {
                $table->foreign('produk_id')
                    ->references('id')
                    ->on('produks')
                    ->cascadeOnDelete();
            });
        }

        if (Schema::hasTable('sub_produks')) {
            Schema::table('sub_produks', function (Blueprint $table) {
                $table->foreign('produk_id')
                    ->references('id')
                    ->on('produks')
                    ->cascadeOnDelete();
            });
        }

        if (Schema::hasTable('detail_pesanans')) {
            Schema::table('detail_pesanans', function (Blueprint $table) {
                $table->foreign('produk_id')
                    ->references('id')
                    ->on('produks')
                    ->cascadeOnDelete();
            });
        }

        Schema::enableForeignKeyConstraints();
    }
};
