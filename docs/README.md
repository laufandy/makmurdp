# Dokumentasi Makmur Digital Printing

Dokumentasi internal proyek **Makmur Digital Printing** — sistem web untuk toko digital printing dengan fitur e-commerce pelanggan dan panel administrasi produksi.

## Daftar Isi

| Dokumen | Isi |
|---------|-----|
| [rekapan-sistem.md](./rekapan-sistem.md) | Gambaran umum sistem, modul, alur bisnis, dan struktur database |
| [teknologi.md](./teknologi.md) | Stack teknologi backend, frontend, database, dan tooling |
| [file-penting.md](./file-penting.md) | Peta file dan folder penting di codebase |
| [perubahan.md](./perubahan.md) | Log perubahan fitur & UI (termasuk dukungan mobile) |

## Ringkasan Cepat

**Makmur** adalah aplikasi web berbasis **Laravel 12** yang melayani dua peran utama:

1. **Pelanggan (customer)** — melihat katalog (paket unggulan, semua paket, custom order), mengisi form pesan, keranjang belanja, checkout (Kode Unik 10 digit), lacak pesanan, pembayaran, riwayat pesanan, dan reset password (hubungi admin via WhatsApp).
2. **Staff internal** — login per divisi (Kasir, Admin, Banner, DTF, Indoor, Textile, A3, Cutting, Finishing Banner, Head Produksi, dll.), mengelola master data (termasuk **Master Pelanggan** untuk reset password), workflow order (termasuk pelunasan & pengambilan kasir; antrian pengambilan admin read-only), dan pelacakan produksi.

