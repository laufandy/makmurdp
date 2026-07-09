# Rekapan Sistem

## Tentang Aplikasi

**Makmur Digital Printing** adalah sistem informasi untuk bisnis digital printing yang menggabungkan:

- **Toko online (front-office)** — pelanggan dapat melihat produk, mendaftar, login, menambah ke keranjang, dan checkout.
- **Panel Head Produksi (back-office)** — staff internal mengelola **Master Paket Produk**, slider promosi beranda, konfigurasi harga cetak Banner, DTF, Indoor, Textile, A3 & Cutting, serta memantau pesanan masuk.

Branding aplikasi: *"Makmur Digital Printing"* (terlihat di navbar customer dan staff).

## Peran Pengguna

### 1. Pelanggan (Customer)

- Daftar akun dengan nama, nomor HP, email, dan password.
- Login menggunakan **nomor HP** + password.
- Session disimpan manual (`customer_id`, `customer_nama`, `customer_hp`, `customer_email`).
- Fitur: browse produk, keranjang (session-based), checkout (Kode Unik), lacak pesanan, pembayaran, profil, riwayat pesanan, reset password (hubungi admin via WhatsApp).

### 2. Staff Internal (User)

- Login di `/login` dengan **username**, **divisi** (role), dan password.
- Autentikasi via Laravel Auth (tabel `users`).
- Setelah login, diarahkan ke dashboard sesuai divisi (`config/produksi.php` → `redirect_login`).
- Logout via `GET /logout`.
- Fitur: master data (Head Produksi), workflow order per divisi (Admin/Kasir/Produksi), lacak order staff (`/order/lacak`), nota pesanan, cetak nota.

#### Divisi / Role Staff

Daftar divisi didefinisikan di `config/divisi.php`:

`Kasir`, `Admin`, `Banner`, `Indoor`, `A3`, `Cutting`, `Textile`, `DTF`, `Finishing Banner`, `Head Produksi`

> Dalam sistem, **role = divisi** (kolom `divisi` di tabel `users`).

## Modul Aplikasi

### Modul Customer (Front-office)

| Modul | Deskripsi | Route utama |
|-------|-----------|-------------|
| Beranda | Slider promosi + 3 section katalog: Produk Unggulan, Paket Produk (semua aktif), Custom Order | `GET /` |
| Katalog Paket | Detail paket produk | `GET /produk/{id}` |
| Katalog Custom | Deskripsi per jenis produksi (A3, Banner, Indoor, Textile, DTF, Cutting) | `GET /produk/custom/{jenis}` |
| Form Pesan | Isi qty/keterangan + **upload lampiran** (paket: gambar/PDF) atau bahan/ukuran/finishing + **upload gambar** (custom); setelah simpan → `/keranjang` | `GET/POST /pesan/paket/{id}`, `GET/POST /pesan/custom/{jenis}`, `GET /pesan/tambah-custom` |
| Hitung Harga | Kalkulasi real-time harga custom (AJAX) | `POST /pesan/hitung-harga` |
| Autentikasi Customer | Register & login pelanggan | `POST /customer/register`, `POST /customer/login` |
| Reset Password | Halaman petunjuk hubungi admin toko via WhatsApp; akses dari dropdown navbar atau link "Lupa password?" di login | `GET /reset-password` (`customer.reset-password`) |
| Keranjang | Item kaya tersimpan di `session('keranjang_items')`; hapus per baris | `GET /keranjang`, `POST /keranjang/hapus` |
| Checkout | Buat pesanan dari `keranjang_items`; generate Kode Unik 10 digit; status awal Review Admin | `POST /checkout`, `GET /checkout/sukses/{kode}` |
| Pesanan Saya | Daftar pesanan customer + badge status berwarna | `GET /pesanan-saya` |
| Detail Pesanan | Detail order + timeline; edit terbatas saat Review Admin | `GET /pesanan/{kode}`, `GET/PUT /pesanan/{kode}/edit` |
| Pembayaran | Pilih DP/Lunas/Bayar Saat Ambil + upload bukti transfer | `GET/POST /pesanan/{kode}/bayar` |
| Lacak Pesanan | Lacak via Kode Unik tanpa login (publik); staff yang login diarahkan ke `/order/lacak` | `GET /lacak`, `POST /lacak`, `GET /lacak/{kode}` |
| Cetak Nota | Cetak nota pelanggan (login + milik sendiri + lunas) | `GET /pesanan/{kode}/cetak-nota` |
| Profil | Halaman profil customer | `GET /profil` |

### Modul Head Produksi (Back-office)

