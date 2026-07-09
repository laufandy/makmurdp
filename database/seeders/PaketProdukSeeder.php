<?php

namespace Database\Seeders;

use App\Models\PaketProduk;
use Illuminate\Database\Seeder;

class PaketProdukSeeder extends Seeder
{
    public function run(): void
    {
        $pakets = [
            [
                'kategori' => 'Paket A3',
                'nama_produk' => 'Kartu Nama (@1000 pcs)',
                'jenis_perhitungan' => 'Paket',
                'harga_dasar' => 350000,
                'unggulan' => true,
                'keterangan' => 'AP120, sudah potong ukuran kartu nama',
            ],
            [
                'kategori' => 'Paket A3',
                'nama_produk' => 'Brosur A5 2 Sisi (@1000 pcs)',
                'jenis_perhitungan' => 'Paket',
                'harga_dasar' => 890000,
                'unggulan' => false,
                'keterangan' => 'Lipat dua, kertas AP150',
            ],
            [
                'kategori' => 'Outdoor',
                'nama_produk' => 'Stiker Vinyl Glossy (@500 pcs)',
                'jenis_perhitungan' => 'Paket',
                'harga_dasar' => 275000,
                'unggulan' => true,
                'keterangan' => 'Ukuran custom per desain, sudah cutting',
            ],
            [
                'kategori' => 'Foto & Frame',
                'nama_produk' => 'Undangan Pernikahan (@100 pcs)',
                'jenis_perhitungan' => 'Paket',
                'harga_dasar' => 450000,
                'unggulan' => false,
                'keterangan' => 'Ivory 260gr, sudah lipat',
            ],
            [
                'kategori' => 'Plotter',
                'nama_produk' => 'Kalender Dinding (@50 pcs)',
                'jenis_perhitungan' => 'Paket',
                'harga_dasar' => 625000,
                'unggulan' => false,
                'keterangan' => 'Art paper, spiral atas',
            ],
        ];

        foreach ($pakets as $paket) {
            if (PaketProduk::where('nama_produk', $paket['nama_produk'])->exists()) {
                continue;
            }

            PaketProduk::create(array_merge($paket, [
                'departemen_produksi' => null,
                'aktif' => true,
                'gambar' => null,
            ]));
        }

        $this->command?->line('  PaketProdukSeeder: selesai.');
    }
}