Frontend menggunakan **Blade templates** dengan dua layout terpisah: **pelanggan** (`tata-letak/utama`) dan **staff** (`tata-letak/staff`), styling **Tailwind CSS v4** (skema warna biru-hijau *Ocean Fresh*) dan ikon **Font Awesome 6** via CDN, dibundel lewat **Vite 7**. Tampilan **mobile-friendly** memakai drawer navigasi, breakpoint Tailwind (`lg` = 1024px), dan utilitas JS/CSS bersama — lihat [perubahan.md](./perubahan.md#dukungan-mobile-responsive).

## Menjalankan Proyek

```bash
# Setup awal (install dependensi, env, migrate, build)
composer setup

# Development (server + queue + log + vite bersamaan)
composer dev
```

Lihat [teknologi.md](./teknologi.md) untuk persyaratan runtime lengkap.

## Setup Database

```bash
# Setup awal (reset penuh)
php artisan migrate:fresh --seed

# Update skema + seed master pada DB yang sudah jalan
php artisan migrate
php artisan db:seed --class=PaketProdukSeeder
php artisan db:seed --class=BannerSeeder
php artisan db:seed --class=DtfSeeder
php artisan db:seed --class=IndoorSeeder
php artisan db:seed --class=TextileSeeder
php artisan db:seed --class=CuttingSeeder
```

Data bisnis utama diambil dari `database/seeders/data/existing_data.json` via `ExistingDataSeeder` (termasuk tabel `paket_produks`, `paket_produk_hargas`, `sub_paket_produks`). `PaketProdukSeeder` menambah 5 paket demo (idempotent by `nama_produk`). Master banner, DTF, Indoor, Textile, dan Cutting diisi seeder masing-masing — idempotent, aman dijalankan ulang.

### Master Paket Produk (rename dari Master Produk)

Tabel `produks` telah diganti menjadi **`paket_produks`** — menyimpan item katalog dengan harga tetap (paket), bukan produk custom yang butuh konfigurasi bahan/finishing.

| Perubahan | Detail |
|-----------|--------|
| Route admin | `/master-paket-produk` (redirect dari `/master-produk`) |
| Model | `PaketProduk`, `PaketProdukHarga`, `SubPaketProduk` |
| Kolom baru | `departemen_produksi` (Divisi Produksi — penanggung jawab pengerjaan) |
| Migration | `2026_06_16_270000_rename_produks_ke_paket_produks_table.php` |

DB yang sudah jalan: cukup `php artisan migrate`. Setup baru: `php artisan migrate:fresh --seed`.

Detail konsep bisnis dan relasi: lihat [rekapan-sistem.md](./rekapan-sistem.md#alur-katalog--keranjang-baru).

### Katalog & Form Pesan (front-office)

Beranda menampilkan 3 section: **Produk Unggulan**, **Paket Produk** (semua aktif), dan **Custom Order** (A3, Banner, Indoor, Textile, DTF, Cutting). Tombol Keranjang mengarah ke form pesan (`/pesan/paket/{id}` atau `/pesan/custom/{jenis}`), bukan langsung menambah ke session. Setelah simpan, pelanggan diarahkan ke `/keranjang`.

Keranjang memakai `session('keranjang_items')` — array objek dengan snapshot harga, bahan, finishing, dll. Kalkulasi harga custom via `HargaProduksiService` + `POST /pesan/hitung-harga`.

### Dukungan Mobile (Responsive)

UI pelanggan dan staff dioptimalkan untuk layar kecil (smartphone/tablet):

| Area | Perilaku desktop (`lg+`) | Perilaku mobile (`< lg`) |
|------|--------------------------|---------------------------|
| Navbar pelanggan | Horizontal: logo, menu, search, login, keranjang | Top bar kompak + **drawer kanan** (hamburger) |
| Navbar staff | Logo + nama/divisi + Logout | + tombol hamburger buka **drawer sidebar kiri** |
| Sidebar staff | Panel kiri sticky 280px | Tersembunyi dari alur halaman; muncul sebagai drawer |
| Dropdown akun pelanggan | Klik toggle (touch-friendly) | Sama; link akun juga ada di drawer |
| Tabel order/master | Tampil penuh | Scroll horizontal (`overflow-x-auto`) |
| Hero beranda | Slider tinggi penuh | Tinggi proporsional (`280px` → `400px` → `650px`) |

File inti: `resources/js/mobile-nav.js`, class drawer di `resources/css/app.css`, partial `komponen/sidebar-staff.blade.php`. Detail lengkap: [perubahan.md](./perubahan.md#dukungan-mobile-responsive).

### Reset Password Pelanggan

Pelanggan yang lupa password tidak bisa reset sendiri online. Alurnya:

1. Pelanggan buka `/reset-password` (dari dropdown navbar atau link **Lupa password?** di login) → klik tombol WhatsApp admin toko (`config/toko.php`).
2. Head Produksi buka **Master Pelanggan** (`/master-pelanggan`) → cari pelanggan → **Reset Password** → password acak 8 karakter digenerate → admin salin atau kirim ke pelanggan via WhatsApp.

### Sistem Order & Pelacakan

Checkout dari `keranjang_items` membuat pesanan dengan **Kode Unik 10 karakter** dan status awal **Review Admin**. Alur lanjutan:

`Review Admin` → `Menunggu Pembayaran` → `Review Kasir` → `Produksi` → `Review Head Produksi` → QC → (`Order Selesai` **atau** `Pelunasan Order`) → Kasir tandai diambil → `Order Sudah Diambil`

- Setelah QC: jika pembayaran **lunas & cukup** → langsung **Order Selesai** (siap diambil); jika belum → **Pelunasan Order** (kasir).
- Kasir memproses pelunasan di `/order/kasir/pelunasan`; setelah lunas → **Order Selesai**.
- Kasir menandai pengambilan di `/order/kasir/ambil` (mencatat `diambil_at` & `diambil_oleh`).
- Admin dapat melihat antrian pengambilan di `/order/ambil` (read-only, tanpa aksi).

Detail workflow, tabel baru, dan route per divisi: lihat [rekapan-sistem.md](./rekapan-sistem.md#alur-order-lifecycle). Detail UI halaman kasir/admin: [rekapan-sistem.md](./rekapan-sistem.md#detail-ui-kasir--admin-order).

- DB yang sudah jalan setelah update order lifecycle: `php artisan migrate` (termasuk `2026_06_18_100000_order_lifecycle_schema.php` dan `2026_06_16_100000_tambah_pelunasan_dan_diambil_ke_pesanan.php`).

Untuk memperbarui snapshot data dari database aktif:

```bash
php database/scripts/export_existing_data.php
```

## Catatan

- Dump SQL lama tersedia di `db/makmur.sql` (referensi historis; setup baru disarankan lewat migration + seeder).
- Konfigurasi environment ada di `.env` (salin dari `.env.example` jika belum ada).
