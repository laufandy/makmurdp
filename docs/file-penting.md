# File Penting

Peta file dan folder kunci di proyek Makmur Digital Printing.

## Konfigurasi & Environment

| File | Fungsi |
|------|--------|
| `.env` | Konfigurasi runtime (DB, session, mail, app key) — **jangan commit** |
| `.env.example` | Template environment untuk setup baru |
| `composer.json` | Dependensi PHP & script Composer (`setup`, `dev`, `test`) |
| `package.json` | Dependensi Node.js (Vite, Tailwind) |
| `vite.config.js` | Konfigurasi Vite + plugin Laravel & Tailwind |
| `phpunit.xml` | Konfigurasi PHPUnit |
| `bootstrap/app.php` | Bootstrap Laravel 12 (routing, middleware, exceptions) |

## Konfigurasi Laravel (`config/`)

| File | Relevansi |
|------|-----------|
| `config/app.php` | Nama app, locale, timezone |
| `config/database.php` | Koneksi SQLite/MySQL |
| `config/auth.php` | Guard autentikasi staff |
| `config/divisi.php` | Daftar divisi/role staff (dipakai login & Master Karyawan) |
| `config/toko.php` | Konstanta toko: nomor WhatsApp admin (`admin_whatsapp`, `admin_whatsapp_display`) — dipakai halaman reset password pelanggan |
| `config/produksi.php` | Mapping jenis produksi → divisi, redirect login per divisi, enum status order/pembayaran |
| `config/session.php` | Driver session (database) |
| `config/filesystems.php` | Disk `local` & `public` untuk upload |
| `config/cache.php` | Cache store |
| `config/mail.php` | Pengiriman email |

## Routing

| File | Fungsi |
|------|--------|
| `routes/web.php` | **Semua route aplikasi** — customer, order workflow per divisi, admin, master data, checkout; redirect `/master-produk` → `/master-paket-produk` |
| `routes/console.php` | Artisan command terjadwal |

## Middleware (`app/Http/Middleware/`)

| File | Alias | Fungsi |
|------|-------|--------|
| `EnsureStaffAuthenticated.php` | `auth.staff` | Wajib login staff (Laravel Auth) |
| `EnsureDivisi.php` | `divisi` | Batasi akses route per divisi staff |
| `EnsureCustomerAuthenticated.php` | `auth.customer` | Wajib login customer (session `customer_id`) |

## Controller (`app/Http/Controllers/`)