| Modul | Deskripsi | Route utama |
|-------|-----------|-------------|
| Dashboard | Ringkasan: total paket produk, slider beranda, pesanan, Review Admin | `GET /head-produksi` |
| Master Karyawan | CRUD akun staff (username, email, WhatsApp, divisi, password) | `GET/POST/PUT/DELETE /master-karyawan` |
| Master Pelanggan | Daftar pelanggan terdaftar, filter nama/nomor HP/email, reset password otomatis + kirim via WhatsApp | `GET /master-pelanggan`, `POST /master-pelanggan/{id}/reset-password` |
| Master Paket Produk | CRUD paket produk, toggle aktif/unggulan, upload gambar, **Divisi Produksi** (`departemen_produksi`) | `GET/POST/PUT/DELETE /master-paket-produk` |
| Slider Beranda | CRUD gambar slider promosi homepage | `GET/POST/PUT/DELETE /master-slider-banner` |
| Master Banner Bahan | CRUD bahan cetak banner (flexy, frontlit, vinyl, dll.) | `GET/POST/PUT/DELETE /master-banner-bahan` |
| Master Banner Finishing | CRUD opsi finishing banner (piping, mata ayam, laminasi, dll.) | `GET/POST/PUT/DELETE /master-banner-finishing` |
| Master Banner Harga | Harga cetak banner per bahan & range luas m² | `GET/POST/PUT/DELETE /master-banner-harga` |
| Master Banner Finishing Harga | Harga finishing banner per range luas m² (harga boleh Rp 0) | `GET/POST/PUT/DELETE /master-banner-finishing-harga` |
| Master DTF Bahan | CRUD bahan cetak DTF (film, PET transfer, dll.) | `GET/POST/PUT/DELETE /master-dtf-bahan` |
| Master DTF Finishing | CRUD opsi finishing DTF (press, weeding, potong pola, dll.) | `GET/POST/PUT/DELETE /master-dtf-finishing` |
| Master DTF Harga | Harga cetak DTF per bahan & range luas m² | `GET/POST/PUT/DELETE /master-dtf-harga` |
| Master DTF Finishing Harga | Harga finishing DTF per range luas m² (harga boleh Rp 0) | `GET/POST/PUT/DELETE /master-dtf-finishing-harga` |
| Master Indoor Bahan | CRUD bahan cetak indoor (HVS besar, ivory, art paper, dll.) | `GET/POST/PUT/DELETE /master-indoor-bahan` |
| Master Indoor Finishing | CRUD opsi finishing indoor (laminasi, potong, lipat, dll.) | `GET/POST/PUT/DELETE /master-indoor-finishing` |
| Master Indoor Harga | Harga cetak indoor per bahan & range luas m² | `GET/POST/PUT/DELETE /master-indoor-harga` |
| Master Indoor Finishing Harga | Harga finishing indoor per range luas m² (harga boleh Rp 0) | `GET/POST/PUT/DELETE /master-indoor-finishing-harga` |
| Master Textile Bahan | CRUD bahan textile (cotton combed, polyester, dri-fit, fleece, dll.) | `GET/POST/PUT/DELETE /master-textile-bahan` |
| Master Textile Finishing | CRUD opsi finishing textile (sablon, bordir, jahit, potong pola, dll.) | `GET/POST/PUT/DELETE /master-textile-finishing` |
| Master Textile Harga | Harga cetak textile per bahan & range luas m² | `GET/POST/PUT/DELETE /master-textile-harga` |
| Master Textile Finishing Harga | Harga finishing textile per range luas m² (harga boleh Rp 0) | `GET/POST/PUT/DELETE /master-textile-finishing-harga` |
| Master Bahan | CRUD bahan umum | `GET/POST/PUT/DELETE /master-bahan` |
| Master A3 Bahan | CRUD bahan cetak ukuran A3 | `GET/POST/PUT/DELETE /master-a3-bahan` |
| Master A3 Finishing | CRUD opsi finishing (laminasi, potong, dll.) | `GET/POST/PUT/DELETE /master-a3-finishing` |
| Master A3 Harga | Harga cetak A3 per bahan & range qty | `GET/POST/PUT/DELETE /master-a3-harga` |
| Master A3 Finishing Harga | Harga finishing A3 per range qty | `GET/POST/PUT/DELETE /master-a3-finishing-harga` |
| Master Cutting Bahan | CRUD bahan cutting (prefix ukuran di `nama_bahan`) | `GET/POST/PUT/DELETE /master-cutting-bahan` |
| Master Cutting Finishing | CRUD jenis potongan (Kiss Cut, Die Cut) | `GET/POST/PUT/DELETE /master-cutting-finishing` |
| Master Cutting Harga | Harga cutting per bahan & range luas m² | `GET/POST/PUT/DELETE /master-cutting-harga` |
| Master Cutting Finishing Harga | Harga finishing cutting per range luas m² | `GET/POST/PUT/DELETE /master-cutting-finishing-harga` |
| Nota Pesanan | Daftar & detail pesanan masuk (Head Produksi) | `GET /nota-pesanan`, `GET /nota-pesanan/{id}` |
| Cetak Nota | Cetak nota A4 dibagi 3 strip (berisi Kode Unik) | `GET /nota-pesanan/{id}/cetak` |
| Review Admin | Daftar/edit/approve order Review Admin; antrian pengambilan (read-only); semua order + filter; master rekening bank | `GET /order/admin`, `GET /order/ambil`, `GET /order/semua`, `GET /master-rekening-bank` |
| Review Kasir | Verifikasi pembayaran awal, catat pembayaran, pelunasan order, antrian pengambilan, data penjualan, teruskan produksi | `GET /order/kasir`, `GET /order/kasir/pelunasan`, `GET /order/kasir/ambil` |
| Lacak Order (Staff) | Lacak order dengan layout staff (terpisah dari lacak publik pelanggan) | `GET /order/lacak`, `GET /order/lacak/{kode}` |
| Antrian Produksi | Antrian per divisi (Banner, Indoor, A3, Cutting, Textile, DTF, Finishing Banner) | `GET /order/produksi` |
| QC & Maintenance | Head Produksi: QC akhir (status Review Head Produksi), maintenance, routing selesai/pelunasan | `GET /order/head/qc`, `GET /order/head/maintenance` |
| Tracking Produksi | Timeline status + badge berwarna di lacak staff & detail order | `GET /order/lacak/{kode}`, partial `order/_status-badge` |

## Alur Bisnis Utama

### Alur Katalog & Keranjang (Baru)

