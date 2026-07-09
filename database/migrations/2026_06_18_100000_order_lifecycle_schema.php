<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pesanans', function (Blueprint $table) {
            if (! Schema::hasColumn('pesanans', 'customer_id')) {
                $table->foreignId('customer_id')->nullable()->after('id')->constrained('customers')->nullOnDelete();
            }
            if (! Schema::hasColumn('pesanans', 'total_harga')) {
                $table->unsignedInteger('total_harga')->default(0)->after('nomor_hp');
            }
            if (! Schema::hasColumn('pesanans', 'estimasi_selesai')) {
                $table->timestamp('estimasi_selesai')->nullable()->after('status');
            }
            if (! Schema::hasColumn('pesanans', 'folder_cetak')) {
                $table->string('folder_cetak')->nullable()->after('estimasi_selesai');
            }
            if (! Schema::hasColumn('pesanans', 'jenis_pembayaran')) {
                $table->string('jenis_pembayaran')->nullable()->after('folder_cetak');
            }
            if (! Schema::hasColumn('pesanans', 'status_pembayaran')) {
                $table->string('status_pembayaran')->default('Belum Lunas')->after('jenis_pembayaran');
            }
            if (! Schema::hasColumn('pesanans', 'divisi_aktif')) {
                $table->string('divisi_aktif')->nullable()->after('status_pembayaran');
            }
            if (! Schema::hasColumn('pesanans', 'bukti_transfer_path')) {
                $table->string('bukti_transfer_path')->nullable()->after('divisi_aktif');
            }
            if (! Schema::hasColumn('pesanans', 'keterangan_admin')) {
                $table->text('keterangan_admin')->nullable()->after('bukti_transfer_path');
            }
        });

        if (Schema::getConnection()->getDriverName() !== 'sqlite') {
            DB::statement("ALTER TABLE pesanans MODIFY status VARCHAR(50) NOT NULL DEFAULT 'Review Admin'");
        }

        $statusMap = [
            'Menunggu Verifikasi' => 'Review Admin',
            'Terverifikasi' => 'Review Admin',
            'Done' => 'Order Selesai',
            'Diambil' => 'Order Sudah Diambil',
            'Produksi' => 'Produksi',
        ];

        foreach ($statusMap as $old => $new) {
            DB::table('pesanans')->where('status', $old)->update(['status' => $new]);
        }

        Schema::table('detail_pesanans', function (Blueprint $table) {
            if (Schema::hasColumn('detail_pesanans', 'produk_id')) {
                $table->unsignedBigInteger('produk_id')->nullable()->change();
            }
            if (! Schema::hasColumn('detail_pesanans', 'tipe')) {
                $table->string('tipe')->default('paket')->after('produk_id');
            }
            if (! Schema::hasColumn('detail_pesanans', 'jenis_produksi')) {
                $table->string('jenis_produksi')->nullable()->after('tipe');
            }
            if (! Schema::hasColumn('detail_pesanans', 'nama_item')) {
                $table->string('nama_item')->nullable()->after('jenis_produksi');
            }
            if (! Schema::hasColumn('detail_pesanans', 'bahan_id')) {
                $table->unsignedBigInteger('bahan_id')->nullable()->after('nama_item');
            }
            if (! Schema::hasColumn('detail_pesanans', 'sisi')) {
                $table->string('sisi')->nullable()->after('bahan_id');
            }
            if (! Schema::hasColumn('detail_pesanans', 'keterangan')) {
                $table->text('keterangan')->nullable()->after('sisi');
            }
            if (! Schema::hasColumn('detail_pesanans', 'luas_m2')) {
                $table->decimal('luas_m2', 10, 4)->nullable()->after('keterangan');
            }
            if (! Schema::hasColumn('detail_pesanans', 'finishing_ids')) {
                $table->json('finishing_ids')->nullable()->after('luas_m2');
            }
            if (! Schema::hasColumn('detail_pesanans', 'finishing_labels')) {
                $table->json('finishing_labels')->nullable()->after('finishing_ids');
            }
            if (! Schema::hasColumn('detail_pesanans', 'divisi_tugas')) {
                $table->string('divisi_tugas')->nullable()->after('finishing_labels');
            }
            if (! Schema::hasColumn('detail_pesanans', 'status_produksi')) {
                $table->string('status_produksi')->default('Proses Produksi')->after('divisi_tugas');
            }
            if (! Schema::hasColumn('detail_pesanans', 'keterangan_produksi')) {
                $table->text('keterangan_produksi')->nullable()->after('status_produksi');
            }
            if (! Schema::hasColumn('detail_pesanans', 'keranjang_item_id')) {
                $table->string('keranjang_item_id')->nullable()->after('keterangan_produksi');
            }
        });

        Schema::create('pesanan_lampirans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('detail_pesanan_id')->constrained('detail_pesanans')->cascadeOnDelete();
            $table->string('nama_asli');
            $table->string('path');
            $table->string('mime')->nullable();
            $table->unsignedBigInteger('ukuran_byte')->nullable();
            $table->timestamps();
        });

        Schema::create('pesanan_status_histories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pesanan_id')->constrained('pesanans')->cascadeOnDelete();
            $table->foreignId('detail_pesanan_id')->nullable()->constrained('detail_pesanans')->nullOnDelete();
            $table->string('status_dari')->nullable();
            $table->string('status_ke');
            $table->string('divisi')->nullable();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->text('keterangan')->nullable();
            $table->timestamp('created_at')->useCurrent();
        });

        Schema::create('pembayaran_pesanans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pesanan_id')->constrained('pesanans')->cascadeOnDelete();
            $table->unsignedInteger('jumlah');
            $table->string('metode')->nullable();
            $table->string('bukti_path')->nullable();
            $table->text('keterangan')->nullable();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('penjualans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pesanan_id')->constrained('pesanans')->cascadeOnDelete();
            $table->string('kode_unik');
            $table->string('customer_nama');
            $table->unsignedInteger('total');
            $table->string('jenis_pembayaran')->nullable();
            $table->string('status_pembayaran')->nullable();
            $table->foreignId('kasir_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('detail_penjualans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('penjualan_id')->constrained('penjualans')->cascadeOnDelete();
            $table->string('nama_item');
            $table->integer('qty')->default(1);
            $table->unsignedInteger('harga');
            $table->string('jenis_produksi')->nullable();
            $table->timestamps();
        });

        Schema::create('rekening_banks', function (Blueprint $table) {
            $table->id();
            $table->string('nama_bank');
            $table->string('nomor_rekening');
            $table->string('atas_nama');
            $table->boolean('aktif')->default(true);
            $table->unsignedSmallInteger('urutan')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rekening_banks');
        Schema::dropIfExists('detail_penjualans');
        Schema::dropIfExists('penjualans');
        Schema::dropIfExists('pembayaran_pesanans');
        Schema::dropIfExists('pesanan_status_histories');
        Schema::dropIfExists('pesanan_lampirans');

        Schema::table('detail_pesanans', function (Blueprint $table) {
            $cols = [
                'tipe', 'jenis_produksi', 'nama_item', 'bahan_id', 'sisi', 'keterangan',
                'luas_m2', 'finishing_ids', 'finishing_labels', 'divisi_tugas',
                'status_produksi', 'keterangan_produksi', 'keranjang_item_id',
            ];
            foreach ($cols as $col) {
                if (Schema::hasColumn('detail_pesanans', $col)) {
                    $table->dropColumn($col);
                }
            }
        });

        Schema::table('pesanans', function (Blueprint $table) {
            $cols = [
                'customer_id', 'total_harga', 'estimasi_selesai', 'folder_cetak',
                'jenis_pembayaran', 'status_pembayaran', 'divisi_aktif',
                'bukti_transfer_path', 'keterangan_admin',
            ];
            foreach ($cols as $col) {
                if (Schema::hasColumn('pesanans', $col)) {
                    if ($col === 'customer_id') {
                        $table->dropForeign(['customer_id']);
                    }
                    $table->dropColumn($col);
                }
            }
        });
    }
};