| File | Modul |
|------|-------|
| `BerandaController.php` | Halaman utama (slider + 3 section katalog: unggulan, paket, custom order) |
| `PaketProdukController.php` | CRUD Master Paket Produk (admin) |
| `ProdukController.php` | Detail paket & deskripsi custom per jenis produksi |
| `PesanController.php` | Form pesan paket/custom, hitung harga AJAX, simpan ke keranjang |
| `CustomerController.php` | Register/login customer, halaman reset password (hubungi admin WA), hapus keranjang, checkout (`CheckoutService`), pesanan-saya, detail, lacak |
| `LoginController.php` | Login & logout staff (`/login`, `/logout`); redirect per divisi |
| `OrderAdminController.php` | Review Admin: list/edit/approve, antrian pengambilan read-only (`ambil`), semua order + filter |
| `OrderPembayaranController.php` | Form pembayaran customer (jenis bayar + upload bukti) |
| `OrderKasirController.php` | Review Kasir & pelunasan: catat pembayaran (pemisah ribuan, metode tetap), auto Lunas jika cukup, riwayat tabel, teruskan produksi, `selesaiPelunasan`, antrian pengambilan (`ambil`), `markDiambil` via `tandaiDiambil` |
| `OrderProduksiController.php` | Antrian produksi per divisi, update status item (handoff Banner→Finishing otomatis via service) |
| `OrderHeadProduksiController.php` | QC (Review Head Produksi), maintenance, routing selesai/pelunasan |
| `OrderLacakController.php` | Lacak order staff (`/order/lacak`) — terpisah dari lacak publik pelanggan |
| `RekeningBankController.php` | CRUD master rekening bank (Admin) |
| `CetakNotaController.php` | Cetak nota staff + cetak nota pelanggan (`/pesanan/{kode}/cetak-nota`) |
| `KaryawanController.php` | CRUD Master Karyawan (akun staff) |
| `PelangganController.php` | Master Pelanggan Head Produksi: list + filter, reset password otomatis + link WA pelanggan |
| `DashboardProduksiController.php` | Dashboard statistik admin |
| `PesananController.php` | Daftar & detail nota pesanan |
| `SliderBannerController.php` | CRUD slider promosi beranda |
| `BannerBahanController.php` | Master bahan cetak banner |
| `BannerFinishingController.php` | Master finishing banner |
| `BannerHargaController.php` | Master harga cetak banner (per m²) |
| `BannerFinishingHargaController.php` | Master harga finishing banner (per m², harga boleh 0) |
| `DtfBahanController.php` | Master bahan cetak DTF |
| `DtfFinishingController.php` | Master finishing DTF |
| `DtfHargaController.php` | Master harga cetak DTF (per m²) |
| `DtfFinishingHargaController.php` | Master harga finishing DTF (per m², harga boleh 0) |
| `IndoorBahanController.php` | Master bahan cetak indoor |
| `IndoorFinishingController.php` | Master finishing indoor |
| `IndoorHargaController.php` | Master harga cetak indoor (per m²) |
| `IndoorFinishingHargaController.php` | Master harga finishing indoor (per m², harga boleh 0) |
| `TextileBahanController.php` | Master bahan cetak textile |
| `TextileFinishingController.php` | Master finishing textile |
| `TextileHargaController.php` | Master harga cetak textile (per m²) |
| `TextileFinishingHargaController.php` | Master harga finishing textile (per m², harga boleh 0) |
| `BahanController.php` | Master bahan umum |
| `A3BahanController.php` | Master bahan cetak A3 |
| `A3FinishingController.php` | Master finishing A3 |
| `A3HargaController.php` | Master harga cetak A3 |
| `A3FinishingHargaController.php` | Master harga finishing A3 |
| `CuttingBahanController.php` | Master bahan cutting |
| `CuttingFinishingController.php` | Master finishing cutting (Kiss Cut, Die Cut) |
| `CuttingHargaController.php` | Master harga cutting (per m²) |
| `CuttingFinishingHargaController.php` | Master harga finishing cutting (per m²) |

## Service (`app/Services/`)

| File | Fungsi |
|------|--------|
| `HargaProduksiService.php` | Kalkulasi harga custom A3 (by qty) dan Banner/DTF/Indoor/Textile/Cutting (by luas m²) + finishing |
| `CheckoutService.php` | Buat pesanan dari `keranjang_items`, snapshot item, pindah lampiran, log history |
| `KodeUnikService.php` | Generate kode unik pesanan 10 karakter alfanumerik |
| `OrderStatusService.php` | Transisi status order/item + audit trail; QC routing (`selesaikanDariQc`), pelunasan (`selesaikanPelunasan`), pengambilan (`tandaiDiambil`), auto ke Head Produksi (`cekDanSerahkanKeHeadProduksi`), handoff Banner |

## Providers (`app/Providers/`)

| File | Fungsi |
|------|--------|
| `AppServiceProvider.php` | View composer badge antrian (QC Head Produksi, pelunasan Kasir, pengambilan Admin/Kasir) di `order/_sidebar` |

## Model (`app/Models/`)

