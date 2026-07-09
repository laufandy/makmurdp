# Rekap Teknologi

## Stack Utama

| Lapisan | Teknologi | Versi |
|---------|-----------|-------|
| Bahasa backend | PHP | ^8.2 |
| Framework | Laravel | ^12.0 |
| Template engine | Blade | (bawaan Laravel) |
| CSS framework | Tailwind CSS | ^4.0 |
| Bundler / dev server | Vite | ^7.0 |
| Plugin Laravel-Vite | laravel-vite-plugin | ^2.0 |
| HTTP client (frontend) | Axios | ^1.11 |
| Database (dev default) | SQLite | via `database/database.sqlite` |
| Database (produksi/dump) | MariaDB / MySQL | 10.4+ (lihat `db/makmur.sql`) |

## Backend (PHP / Laravel)

### Dependensi Produksi (`composer.json`)

| Paket | Fungsi |
|-------|--------|
| `laravel/framework` | Core framework (routing, ORM, session, auth, dll.) |
| `laravel/tinker` | REPL interaktif untuk debugging |

### Dependensi Development

| Paket | Fungsi |
|-------|--------|
| `phpunit/phpunit` | Unit & feature testing |
| `laravel/pint` | Code style formatter |
| `laravel/pail` | Real-time log viewer |
| `laravel/sail` | Docker development environment |
| `fakerphp/faker` | Data dummy untuk seeder/testing |
| `mockery/mockery` | Mocking untuk test |
| `nunomaduro/collision` | Error reporting di CLI |

### Fitur Laravel yang Dipakai

- **Routing** — `routes/web.php` (semua route web-based, tanpa API terpisah)
- **Eloquent ORM** — model di `app/Models/`
- **Migrations** — skema database di `database/migrations/`
- **Session** — keranjang belanja (`keranjang_items`), login customer (session driver: database)
- **Service layer** — `HargaProduksiService`, `CheckoutService`, `KodeUnikService`, `OrderStatusService`
- **View composers** — `AppServiceProvider` menyuntikkan badge antrian (QC Head Produksi, pelunasan Kasir, pengambilan Admin/Kasir) ke sidebar staff
- **Auth (Laravel)** — login staff internal via `Auth::attempt()`; middleware `auth.staff`, `divisi`, `auth.customer`
- **File Storage** — upload gambar paket produk & slider beranda ke disk `public`
- **Validation** — validasi form di controller
- **Queue** — dikonfigurasi (`QUEUE_CONNECTION=database`), listener aktif saat `composer dev`

## Frontend

### Build Tooling

```
Vite → laravel-vite-plugin → Tailwind CSS v4 (@tailwindcss/vite)
```

Entry point:
- `resources/css/app.css` — import Tailwind + konfigurasi `@theme` + utilitas drawer mobile + grid responsif
- `resources/js/app.js` — entry JavaScript (import `bootstrap.js` + `mobile-nav.js`)
- `resources/js/mobile-nav.js` — drawer navigasi mobile, lock scroll, dropdown akun pelanggan (klik)

### Styling

- **Tailwind CSS v4** dengan directive `@import 'tailwindcss'`
- Font default: **Instrument Sans**
- **Skema warna Ocean Fresh** — token custom di `@theme` pada `resources/css/app.css`:

| Token | Hex | Penggunaan |
|-------|-----|------------|
| `brand` | `#0284c7` | Tombol utama, border, link aktif |
| `brand-dark` | `#0369a1` | Hover tombol, footer gelap |
| `brand-light` | `#e0f2fe` | Background hover sidebar |
| `accent` | `#10b981` | Aksen sekunder, gradient |
| `accent-dark` | `#059669` | Footer gradient, hover aksen |

Utility Tailwind: `bg-brand`, `text-accent`, `border-brand/30`, `bg-gradient-to-r from-brand to-accent`, dll.

- **Font Awesome 6** (CDN) — ikon sidebar admin, header login, kartu custom order, hamburger menu; dimuat di `tata-letak/utama.blade.php` (pelanggan) dan `tata-letak/staff.blade.php` (staff)
- Tidak ada framework JavaScript SPA — interaksi dominan server-rendered Blade + form POST; form custom memakai `fetch` ke `/pesan/hitung-harga` untuk update harga real-time; sidebar Master memakai elemen HTML `<details>` native; navigasi mobile memakai `mobile-nav.js` (drawer + dropdown akun klik)

### Dukungan Mobile (Responsive)

| Aspek | Implementasi |
|-------|--------------|
| Breakpoint utama | `lg` (1024px) — pemisah layout desktop vs mobile |
| Navigasi pelanggan | Drawer kanan (`#customer-drawer`) dari hamburger di navbar |
| Navigasi staff | Drawer kiri (`#staff-drawer`) dari hamburger di navbar-staff |
| Sidebar staff | Partial `komponen/sidebar-staff.blade.php` — dipakai inline (desktop) & drawer (mobile) |
| Touch target | `min-h-[44px]` pada link/tombol navigasi |
| Tabel lebar | Wrapper `overflow-x-auto` + `min-w-[600px]` |
| Body scroll lock | Class `body.drawer-open { overflow: hidden }` saat drawer terbuka |

Class CSS drawer di `app.css`: `.mobile-drawer-overlay`, `.mobile-drawer-panel`, modifier `--left` / `--right`, state `[data-drawer][data-open="true"]`.

### Asset Pipeline

Blade memuat asset lewat directive:

```blade
@vite(['resources/css/app.css', 'resources/js/app.js'])
```

Setelah mengubah token warna di `app.css`, jalankan `npm run build` (atau `npm run dev`) agar utility Tailwind terbaru ter-generate.

