# Log Perubahan

Dokumen ini mencatat perubahan signifikan pada aplikasi Makmur Digital Printing.

---

## Dukungan Mobile (Responsive)

**Tanggal:** Juni 2026

Menambahkan dukungan tampilan mobile ke seluruh aplikasi — landing page, menu pelanggan, dan panel staff — tanpa mengubah arsitektur backend (tetap Laravel Blade + Tailwind v4).

### Masalah yang diperbaiki

| Area | Sebelum | Sesudah |
|------|---------|---------|
| Navbar pelanggan | Semua item ditumpuk vertikal di layar kecil | Top bar kompak + drawer menu |
| Dropdown akun | Hover-only (gagal di touch) | Toggle klik + tutup saat klik di luar |
| Sidebar staff | Full-width di atas konten (scroll panjang) | Drawer kiri; konten langsung terlihat |
| Hero beranda | Tinggi tetap 650px | Responsif per breakpoint |
| Tabel order/master | Overflow horizontal tanpa scroll | Wrapper `overflow-x-auto` |
| Grid produk lainnya | Fixed 4 kolom | 2 → 3 → 4 kolom |

### Strategi UX

Breakpoint memakai default Tailwind: `sm` (640px), `md` (768px), `lg` (1024px).

| Shell | Desktop (`lg+`) | Mobile (`< lg`) |
|-------|-----------------|-----------------|
| Pelanggan | Navbar horizontal seperti sebelumnya | Logo + keranjang + hamburger → drawer **kanan** |
| Staff | Sidebar kiri sticky + konten | Hamburger → drawer **kiri** berisi menu sidebar penuh |

Tidak ada bottom navigation — drawer cukup untuk semua link.

### File baru

| File | Fungsi |
|------|--------|
| `resources/js/mobile-nav.js` | Toggle drawer, lock scroll body, tutup overlay/Escape, dropdown akun klik |
| `resources/views/komponen/sidebar-staff.blade.php` | Partial sidebar staff (satu sumber menu desktop & mobile) |

### File diubah (inti)

| File | Perubahan |
|------|-----------|
| `resources/js/app.js` | Import `mobile-nav.js` |
| `resources/css/app.css` | Class drawer (`.mobile-drawer-overlay`, `.mobile-drawer-panel`), grid `.produk-lainnya-grid` responsif |
| `resources/views/tata-letak/utama.blade.php` | Muat `app.js` via Vite |
| `resources/views/tata-letak/staff.blade.php` | Muat `app.js` via Vite |
| `resources/views/komponen/navbar.blade.php` | Top bar mobile + drawer `#customer-drawer` |
| `resources/views/komponen/navbar-staff.blade.php` | Tombol hamburger `data-drawer-toggle="staff-drawer"` |
| `resources/views/head-produksi/layout.blade.php` | Sidebar desktop (`hidden lg:block`) + drawer mobile (`#staff-drawer`) |
| `resources/views/beranda/index.blade.php` | Hero slider & CTA responsif |
| `resources/views/komponen/produk-unggulan.blade.php` | Padding & tipografi mobile |
| `resources/views/komponen/custom-order.blade.php` | Grid 2 kolom di mobile |

### File diubah (konten)

- **Tabel order/kasir/admin/head** (~15 view): wrapper `overflow-x-auto` + `min-w-[600px]` pada tabel
- **Master data head-produksi** (karyawan, pelanggan, nota, slider, bahan, dll.): scroll horizontal tabel
- **Halaman pelanggan**: keranjang, pesanan, lacak, detail pesanan, form pesan (`_form-luas`, `_form-cutting`), login pelanggan & staff — tombol full-width, grid stack, tipografi responsif
- **Partial**: `order/_detail-info.blade.php`, `order/_timeline.blade.php`

### Cara kerja drawer (teknis)

```html
<!-- Trigger -->
<button data-drawer-toggle="customer-drawer">...</button>

<!-- Panel -->
<div id="customer-drawer" data-drawer data-open="false">
    <div data-drawer-overlay class="mobile-drawer-overlay"></div>
    <div class="mobile-drawer-panel mobile-drawer-panel--right">...</div>
</div>
```

- `data-open="true"` → panel slide in, overlay tampil, `body.drawer-open` lock scroll
- Tutup: klik overlay, tombol X (`data-drawer-close`), Escape, atau klik link di dalam drawer
- Staff drawer: `#staff-drawer`, panel `--left`

### Verifikasi

Uji manual di DevTools device toolbar pada breakpoint **375px**, **768px**, **1024px**:

1. Landing — hero proporsional, grid produk terbaca, drawer nav buka/tutup
2. Pelanggan — keranjang, pesanan saya, lacak, profil, login
3. Staff (per divisi) — drawer sidebar, tabel scroll horizontal, detail order terbaca
4. Touch — dropdown akun buka/tutup dengan tap

Setelah mengubah CSS/JS, jalankan `npm run build` (atau `npm run dev` saat development).