| File | Tabel | Entitas |
|------|-------|---------|
| `User.php` | `users` | Staff internal (`username`, `divisi`, `nomor_whatsapp`) |
| `Customer.php` | `customers` | Pelanggan toko online |
| `PaketProduk.php` | `paket_produks` | Paket produk katalog (`departemen_produksi`, `harga_dasar`, `unggulan`) |
| `Bahan.php` | `bahans` | Bahan dasar umum |
| `PaketProdukHarga.php` | `paket_produk_hargas` | Harga tier per paket produk |
| `SubPaketProduk.php` | `sub_paket_produks` | Sub-varian paket produk |
| `SliderBanner.php` | `slider_banners` | Slider promosi beranda |
| `BannerBahan.php` | `banner_bahans` | Bahan cetak banner |
| `BannerFinishing.php` | `banner_finishings` | Opsi finishing banner |
| `BannerHarga.php` | `banner_hargas` | Harga cetak banner per bahan & luas m² |
| `BannerFinishingHarga.php` | `banner_finishing_hargas` | Harga finishing banner per luas m² |
| `DtfBahan.php` | `dtf_bahans` | Bahan cetak DTF |
| `DtfFinishing.php` | `dtf_finishings` | Opsi finishing DTF |
| `DtfHarga.php` | `dtf_hargas` | Harga cetak DTF per bahan & luas m² |
| `DtfFinishingHarga.php` | `dtf_finishing_hargas` | Harga finishing DTF per luas m² |
| `IndoorBahan.php` | `indoor_bahans` | Bahan cetak indoor |
| `IndoorFinishing.php` | `indoor_finishings` | Opsi finishing indoor |
| `IndoorHarga.php` | `indoor_hargas` | Harga cetak indoor per bahan & luas m² |
| `IndoorFinishingHarga.php` | `indoor_finishing_hargas` | Harga finishing indoor per luas m² |
| `TextileBahan.php` | `textile_bahans` | Bahan cetak textile |
| `TextileFinishing.php` | `textile_finishings` | Opsi finishing textile |
| `TextileHarga.php` | `textile_hargas` | Harga cetak textile per bahan & luas m² |
| `TextileFinishingHarga.php` | `textile_finishing_hargas` | Harga finishing textile per luas m² |
| `CuttingBahan.php` | `cutting_bahans` | Bahan cutting (prefix ukuran di `nama_bahan`) |
| `CuttingFinishing.php` | `cutting_finishings` | Jenis potongan (Kiss Cut, Die Cut) |
| `CuttingHarga.php` | `cutting_hargas` | Harga cutting per bahan & luas m² |
| `CuttingFinishingHarga.php` | `cutting_finishing_hargas` | Harga finishing cutting per luas m² |
| `KeranjangLampiran.php` | `keranjang_lampirans` | Lampiran gambar item keranjang (custom order) |
| `Pesanan.php` | `pesanans` | Header pesanan (kode unik, status, pembayaran, divisi aktif, `diambil_at`/`diambil_oleh`); helper pembayaran & antrian pelunasan/pengambilan |
| `DetailPesanan.php` | `detail_pesanans` | Item per pesanan (paket/custom snapshot, divisi tugas, status produksi) |
| `PesananLampiran.php` | `pesanan_lampirans` | Lampiran gambar per item order (setelah checkout) |
| `PesananStatusHistory.php` | `pesanan_status_histories` | Audit trail perubahan status order |
| `PembayaranPesanan.php` | `pembayaran_pesanans` | Catatan pembayaran kasir (jumlah, metode, user_id) |
| `Penjualan.php` | `penjualans` | Header penjualan saat kasir teruskan produksi |
| `DetailPenjualan.php` | `detail_penjualans` | Snapshot item penjualan |
| `RekeningBank.php` | `rekening_banks` | Master rekening bank untuk pembayaran customer |
| `A3Bahan.php` | `a3_bahans` | Bahan khusus cetak A3 |
| `A3Finishing.php` | `a3_finishings` | Opsi finishing A3 |
| `A3Harga.php` | `a3_hargas` | Harga cetak A3 per bahan & qty |
| `A3FinishingHarga.php` | `a3_finishing_hargas` | Harga finishing A3 per qty |