> **Catatan demo:** `.gitignore` saat ini mengizinkan commit `public/build` dan aset di `storage/app/public` agar demo bisa jalan tanpa `npm run build`. Untuk produksi normal, pertimbangkan mengembalikan aturan ignore standar Laravel.

## Database & Persistence

| Komponen | Driver / Lokasi |
|----------|-----------------|
| Database utama | `DB_CONNECTION` di `.env` (default: sqlite) |
| Session | `database` (tabel `sessions`) |
| Cache | `database` (tabel `cache`) |
| Queue | `database` (tabel `jobs`) |
| File upload | `storage/app/public` → symlink `public/storage` |

Dump SQL lama: `db/makmur.sql` (referensi historis).

### Setup database

```bash
php artisan migrate:fresh --seed
```

Seeder memuat `existing_data.json` via `ExistingDataSeeder`, lalu `PaketProdukSeeder` (5 paket demo), master banner via `BannerSeeder`, master DTF via `DtfSeeder`, master Indoor via `IndoorSeeder`, master Textile via `TextileSeeder`, dan master Cutting via `CuttingSeeder`. Untuk DB yang sudah berjalan:

```bash
php artisan migrate
php artisan db:seed --class=PaketProdukSeeder
php artisan db:seed --class=BannerSeeder
php artisan db:seed --class=DtfSeeder
php artisan db:seed --class=IndoorSeeder
php artisan db:seed --class=TextileSeeder
php artisan db:seed --class=CuttingSeeder
```

Untuk memperbarui snapshot JSON:

```bash
php database/scripts/export_existing_data.php
```

## Autentikasi

Sistem memiliki **dua mekanisme login terpisah**:

| Peran | Mekanisme | Kredensial |
|-------|-----------|------------|
| Staff internal | Laravel Auth (`Auth::attempt`) | `username` + `divisi` + `password` → tabel `users` |
| Pelanggan | Session manual | `nomor_hp` + `password` → tabel `customers` |

Reset password pelanggan **tidak** memakai Laravel password broker — alurnya manual: pelanggan hubungi admin via WhatsApp (`GET /reset-password`), Head Produksi reset lewat **Master Pelanggan** (`PelangganController::resetPassword`) dengan generate password acak. Nomor admin toko disimpan di `config/toko.php`.

Login staff memvalidasi `username` dan `divisi` terlebih dahulu, lalu `Auth::attempt` menggunakan `email` + `password` dari record yang cocok. Daftar divisi diambil dari `config/divisi.php`. Setelah login berhasil, redirect ke route sesuai divisi (`config/produksi.php` → `redirect_login`).

### Middleware

| Alias | Class | Fungsi |
|-------|-------|--------|
| `auth.staff` | `EnsureStaffAuthenticated` | Wajib login staff |
| `divisi` | `EnsureDivisi` | Batasi akses per divisi (Admin, Kasir, Head Produksi, divisi produksi) |
| `auth.customer` | `EnsureCustomerAuthenticated` | Wajib session `customer_id` |

Route order workflow (`/order/*`) memakai kombinasi `auth.staff` + `divisi`. Route customer sensitif (checkout, pesanan-saya, bayar) memakai `auth.customer`.

## Testing

- Framework: **PHPUnit 11**
- Konfigurasi: `phpunit.xml`
- Test files: `tests/Unit/`, `tests/Feature/`
- Perintah: `composer test` atau `php artisan test`

## Scripts Composer Penting

| Script | Perintah | Keterangan |
|--------|----------|------------|
| `setup` | `composer setup` | Install, generate key, migrate, npm build |
| `dev` | `composer dev` | Concurrently: `artisan serve`, queue, pail, vite |
| `test` | `composer test` | Clear config + jalankan PHPUnit |

Perintah database manual yang sering dipakai:

| Perintah | Keterangan |
|----------|------------|
| `php artisan migrate:fresh --seed` | Reset skema + isi data existing + paket demo + master banner, DTF, Indoor, Textile & Cutting |
| `php artisan migrate` | Jalankan migration baru saja (incremental); termasuk order lifecycle & kolom pengambilan (`diambil_at`) |
| `php artisan db:seed --class=PaketProdukSeeder` | Tambah 5 paket demo (idempotent) |
| `php artisan db:seed --class=BannerSeeder` | Isi/lewati master banner cetak (idempotent) |
| `php artisan db:seed --class=DtfSeeder` | Isi/lewati master DTF cetak (idempotent) |
| `php artisan db:seed --class=IndoorSeeder` | Isi/lewati master Indoor cetak (idempotent) |
| `php artisan db:seed --class=TextileSeeder` | Isi/lewati master Textile cetak (idempotent) |
| `php artisan db:seed --class=CuttingSeeder` | Isi/lewati master Cutting (idempotent) |
| `php database/scripts/export_existing_data.php` | Ekspor data DB aktif ke JSON seeder |

## Persyaratan Runtime

- PHP >= 8.2 dengan ekstensi umum Laravel (mbstring, openssl, pdo, tokenizer, xml, ctype, json, fileinfo)
- Composer
- Node.js + npm (untuk Vite/Tailwind)
- Database: SQLite (dev) atau MySQL/MariaDB (produksi)

## Arsitektur Singkat

```
Browser
   │
   ▼
public/index.php  →  Laravel Router (routes/web.php)
                           │
              ┌────────────┼────────────┐
              ▼            ▼            ▼
         Controllers    Services     Blade Views
              │    (Checkout, Harga,     │
              │     OrderStatus)         ▼
              ▼            │       (pesan, keranjang,
           Models ◄────────┘        order, katalog)
              │
              ▼
       Database (SQLite/MySQL)
```

Tidak ada REST API terpisah, WebSocket, atau microservice — seluruh aplikasi monolitik server-rendered.