```mermaid
flowchart TD
    Landing[Landing /] --> Unggulan[Produk Unggulan]
    Landing --> DaftarPaket[Paket Produk]
    Landing --> CustomOrder[Custom Order]
    Unggulan -->|Detail| DetailPaket["/produk/{id}"]
    Unggulan -->|Keranjang| FormPaket["/pesan/paket/{id}"]
    DaftarPaket -->|Detail| DetailPaket
    DaftarPaket -->|Keranjang| FormPaket
    CustomOrder -->|Detail| DetailCustom["/produk/custom/{jenis}"]
    CustomOrder -->|Keranjang| FormCustom["/pesan/custom/{jenis}"]
    FormPaket --> SessionCart[(keranjang_items)]
    FormCustom --> SessionCart
    FormPaket -->|Simpan| KeranjangPage["/keranjang"]
    FormCustom -->|Simpan| KeranjangPage
    FormCustom -->|Tambah Custom Order| PilihCustom["/pesan/tambah-custom"]
    SessionCart --> KeranjangPage
```

**Session keranjang baru** (`keranjang_items`): array of objects dengan `id` (UUID), `tipe` (`paket`|`custom`), snapshot nama/qty/harga, plus field custom (`jenis`, `bahan_id`, `sisi`, `ukuran`, `finishing_ids`, dll.). Badge navbar: `count(keranjang_items)`.

Contoh item paket:
```php
['id' => 'uuid', 'tipe' => 'paket', 'paket_produk_id' => 18, 'nama' => 'FLYER A4...', 'qty' => 500, 'keterangan' => '...', 'harga' => 515000]
```

Contoh item custom:
```php
['id' => 'uuid', 'tipe' => 'custom', 'jenis' => 'a3', 'nama' => 'Cetak A3 — AP120', 'qty' => 100, 'sisi' => '1 Sisi', 'bahan_id' => 1, 'finishing_ids' => [2], 'harga' => 150000]
```

**Alur simpan:** `PesanController::simpanPaket` / `simpanCustom` menambah item ke session lalu **redirect ke `/keranjang`**. Form paket mendukung upload **banyak lampiran** gambar/PDF (maks. 10 MB/file); form custom mendukung upload **banyak gambar** (maks. 10 MB/file). File disimpan di `storage/app/public/keranjang-lampiran/{item_id}/` dan metadata di tabel `keranjang_lampirans`.

**Kalkulasi harga custom** via `App\Services\HargaProduksiService`:
- A3: tier `a3_hargas` by qty × qty + finishing per qty
- Banner/DTF/Indoor/Textile/Cutting: `harga_per_m2` × luas m² (ceil) + finishing per luas

**Cutting:** Kiss Cut hanya untuk bahan dengan prefix `Size A3+` di `nama_bahan`; Die Cut untuk semua bahan.

Route `GET /semua-produk` redirect ke `/#paket-produk`.

### Alur Pemesanan Customer

```mermaid
flowchart LR
    A[Browse Produk] --> B[Tambah ke Keranjang]
    B --> C{Sudah Login?}
    C -->|Belum| D[Login / Register]
    D --> C
    C -->|Sudah| E[Checkout]
    E --> F[Buat Pesanan + Kode Unik]
    F --> G[Status: Review Admin]
    G --> H[Kosongkan Keranjang]
```

**Detail teknis checkout** (`CheckoutService` via `CustomerController::checkout`):
1. Baca keranjang dari session `keranjang_items`.
2. Buat record `Pesanan` dengan **Kode Unik 10 karakter** (`KodeUnikService`).
3. Untuk setiap item, buat `DetailPesanan` (snapshot paket/custom: bahan, finishing, ukuran, harga subtotal).
4. Pindahkan lampiran dari `keranjang_lampirans` ke `pesanan_lampirans`.
5. Status pesanan awal: **Review Admin**.
6. Log history ke `pesanan_status_histories`.
7. Redirect ke `/checkout/sukses/{kode}`.

### Alur Order Lifecycle

```mermaid
stateDiagram-v2
    direction LR
    [*] --> ReviewAdmin: Checkout
    ReviewAdmin --> MenungguPembayaran: Admin Approve
    MenungguPembayaran --> ReviewKasir: Customer bayar
    ReviewKasir --> Produksi: Kasir teruskan
    Produksi --> ReviewHeadProduksi: Semua item selesai finishing
    ReviewHeadProduksi --> OrderSelesai: QC + lunas & cukup
    ReviewHeadProduksi --> PelunasanOrder: QC + belum lunas
    PelunasanOrder --> OrderSelesai: Kasir pelunasan selesai
    OrderSelesai --> OrderDiambil: Kasir tandai diambil
    ReviewHeadProduksi --> Maintenance: QC gagal / perbaikan
    Maintenance --> ReviewHeadProduksi: Maintenance selesai
    OrderDiambil --> [*]
```

| Tahap | Role | Aksi utama |
|-------|------|------------|
| Review Admin | Admin | Edit order, estimasi selesai, folder cetak (wajib), approve |
| Review Admin | Customer | Edit keterangan item (terbatas) |
| Menunggu Pembayaran | Customer | Pilih jenis bayar + upload bukti (DP/Lunas wajib) |
| Review Kasir | Kasir | Verifikasi transfer, catat pembayaran (metode: Tunai/QRIS/Transfer Bank), buat `penjualans`, teruskan produksi |
| Produksi | Divisi produksi | Update status item per divisi |
| Review Head Produksi | Sistem | Otomatis saat semua item `Selesai Finishing` |
| QC | Head Produksi | Approve → routing ke Order Selesai atau Pelunasan Order; atau lempar maintenance |
| Pelunasan Order | Kasir | Antrian `/order/kasir/pelunasan` (badge status bayar); detail: catat sisa, tombol **Isi Lunas**, **Lunas Berhasil → Siap Diambil** |
| Order Selesai | Kasir | Antrian `/order/kasir/ambil` (badge pembayaran); detail: blok **Tandai Diambil** saat `siapDiambil()` |
| Order Selesai | Admin | Antrian `/order/ambil` read-only (monitoring saja) |
| Maintenance | Head Produksi | Set maintenance + update estimasi |
| Order Sudah Diambil | Kasir | Status terminal; tercatat `diambil_at` & `diambil_oleh` |