## Database

| Lokasi | Fungsi |
|--------|--------|
| `database/migrations/` | Skema database (version control) |
| `database/seeders/DatabaseSeeder.php` | Memanggil `ExistingDataSeeder` + `PaketProdukSeeder` + master seeders (Banner, DTF, Indoor, Textile, Cutting) |
| `database/seeders/ExistingDataSeeder.php` | Memuat data dari JSON ke tabel bisnis |
| `database/seeders/PaketProdukSeeder.php` | 5 paket demo tambahan (idempotent by `nama_produk`) |
| `database/seeders/BannerSeeder.php` | Data master banner cetak (bahan, finishing, harga); idempotent |
| `database/seeders/DtfSeeder.php` | Data master DTF cetak (bahan, finishing, harga); idempotent |
| `database/seeders/IndoorSeeder.php` | Data master Indoor cetak (bahan, finishing, harga); idempotent |
| `database/seeders/TextileSeeder.php` | Data master Textile cetak (bahan, finishing, harga); idempotent |
| `database/seeders/CuttingSeeder.php` | Data master Cutting (9 bahan, 2 finishing); idempotent |
| `database/seeders/data/existing_data.json` | Snapshot data existing (users, paket produk, A3, banner, DTF, indoor, textile, slider, pesanan, dll.) |
| `database/scripts/export_existing_data.php` | Script ekspor DB aktif → `existing_data.json` |
| `database/factories/UserFactory.php` | Factory user untuk testing |
| `db/makmur.sql` | Dump SQL lama (referensi historis) |

### Migration Penting

| File | Membuat / mengubah |
|------|---------------------|
| `0001_01_01_000000_create_users_table.php` | Tabel users |
| `2026_05_30_163334_tambah_divisi_ke_users_table.php` | Kolom `divisi` di users |
| `2026_06_16_000000_tambah_username_dan_whatsapp_ke_users_table.php` | Kolom `username`, `nomor_whatsapp` di users |
| `2026_05_31_134902_create_bahans_table.php` | Tabel bahans |
| `2026_05_31_143042_create_produks_table.php` | Tabel awal produks (sekarang `paket_produks` via migration rename) |
| `2026_06_19_110000_hapus_prefix_bahan_dari_paket_produks_table.php` | Hapus kolom `prefix_bahan` dari `paket_produks` |
| `2026_06_19_100000_rename_prefix_produksi_ke_departemen_produksi.php` | Rename kolom `prefix_produksi` → `departemen_produksi` di `paket_produks` |
| `2026_06_16_270000_rename_produks_ke_paket_produks_table.php` | Rename `produks` → `paket_produks`, `produk_hargas` → `paket_produk_hargas`, `sub_produks` → `sub_paket_produks`; kolom `prefix_bahan` & `prefix_produksi` (sekarang `departemen_produksi`); update FK `detail_pesanans` |
| `2026_05_31_144221_create_produk_hargas_table.php` | Tabel awal produk_hargas (sekarang `paket_produk_hargas`) |
| `2026_06_05_131618_create_sub_produks_table.php` | Tabel awal sub_produks (sekarang `sub_paket_produks`) |
| `2026_05_31_144013_tambah_kolom_produk_ke_produks_table.php` | Kolom tambahan produk (idempotent) |
| `2026_06_04_150907_create_pesanans_table.php` | Tabel pesanans |
| `2026_06_04_151658_create_detail_pesanans_table.php` | Tabel detail_pesanans |
| `2026_06_05_140000_tambah_harga_dasar_unggulan_ke_produks_table.php` | Kolom `harga_dasar`, `unggulan` (idempotent) |
| `2026_06_07_044210_create_customers_table.php` | Tabel customers |
| `2026_06_16_100000_rename_banners_to_slider_banners.php` | Rename `banners` → `slider_banners` (atau buat tabel baru) |
| `2026_06_16_110000_create_banner_bahans_table.php` | Tabel banner_bahans |
| `2026_06_16_120000_create_banner_finishings_table.php` | Tabel banner_finishings |
| `2026_06_16_130000_create_banner_hargas_table.php` | Tabel banner_hargas (luas_min/max per m²) |
| `2026_06_16_140000_create_banner_finishing_hargas_table.php` | Tabel banner_finishing_hargas |
| `2026_06_16_150000_create_dtf_bahans_table.php` | Tabel dtf_bahans |
| `2026_06_16_160000_create_dtf_finishings_table.php` | Tabel dtf_finishings |
| `2026_06_16_170000_create_dtf_hargas_table.php` | Tabel dtf_hargas (luas_min/max per m²) |
| `2026_06_16_180000_create_dtf_finishing_hargas_table.php` | Tabel dtf_finishing_hargas |
| `2026_06_16_190000_create_indoor_bahans_table.php` | Tabel indoor_bahans |
| `2026_06_16_200000_create_indoor_finishings_table.php` | Tabel indoor_finishings |
| `2026_06_16_210000_create_indoor_hargas_table.php` | Tabel indoor_hargas (luas_min/max per m²) |
| `2026_06_16_220000_create_indoor_finishing_hargas_table.php` | Tabel indoor_finishing_hargas |
| `2026_06_16_230000_create_textile_bahans_table.php` | Tabel textile_bahans |
| `2026_06_16_240000_create_textile_finishings_table.php` | Tabel textile_finishings |
| `2026_06_16_250000_create_textile_hargas_table.php` | Tabel textile_hargas (luas_min/max per m²) |
| `2026_06_16_260000_create_textile_finishing_hargas_table.php` | Tabel textile_finishing_hargas |
| `2026_06_13_120000_create_a3_bahans_table.php` | Tabel a3_bahans |
| `2026_06_13_130000_create_a3_finishings_table.php` | Tabel a3_finishings |
| `2026_06_13_140000_create_a3_hargas_table.php` | Tabel a3_hargas |
| `2026_06_13_153624_create_a3_finishing_hargas_table.php` | Tabel a3_finishing_hargas |
| `2026_06_13_160000_tambah_kolom_a3_ke_detail_pesanans_table.php` | Kolom A3 di detail_pesanans |
| `2026_06_17_100000_create_cutting_bahans_table.php` | Tabel cutting_bahans |
| `2026_06_17_110000_create_cutting_finishings_table.php` | Tabel cutting_finishings |
| `2026_06_17_120000_create_cutting_hargas_table.php` | Tabel cutting_hargas |
| `2026_06_17_130000_create_cutting_finishing_hargas_table.php` | Tabel cutting_finishing_hargas |
| `2026_06_17_140000_create_keranjang_lampirans_table.php` | Tabel keranjang_lampirans (lampiran gambar custom order) |
| `2026_06_18_100000_order_lifecycle_schema.php` | Perluas `pesanans`/`detail_pesanans`; buat `pesanan_lampirans`, `pesanan_status_histories`, `pembayaran_pesanans`, `penjualans`, `detail_penjualans`, `rekening_banks`; migrasi status lama |
| `2026_06_16_100000_tambah_pelunasan_dan_diambil_ke_pesanan.php` | Kolom `diambil_at`, `diambil_oleh` di `pesanans` |

## Views Blade (`resources/views/`)

### Layout & Komponen