**Status pembayaran** (kolom terpisah `status_pembayaran`): `Belum Lunas`, `DP`, `Lunas`, `Bayar Saat Ambil`.

**Aturan pembayaran penting:**
- Kasir: input jumlah memakai pemisah ribuan; metode wajib: **Tunai**, **QRIS**, atau **Transfer Bank**.
- Kasir: jika total bayar ≥ total harga setelah simpan pembayaran → status otomatis **Lunas** (`OrderKasirController::otomatisLunasJikaCukup`).
- Kasir hanya boleh tandai diambil jika `siapDiambil()` (Order Selesai + Lunas + pembayaran cukup).
- Antrian pelunasan mencakup status `Pelunasan Order` dan `Order Selesai` yang masih punya tanggungan bayar.
- Query antrian pengambilan: `Pesanan::query()->siapDiambil()` (scope) — jangan panggil `Pesanan::siapDiambil()` statis karena bentrok dengan method instance `siapDiambil(): bool`.

**Label pelanggan** (`Pesanan::labelStatusProduksi()`): Pelunasan → *Menunggu Pelunasan*; Order Selesai lunas → *Siap Diambil*; Order Diambil → *Sudah Diambil (tanggal)*.

**Status item** (`detail_pesanans.status_produksi`): `Proses Produksi` → `Selesai Produksi` → `Selesai Finishing`.

**Handoff Banner → Finishing Banner:** otomatis setelah item banner `Selesai Produksi` jika punya finishing (`OrderStatusService::handoffBannerKeFinishing`). Handoff manual antar divisi dari UI produksi telah dihapus.

### Detail UI Kasir & Admin (Order)

**Kasir — `/order/kasir/{id}`** (verifikasi atau pelunasan):
- Form catat pembayaran: jumlah dengan pemisah ribuan (JS), select metode (Tunai / QRIS / Transfer Bank), riwayat dalam **tabel** (tanggal & waktu, jumlah, metode, dicatat oleh).
- Mode pelunasan: ringkasan total/dibayar/sisa, tombol shortcut **Isi Lunas**, tombol **Lunas Berhasil → Siap Diambil**.
- Tombol teruskan/simpan produksi hanya muncul saat status **Review Kasir**; disembunyikan jika order sudah lewat tahap kasir atau siap diambil.

**Kasir — `/order/kasir/pelunasan`:** kolom status bayar memakai badge berwarna.

**Kasir — `/order/kasir/ambil`:** kolom pembayaran memakai badge berwarna (`order/_status-pembayaran-badge`).

**Kasir — `/order/kasir/{id}`:** jika `siapDiambil()`, blok hijau **Pengambilan Order** dengan tombol **Tandai Order Sudah Diambil**.

**Admin — `/order/ambil`:** antrian read-only untuk monitoring; kolom pembayaran memakai badge berwarna.

**Admin — `/order/admin/{id}`:** jika `siapDiambil()`, info read-only *menunggu konfirmasi Kasir*. Jika Order Selesai tetapi belum lunas, peringatan amber mengarahkan ke Kasir → Pelunasan.

**Badge status pembayaran** (`order/_status-pembayaran-badge`): Belum Lunas (merah), DP (amber), Bayar Saat Ambil (biru), Lunas (hijau).

### Alur Login Staff

```mermaid
flowchart LR
    A[Form Login] --> B[Cari User by username + divisi]
    B --> C{User ada?}
    C -->|Tidak| D[Error: Divisi/ID tidak ditemukan]
    C -->|Ya| E[Auth::attempt email + password]
    E --> F{Berhasil?}
    F -->|Ya| G[Redirect per divisi]
    F -->|Tidak| H[Error: Password salah]
```

### Alur Master Karyawan

```mermaid
flowchart LR
    A[Master Karyawan] --> B[Form CRUD]
    B --> C[KaryawanController]
    C --> D[(users)]
    D --> E[Login staff pakai username + divisi]
```

**Redirect login per divisi** (`config/produksi.php`):

| Divisi | Redirect |
|--------|----------|
| Admin | `/order/admin` |
| Kasir | `/order/kasir` |
| Banner, Indoor, A3, Cutting, Textile, DTF, Finishing Banner | `/order/produksi` |
| Head Produksi | `/head-produksi` |

**Validasi utama saat tambah/edit karyawan:**
- `username` — unik, `alpha_dash`
- `email` — unik, format email
- `nomor_whatsapp` — wajib diawali `62`, unik
- `divisi` — harus salah satu dari `config/divisi.daftar`
- `password` — wajib saat tambah, opsional saat edit (min. 6 karakter)

### Alur Reset Password Pelanggan

Pelanggan **tidak** bisa reset password sendiri lewat form online. Alurnya manual via admin toko:

```mermaid
flowchart LR
    subgraph pelanggan [Pelanggan]
        A[Dropdown / Lupa password?] --> B["GET /reset-password"]
        B --> C[Tombol WA admin]
        C --> D[Admin terima pesan WA]
    end
    subgraph headProduksi [Head Produksi]
        E[Master Pelanggan] --> F[Cari pelanggan]
        F --> G[Reset Password]
        G --> H[Generate password acak 8 char]
        H --> I[Tampilkan ke admin]
        I --> J[Kirim WA ke pelanggan]
    end
    D --> E
```