| File | Fungsi |
|------|--------|
| `tata-letak/utama.blade.php` | Layout pelanggan (navbar + footer customer + `@yield`); memuat Font Awesome 6 + Vite CSS/JS |
| `tata-letak/staff.blade.php` | Layout staff (navbar-staff + footer-staff + `@yield`); memuat Font Awesome 6 + Vite CSS/JS |
| `komponen/navbar.blade.php` | Navigasi pelanggan: desktop horizontal; mobile top bar + drawer `#customer-drawer`; dropdown akun via klik |
| `komponen/navbar-staff.blade.php` | Navigasi staff (logo; hamburger mobile; nama + divisi + Logout) |
| `komponen/sidebar-staff.blade.php` | Partial menu sidebar staff (order workflow + master Head Produksi); dipakai desktop & drawer mobile |
| `komponen/footer.blade.php` | Footer pelanggan (info perusahaan, kontak, jam operasional, link Admin) |
| `komponen/footer-staff.blade.php` | Footer staff (hanya copyright) |
| `komponen/hero.blade.php` | Section hero beranda |
| `komponen/produk-unggulan.blade.php` | Grid paket produk unggulan |
| `komponen/daftar-paket-produk.blade.php` | Grid semua paket aktif (`#paket-produk`) |
| `komponen/custom-order.blade.php` | Kartu custom order A3/Banner/Indoor/Textile/DTF/Cutting |
| `komponen/produk-lainnya.blade.php` | Grid produk lainnya *(tidak dipakai di beranda)* |

### Halaman Customer

| File | Route terkait |
|------|---------------|
| `beranda/index.blade.php` | `/` |
| `produk/detail.blade.php` | `/produk/{id}` |
| `produk/custom.blade.php` | `/produk/custom/{jenis}` |
| `produk/semua.blade.php` | *(legacy view; route redirect ke `/#paket-produk`)* |
| `pesan/paket.blade.php` | `/pesan/paket/{id}` |
| `pesan/custom.blade.php` | `/pesan/custom/{jenis}` |
| `pesan/tambah-custom.blade.php` | `/pesan/tambah-custom` |
| `pesan/_form-a3.blade.php` | Partial form custom A3 |
| `pesan/_form-luas.blade.php` | Partial form Banner/DTF/Indoor/Textile (panjang × lebar) |
| `pesan/_form-cutting.blade.php` | Partial form Cutting (optgroup bahan) |
| `pesan/_form-lampiran.blade.php` | Upload gambar lampiran (multi, max 10 MB) |
| `pesan/_form-script.blade.php` | JS hitung harga real-time |
| `keranjang/index.blade.php` | `/keranjang` |
| `login/index.blade.php` | `/login` (staff) — extends `tata-letak.staff` |
| `login/index2.blade.php` | `/login-user` (customer) — link Lupa password? |
| `customer/reset-password.blade.php` | `/reset-password` — petunjuk hubungi admin + tombol WA |
| `customer/profil.blade.php` | `/profil` |
| `customer/pesanan.blade.php` | `/pesanan-saya` — daftar pesanan + badge status berwarna |
| `customer/checkout-sukses.blade.php` | `/checkout/sukses/{kode}` |
| `customer/detail-pesanan.blade.php` | `/pesanan/{kode}` — detail + timeline |
| `customer/edit-pesanan.blade.php` | `/pesanan/{kode}/edit` |
| `customer/bayar.blade.php` | `/pesanan/{kode}/bayar` |
| `customer/lacak-form.blade.php` | `/lacak` |
| `customer/lacak.blade.php` | `/lacak/{kode}` |
| `customer/_cetak-nota.blade.php` | Partial tombol cetak nota (syarat: login + milik sendiri + lunas) |

### Halaman Order Workflow (`order/`)

| File | Route terkait |
|------|---------------|
| `_sidebar.blade.php` | Partial sidebar dinamis per divisi (badge antrian QC, pelunasan, pengambilan) |
| `_detail-info.blade.php` | Partial info detail order |
| `_timeline.blade.php` | Partial timeline status history |
| `_status-badge.blade.php` | Badge berwarna status order |
| `_status-produksi-badge.blade.php` | Badge status produksi per item |
| `_status-pembayaran-badge.blade.php` | Badge berwarna status pembayaran (dipakai di pelunasan kasir & antrian ambil) |
| `_qc-badge.blade.php` | Badge jumlah antrian QC Head Produksi |
| `_pelunasan-badge.blade.php` | Badge antrian pelunasan Kasir |
| `_ambil-badge.blade.php` | Badge antrian pengambilan (Admin read-only & Kasir) |
| `admin/index.blade.php` | `/order/admin` |
| `admin/detail.blade.php` | `/order/admin/{id}` — info pengambilan read-only saat siap diambil; edit/approve Review Admin |
| `admin/ambil.blade.php` | `/order/ambil` — antrian siap diambil read-only + badge pembayaran |
| `admin/semua.blade.php` | `/order/semua` — daftar semua order + filter |
| `kasir/index.blade.php` | `/order/kasir` |
| `kasir/detail.blade.php` | `/order/kasir/{id}` — verifikasi/pelunasan, Isi Lunas, tandai diambil, riwayat pembayaran tabel |
| `kasir/pelunasan.blade.php` | `/order/kasir/pelunasan` — antrian pelunasan + badge status bayar |
| `kasir/ambil.blade.php` | `/order/kasir/ambil` — antrian siap diambil + aksi tandai diambil |
| `kasir/penjualan.blade.php` | `/order/kasir/penjualan` |
| `lacak/form.blade.php` | `/order/lacak` — form lacak staff |
| `lacak/detail.blade.php` | `/order/lacak/{kode}` — detail lacak staff |
| `produksi/index.blade.php` | `/order/produksi` |
| `produksi/detail.blade.php` | `/order/produksi/{id}` |
| `head/qc.blade.php` | `/order/head/qc` — antrian order siap QC |
| `head/qc-detail.blade.php` | `/order/head/qc/{id}` — detail + histori + keputusan QC |
| `head/maintenance.blade.php` | `/order/head/maintenance` |
| `head/detail.blade.php` | `/order/head/{id}` |
| `rekening/index.blade.php` | `/master-rekening-bank` |

### Halaman Cetak (`cetak/`)

| File | Route terkait |
|------|---------------|
| `nota.blade.php` | `/nota-pesanan/{id}/cetak` — nota A4 dibagi 3 strip |

### Halaman Head Produksi (`head-produksi/`)

| File | Route terkait |
|------|---------------|
| `layout.blade.php` | Layout panel staff — sidebar desktop (`lg+`) + drawer mobile `#staff-drawer`; includes `komponen/sidebar-staff` |
| `dashboard.blade.php` | `/head-produksi` |
| `master-karyawan.blade.php` | `/master-karyawan` |
| `tambah-karyawan.blade.php` | `/master-karyawan/create` |
| `edit-karyawan.blade.php` | `/master-karyawan/{id}/edit` |
| `master-pelanggan.blade.php` | `/master-pelanggan` — filter + reset password + banner hasil reset |
| `master-paket-produk.blade.php` | `/master-paket-produk` |
| `tambah-paket-produk.blade.php` | `/master-paket-produk/create` |
| `edit-paket-produk.blade.php` | `/master-paket-produk/{id}/edit` |
| `master-slider-banner.blade.php` | `/master-slider-banner` |
| `tambah-slider-banner.blade.php` | `/master-slider-banner/create` |
| `edit-slider-banner.blade.php` | `/master-slider-banner/{id}/edit` |
| `master-banner-bahan.blade.php` | `/master-banner-bahan` |
| `master-banner-finishing.blade.php` | `/master-banner-finishing` |
| `master-banner-harga.blade.php` | `/master-banner-harga` |
| `master-banner-finishing-harga.blade.php` | `/master-banner-finishing-harga` |
| `master-dtf-bahan.blade.php` | `/master-dtf-bahan` |
| `master-dtf-finishing.blade.php` | `/master-dtf-finishing` |
| `master-dtf-harga.blade.php` | `/master-dtf-harga` |
| `master-dtf-finishing-harga.blade.php` | `/master-dtf-finishing-harga` |
| `master-indoor-bahan.blade.php` | `/master-indoor-bahan` |
| `master-indoor-finishing.blade.php` | `/master-indoor-finishing` |
| `master-indoor-harga.blade.php` | `/master-indoor-harga` |
| `master-indoor-finishing-harga.blade.php` | `/master-indoor-finishing-harga` |
| `master-textile-bahan.blade.php` | `/master-textile-bahan` |
| `master-textile-finishing.blade.php` | `/master-textile-finishing` |
| `master-textile-harga.blade.php` | `/master-textile-harga` |
| `master-textile-finishing-harga.blade.php` | `/master-textile-finishing-harga` |
| `master-bahan.blade.php` | `/master-bahan` |
| `master-a3-bahan.blade.php` | `/master-a3-bahan` |
| `master-a3-finishing.blade.php` | `/master-a3-finishing` |
| `master-a3-harga.blade.php` | `/master-a3-harga` |
| `master-a3-finishing-harga.blade.php` | `/master-a3-finishing-harga` |
| `master-cutting-bahan.blade.php` | `/master-cutting-bahan` |
| `master-cutting-finishing.blade.php` | `/master-cutting-finishing` |
| `master-cutting-harga.blade.php` | `/master-cutting-harga` |
| `master-cutting-finishing-harga.blade.php` | `/master-cutting-finishing-harga` |
| `nota-pesanan.blade.php` | `/nota-pesanan` |
| `detail-nota.blade.php` | `/nota-pesanan/{id}` |