**Sisi pelanggan:**
- Route `GET /reset-password` — halaman publik (tidak wajib login)
- Nomor admin toko dari `config/toko.php` (`admin_whatsapp`, `admin_whatsapp_display`)
- Tombol **Hubungi Admin via WhatsApp** → `wa.me/{admin}?text=...`
- Jika sudah login, pesan WA terisi otomatis dengan nama dan nomor HP pelanggan
- Akses: dropdown navbar (Profil → **Reset Password** → Logout) atau link **Lupa password?** di `/login-user`

**Sisi Head Produksi:**
- `PelangganController` — list + filter `?cari=` (LIKE pada `nama`, `nomor_hp`, `email`), paginate 20
- Reset password: generate otomatis via `Str::password(8)`, hash dengan `Hash::make()`, tampilkan sekali via flash session
- Tombol **Kirim ke WhatsApp Pelanggan** — nomor dinormalisasi ke format `62...` sebelum membuka `wa.me`

## Model Data & Relasi

### Entitas Inti

```
users               → Staff internal (username, name, email, divisi, nomor_whatsapp, password)
customers           → Pelanggan (nama, nomor_hp, email, password)
bahans              → Bahan dasar umum (terpisah dari prefix bahan produksi)
paket_produks       → Paket produk katalog (kategori, harga_dasar, jenis_perhitungan, departemen_produksi, aktif, unggulan)
paket_produk_hargas → Harga tier per paket produk (FK `produk_id` → `paket_produks`)
sub_paket_produks   → Sub-varian paket produk (FK `produk_id` → `paket_produks`)
slider_banners      → Slider promosi beranda (judul, gambar, urutan, aktif)
pesanans            → Header order (kode_unik, customer_id, total_harga, status, estimasi_selesai, folder_cetak, jenis_pembayaran, status_pembayaran, divisi_aktif, bukti_transfer_path, diambil_at, diambil_oleh)
detail_pesanans     → Item order (tipe paket/custom, jenis_produksi, snapshot bahan/finishing, divisi_tugas, status_produksi, harga subtotal)
pesanan_lampirans   → Lampiran gambar per item order (setelah checkout)
pesanan_status_histories → Audit trail perubahan status order
pembayaran_pesanans → Catatan pembayaran dari kasir (jumlah, metode, keterangan, user_id)
penjualans          → Header penjualan saat kasir teruskan produksi
detail_penjualans   → Snapshot item penjualan
rekening_banks      → Master rekening bank untuk pembayaran customer
keranjang_lampirans → Lampiran gambar item keranjang custom (`keranjang_item_id` UUID, path file, ukuran)
```

### Entitas Cetak Banner

```
banner_bahans            → Jenis bahan banner (Flexy, Frontlit, Vinyl, dll.)
banner_finishings        → Finishing (piping, mata ayam, laminasi, potong, dll.)
banner_hargas            → Harga cetak per bahan + range luas m² (luas_min, luas_max)
banner_finishing_hargas  → Harga finishing per opsi + range luas m² (harga boleh 0)
```

### Paket Produk vs Custom Order

**Paket produk** (`paket_produks`) — item katalog dengan harga tetap; pelanggan isi qty + keterangan di `/pesan/paket/{id}`.

**Custom order** — pesanan per jenis produksi (A3, Banner, Indoor, Textile, DTF, Cutting); pelanggan pilih bahan, ukuran/qty, finishing di `/pesan/custom/{jenis}`. Harga dihitung dari master produksi via `HargaProduksiService`.

Kolom penting di `paket_produks`:

| Kolom | Makna |
|-------|-------|
| `departemen_produksi` | Divisi penanggung jawab produksi: `a3`, `banner`, `dtf`, `indoor`, `textile`, `cutting` — null jika belum ditentukan |

**Normalisasi data saat migration** (`2026_06_16_270000_rename_produks_ke_paket_produks_table.php`):

| Nilai lama (`produk_sistem`) | Nilai baru (`departemen_produksi`) |
|------------------------------|--------------------------------|
| `A3` | `a3` |
| `1` (legacy BANNER) | `banner` |
| `Indoor` | `indoor` |
| `Outdoor` | `banner` |
| `null` | `null` (paket murni) |

**Route backward-compat:** `GET /master-produk` di-redirect ke `/master-paket-produk`; `GET /semua-produk` di-redirect ke `/#paket-produk`.

Checkout sudah terintegrasi penuh dengan `keranjang_items` — snapshot item custom (bahan, finishing, ukuran, lampiran) disimpan ke `detail_pesanans` dan `pesanan_lampirans`.

### Entitas Cetak DTF

```
dtf_bahans            → Jenis bahan/film DTF (DTF Film 30cm, Cold Peel, PET A4, dll.)
dtf_finishings        → Finishing (press/setrika, weeding, potong pola, double hit, dll.)
dtf_hargas            → Harga cetak per bahan + range luas m² (luas_min, luas_max)
dtf_finishing_hargas  → Harga finishing per opsi + range luas m² (harga boleh 0)
```

Semua jenis custom order (Banner, DTF, Indoor, Textile, Cutting, A3) sudah terintegrasi ke checkout via `HargaProduksiService` dan `CheckoutService`.

### Entitas Cetak Indoor

```
indoor_bahans            → Jenis bahan indoor (HVS 80/100gr A3+, Ivory, Art Paper, BC, dll.)
indoor_finishings        → Finishing (laminasi glossy/doff, potong biasa, lipat, jahit kawat, dll.)
indoor_hargas            → Harga cetak per bahan + range luas m² (luas_min, luas_max)
indoor_finishing_hargas  → Harga finishing per opsi + range luas m² (harga boleh 0)
```

### Entitas Cetak Textile

```
textile_bahans            → Jenis bahan textile (Cotton Combed 24s/30s, Polyester, Dri-Fit, Fleece, TC, dll.)
textile_finishings        → Finishing (sablon plastisol, sablon DTF transfer, bordir, jahit, potong pola, dll.)
textile_hargas            → Harga cetak per bahan + range luas m² (luas_min, luas_max)
textile_finishing_hargas  → Harga finishing per opsi + range luas m² (harga boleh 0)
```

### Entitas Cetak Cutting

```
cutting_bahans            → Bahan cutting (prefix ukuran di nama_bahan: "Size A3+ — ...", "Mesin UV 35x50 — ...")
cutting_finishings        → Jenis potongan (Kiss Cut — hanya Size A3+, Die Cut — semua bahan)
cutting_hargas            → Harga cutting per bahan + range luas m²
cutting_finishing_hargas  → Harga finishing cutting per range luas m²
```

### Entitas Cetak A3

```
a3_bahans            → Jenis kertas/bahan A3 (AP120, HVS, Vinyl, dll.)
a3_finishings        → Finishing (laminasi glossy/doff, potong biasa)
a3_hargas            → Harga cetak per bahan + range qty (qty_min, qty_max)
a3_finishing_hargas  → Harga finishing per opsi + range qty
```

### Relasi Eloquent

| Model | Relasi |
|-------|--------|
| `PaketProduk` | `hasMany DetailPesanan` (FK `produk_id`), `hasMany PaketProdukHarga`, `hasMany SubPaketProduk` |
| `Pesanan` | `belongsTo Customer`, `hasMany DetailPesanan`, `hasMany PesananLampiran`, `hasMany PesananStatusHistory`, `hasMany PembayaranPesanan`, `hasOne Penjualan`; helper: `totalDibayar()`, `sisaPembayaran()`, `pembayaranCukup()`, `siapDilunasi()`, `siapDiambil()`, `perluPelunasan()`, `labelStatusProduksi()`; scope/antrian: `reviewHeadProduksi()`, `query()->siapDiambil()`, `antrianPelunasan()` |
| `DetailPesanan` | `belongsTo Pesanan`, `belongsTo PaketProduk` (nullable, FK `produk_id`) |
| `BannerHarga` | `belongsTo BannerBahan` (as `bahan`) |
| `BannerFinishingHarga` | `belongsTo BannerFinishing` (as `finishing`) |
| `DtfHarga` | `belongsTo DtfBahan` (as `bahan`) |
| `DtfFinishingHarga` | `belongsTo DtfFinishing` (as `finishing`) |
| `IndoorHarga` | `belongsTo IndoorBahan` (as `bahan`) |
| `IndoorFinishingHarga` | `belongsTo IndoorFinishing` (as `finishing`) |
| `TextileHarga` | `belongsTo TextileBahan` (as `bahan`) |
| `TextileFinishingHarga` | `belongsTo TextileFinishing` (as `finishing`) |
| `A3Harga` | `belongsTo A3Bahan` (as `bahan`) |
| `A3FinishingHarga` | `belongsTo A3Finishing` (as `finishing`) |
| `CuttingHarga` | `belongsTo CuttingBahan` (as `bahan`) |
| `CuttingFinishingHarga` | `belongsTo CuttingFinishing` (as `finishing`) |

### Jenis Perhitungan Paket Produk

Paket produk memiliki field `jenis_perhitungan` dengan opsi:
`luas`, `meter`, `pcs`, `lembar`, `set`, `paket`

### Status Pesanan

**Status order** (`pesanans.status`):

`Review Admin` → `Menunggu Pembayaran` → `Review Kasir` → `Produksi` → `Review Head Produksi` → (`Order Selesai` | `Pelunasan Order`) → `Order Sudah Diambil`

Status tambahan: `Maintenance` (order kembali ke produksi setelah QC gagal atau perlu perbaikan).

Konstanta di `Pesanan`: `STATUS_REVIEW_HEAD_PRODUKSI`, `STATUS_PELUNASAN_ORDER`, `STATUS_ORDER_SELESAI`, `STATUS_ORDER_DIAMBIL`, dll.

**Status pembayaran** (`pesanans.status_pembayaran`): `Belum Lunas`, `DP`, `Lunas`, `Bayar Saat Ambil`.

**Status item** (`detail_pesanans.status_produksi`): `Proses Produksi` → `Selesai Produksi` → `Selesai Finishing`.

Transisi status dicatat di `pesanan_status_histories` via `OrderStatusService` (`selesaikanDariQc`, `selesaikanPelunasan`, `tandaiDiambil`, `cekDanSerahkanKeHeadProduksi`, `handoffBannerKeFinishing`).

## Struktur UI

### Skema Warna & Ikon

Seluruh halaman (customer + staff) memakai palet **Ocean Fresh** — biru langit (`brand`) dan hijau zamrud (`accent`) — didefinisikan sebagai token Tailwind di `resources/css/app.css`. Tombol, border, footer, dan CTA memakai utility `bg-brand`, `from-brand to-accent`, dll.

Ikon antarmuka memakai **Font Awesome 6** (CDN di layout customer dan layout staff), menggantikan emoji pada sidebar admin dan header login staff.

### Dukungan Mobile (Responsive)

Breakpoint utama: **`lg` (1024px)**. Di bawah `lg`, navigasi berpindah ke pola **drawer**; di atas `lg`, layout desktop tetap seperti sebelumnya.