## Frontend Assets

| File | Fungsi |
|------|--------|
| `resources/css/app.css` | Entry CSS Tailwind + token warna brand (`--color-brand`, `--color-accent`, dll.) + CSS sidebar collapsible (`<details>`) + utilitas drawer mobile + grid `.produk-lainnya-grid` responsif |
| `resources/js/app.js` | Entry JavaScript (import `bootstrap.js`, `mobile-nav.js`) |
| `resources/js/mobile-nav.js` | Drawer toggle, body scroll lock, dropdown akun pelanggan (klik) |
| `resources/js/bootstrap.js` | Setup Axios (default Laravel) |
| `public/index.php` | Front controller |
| `public/gambar/` | Asset statis (logo, dll.) |
| `public/build/` | Output build Vite (CSS/JS production) |
| `storage/app/public/` | Upload dinamis (gambar paket produk, slider beranda) |

### Ikon (Font Awesome)

Ikon UI (sidebar admin, header login staff/customer) memakai **Font Awesome 6** lewat CDN di `tata-letak/utama.blade.php` dan `tata-letak/staff.blade.php` — tidak perlu `npm install`:

```html
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
```

## Testing

| File | Fungsi |
|------|--------|
| `tests/TestCase.php` | Base test class |
| `tests/Feature/ExampleTest.php` | Contoh feature test |
| `tests/Unit/ExampleTest.php` | Contoh unit test |

## Struktur Folder Ringkas

```
makmur/
├── app/
│   ├── Http/
│   │   ├── Controllers/   # Logic request/response
│   │   └── Middleware/    # auth.staff, divisi, auth.customer
│   ├── Models/              # Eloquent models
│   ├── Services/            # Checkout, Harga, KodeUnik, OrderStatus
│   └── Providers/           # Service providers (View composer badge antrian di AppServiceProvider)
├── bootstrap/               # App bootstrap
├── config/                  # Konfigurasi Laravel
├── database/
│   ├── migrations/          # Skema DB
│   ├── seeders/
│   │   └── data/            # existing_data.json
│   ├── scripts/             # export_existing_data.php
│   └── factories/
├── db/
│   └── makmur.sql           # Dump database produksi
├── docs/                    # Dokumentasi (folder ini)
├── public/                  # Web root & asset statis
├── resources/
│   ├── css/
│   ├── js/
│   └── views/               # Template Blade
├── routes/
│   └── web.php              # Definisi semua route
├── storage/                 # Log, cache, upload
└── tests/                   # PHPUnit tests
```