| Komponen | Desktop (`lg+`) | Mobile (`< lg`) |
|----------|-----------------|-----------------|
| `komponen/navbar.blade.php` | Baris horizontal penuh | Logo + keranjang + hamburger → drawer kanan |
| `komponen/navbar-staff.blade.php` | Logo + nama/divisi + Logout | + tombol hamburger |
| `komponen/sidebar-staff.blade.php` | Sidebar kiri inline (sticky) | Isi sama, di dalam drawer kiri `#staff-drawer` |
| `head-produksi/layout.blade.php` | Grid `lg:grid-cols-[280px_1fr]` | Konten langsung tampil; sidebar hanya via drawer |

Utilitas bersama: `resources/js/mobile-nav.js` + class drawer di `resources/css/app.css`. Log perubahan lengkap: [perubahan.md](./perubahan.md#dukungan-mobile-responsive).

### Layout Customer (Pelanggan)

- Base: `tata-letak/utama.blade.php` — memuat Vite CSS + JS (`app.css`, `app.js`)
- Komponen: `komponen/navbar.blade.php` — desktop: logo, Beranda, pencarian, login/keranjang; mobile: top bar kompak + drawer menu; dropdown akun pelanggan via **klik** (touch-friendly); `komponen/footer.blade.php` (tentang perusahaan, kontak, jam operasional, link Admin ke `/login`)
- Styling: Tailwind utility classes + token `brand` / `accent`
- Login customer (`login/index2.blade.php`): header gradient + ikon `fa-user`; link **Lupa password?** ke `/reset-password`
- Reset password (`customer/reset-password.blade.php`): petunjuk hubungi admin + tombol CTA WhatsApp hijau

### Layout Staff

- Base: `tata-letak/staff.blade.php` — terpisah dari layout pelanggan; memuat Vite CSS + JS
- Komponen: `komponen/navbar-staff.blade.php` (logo kiri; hamburger di mobile; kanan atas: nama + divisi + Logout saat login); `komponen/sidebar-staff.blade.php` (isi menu sidebar — partial bersama desktop & drawer mobile); `komponen/footer-staff.blade.php` (hanya baris copyright)
- Dipakai oleh halaman login staff (`login/index.blade.php`) dan seluruh panel staff via `head-produksi/layout.blade.php`
- Login staff: header gradient biru-hijau + ikon `fa-user-shield`, judul *Staff Login*

### Layout Admin (Head Produksi & Order Workflow)

- Extends `tata-letak/staff.blade.php` + sidebar via `head-produksi/layout.blade.php`
- Desktop (`lg+`): sidebar kiri 280px sticky + area konten
- Mobile (`< lg`): konten langsung tampil; sidebar hanya lewat drawer kiri (`#staff-drawer`, trigger hamburger di navbar-staff)
- Border kiri sidebar: `border-l-brand`; judul sidebar berwarna `text-brand`
- Ikon menu berwarna berbeda per item (sky, violet, amber, pink, indigo, cyan, purple, emerald, yellow, teal, orange, red)

#### Menu Sidebar

| Menu | Route | Catatan |
|------|-------|---------|
| Dashboard | `/head-produksi` | |
| Master Karyawan | `/master-karyawan` | |
| Master Pelanggan | `/master-pelanggan` | List + filter + reset password pelanggan |
| Master Paket Produk | `/master-paket-produk` | |
| Slider Beranda | `/master-slider-banner` | CRUD gambar slider homepage |
| **Master Banner** *(parent, collapsible)* | — | `<details>` — otomatis terbuka di halaman master banner cetak |
| ↳ Bahan | `/master-banner-bahan` | Sub-menu |
| ↳ Finishing | `/master-banner-finishing` | Sub-menu |
| ↳ Harga | `/master-banner-harga` | Sub-menu (per m², tanpa sisi) |
| ↳ Finishing Harga | `/master-banner-finishing-harga` | Sub-menu (harga boleh Rp 0) |
| **Master DTF** *(parent, collapsible)* | — | `<details>` — otomatis terbuka di halaman master DTF |
| ↳ Bahan | `/master-dtf-bahan` | Sub-menu |
| ↳ Finishing | `/master-dtf-finishing` | Sub-menu (highlight terpisah dari Finishing Harga) |
| ↳ Harga | `/master-dtf-harga` | Sub-menu (per m²) |
| ↳ Finishing Harga | `/master-dtf-finishing-harga` | Sub-menu (harga boleh Rp 0) |
| **Master Indoor** *(parent, collapsible)* | — | `<details>` — otomatis terbuka di halaman master Indoor |
| ↳ Bahan | `/master-indoor-bahan` | Sub-menu |
| ↳ Finishing | `/master-indoor-finishing` | Sub-menu (highlight terpisah dari Finishing Harga) |
| ↳ Harga | `/master-indoor-harga` | Sub-menu (per m²) |
| ↳ Finishing Harga | `/master-indoor-finishing-harga` | Sub-menu (harga boleh Rp 0) |
| **Master Textile** *(parent, collapsible)* | — | `<details>` — otomatis terbuka di halaman master Textile |
| ↳ Bahan | `/master-textile-bahan` | Sub-menu |
| ↳ Finishing | `/master-textile-finishing` | Sub-menu (highlight terpisah dari Finishing Harga) |
| ↳ Harga | `/master-textile-harga` | Sub-menu (per m²) |
| ↳ Finishing Harga | `/master-textile-finishing-harga` | Sub-menu (harga boleh Rp 0) |
| **Master A3** *(parent, collapsible)* | — | `<details>` — otomatis terbuka di halaman A3 |
| ↳ Bahan | `/master-a3-bahan` | Sub-menu |
| ↳ Finishing | `/master-a3-finishing` | Sub-menu |
| ↳ Harga | `/master-a3-harga` | Sub-menu |
| ↳ Finishing Harga | `/master-a3-finishing-harga` | Sub-menu |
| **Master Cutting** *(parent, collapsible)* | — | `<details>` — otomatis terbuka di halaman master Cutting |
| ↳ Bahan | `/master-cutting-bahan` | Sub-menu |
| ↳ Finishing | `/master-cutting-finishing` | Sub-menu |
| ↳ Harga | `/master-cutting-harga` | Sub-menu (per m²) |
| ↳ Finishing Harga | `/master-cutting-finishing-harga` | Sub-menu |
| Nota Pesanan | `/nota-pesanan` | |
| Order Workflow | `/order/admin`, `/order/kasir`, `/order/produksi`, `/order/head/*` | Menu dinamis via `order/_sidebar.blade.php` |
| Master Rekening Bank | `/master-rekening-bank` | Admin only |
| Logout | `/logout` | |

Group **Master Banner**, **Master DTF**, **Master Indoor**, **Master Textile**, **Master A3**, dan **Master Cutting** masing-masing menggabungkan empat halaman master terkait dalam submenu collapsible. Sub-menu aktif di-highlight; parent terbuka otomatis jika URL cocok dengan salah satu route anak.

> **Catatan UI:** Link Finishing memakai pola route exact (`master-*-finishing`, `master-*-finishing/*`) agar tidak ikut highlight saat membuka halaman Finishing Harga.

Logout staff tersedia di navbar kanan atas dan di bagian bawah sidebar.

## Keamanan & Middleware

Middleware terdaftar di `bootstrap/app.php`:

| Alias | Class | Fungsi |
|-------|-------|--------|
| `auth.staff` | `EnsureStaffAuthenticated` | Wajib login staff (Laravel Auth) |
| `divisi` | `EnsureDivisi` | Batasi akses route per divisi (parameter: `Admin`, `Kasir`, `Head Produksi`, atau daftar divisi produksi) |
| `auth.customer` | `EnsureCustomerAuthenticated` | Wajib login customer (session `customer_id`) |

**Route yang diproteksi:**
- Order workflow (`/order/*`) — `auth.staff` + `divisi` sesuai role
- Sebagian route master Head Produksi — `auth.staff` + `divisi:Head Produksi` (termasuk `/master-pelanggan`)
- Route customer (checkout, pesanan-saya, bayar, edit) — `auth.customer`
- Route reset password pelanggan (`/reset-password`) — **publik** (tidak perlu login)

**Catatan:** Beberapa route master data (banner, DTF, indoor, dll.) mungkin masih dapat diakses tanpa login — perlu dilengkapi middleware jika diperlukan.

Login customer berbasis session manual; password customer di-hash via `Hash::make()`; password staff via cast `hashed` di model User.

## State yang Disimpan di Session

| Key | Isi | Digunakan oleh |
|-----|-----|----------------|
| `customer_id`, `customer_nama`, `customer_hp`, `customer_email` | Data login customer | Navbar, checkout |
| `keranjang_items` | Array item keranjang (UUID, tipe, harga, bahan, finishing, dll.) | Keranjang, badge navbar, form pesan, checkout |

## Fitur yang Belum / Sebagian Diimplementasi

| Fitur | Status |
|-------|--------|
| Middleware proteksi semua route master data | Sebagian — Head Produksi master sudah diproteksi, master banner/DTF/indoor dll. mungkin belum |
| Pencarian produk (input di navbar) | UI ada, backend belum terhubung |
| Create pesanan manual dari admin | Route di-comment di `web.php` |
| Pembatasan akses Master Karyawan per divisi | Belum ada (semua staff Head Produksi bisa akses jika tahu URL) |
| Dashboard berbeda per divisi | Belum ada — Admin/Kasir/Produksi punya halaman order sendiri |
| Dashboard statistik status baru | `DashboardProduksiController` mungkin masih menghitung status lama |

## Database

- **Development / produksi:** MySQL/MariaDB (lihat `DB_*` di `.env`)
- **Setup awal:** `php artisan migrate:fresh --seed` — skema dari `database/migrations/`, data bisnis dari `ExistingDataSeeder` + `PaketProdukSeeder`, master dari `BannerSeeder`, `DtfSeeder`, `IndoorSeeder`, `TextileSeeder`, `CuttingSeeder`
- **Update DB yang sudah jalan:** `php artisan migrate` (termasuk `2026_06_18_100000_order_lifecycle_schema.php`, `2026_06_16_100000_tambah_pelunasan_dan_diambil_ke_pesanan.php`), lalu jalankan seeder per modul:
  - `php artisan db:seed --class=PaketProdukSeeder`
  - `php artisan db:seed --class=BannerSeeder`
  - `php artisan db:seed --class=DtfSeeder`
  - `php artisan db:seed --class=IndoorSeeder`
  - `php artisan db:seed --class=TextileSeeder`
  - `php artisan db:seed --class=CuttingSeeder`
  (idempotent; tidak menduplikasi data)
- **Perbarui snapshot JSON:** `php database/scripts/export_existing_data.php` → menulis ulang `database/seeders/data/existing_data.json`
- Tabel Laravel standar juga dipakai: `sessions`, `cache`, `jobs`, `migrations`
- Dump SQL lama: `db/makmur.sql` (referensi historis sebelum migrasi diselaraskan)

> **Catatan:** Jangan jalankan ulang `ExistingDataSeeder` pada database produksi kecuali sengaja — seeder tersebut **truncate** semua tabel bisnis dari JSON.

## Endpoint Kesehatan

Laravel 12 menyediakan health check di:

```
GET /up
```

Dikonfigurasi di `bootstrap/app.php`.
