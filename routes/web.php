<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BerandaController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\BahanController;
use App\Http\Controllers\PaketProdukController;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\PesananController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\SliderBannerController;
use App\Http\Controllers\BannerBahanController;
use App\Http\Controllers\BannerFinishingController;
use App\Http\Controllers\BannerHargaController;
use App\Http\Controllers\BannerFinishingHargaController;
use App\Http\Controllers\DtfBahanController;
use App\Http\Controllers\DtfFinishingController;
use App\Http\Controllers\DtfHargaController;
use App\Http\Controllers\DtfFinishingHargaController;
use App\Http\Controllers\CuttingBahanController;
use App\Http\Controllers\CuttingFinishingController;
use App\Http\Controllers\CuttingHargaController;
use App\Http\Controllers\CuttingFinishingHargaController;
use App\Http\Controllers\IndoorBahanController;
use App\Http\Controllers\IndoorFinishingController;
use App\Http\Controllers\IndoorHargaController;
use App\Http\Controllers\IndoorFinishingHargaController;
use App\Http\Controllers\TextileBahanController;
use App\Http\Controllers\TextileFinishingController;
use App\Http\Controllers\TextileHargaController;
use App\Http\Controllers\TextileFinishingHargaController;
use App\Http\Controllers\A3BahanController;
use App\Http\Controllers\A3FinishingController;
use App\Http\Controllers\A3HargaController;
use App\Http\Controllers\A3FinishingHargaController;
use App\Http\Controllers\KaryawanController;
use App\Http\Controllers\PelangganController;
use App\Http\Controllers\PesanController;
use App\Http\Controllers\OrderAdminController;
use App\Http\Controllers\AdminBuatPesananController;
use App\Http\Controllers\OrderKasirController;
use App\Http\Controllers\OrderProduksiController;
use App\Http\Controllers\OrderLacakController;
use App\Http\Controllers\OrderHeadProduksiController;
use App\Http\Controllers\OrderPembayaranController;
use App\Http\Controllers\RekeningBankController;
use App\Http\Controllers\CetakNotaController;

Route::post(
    '/login',
    [LoginController::class, 'proses']
)->name('login.proses');

Route::get(
    '/logout',
    [LoginController::class, 'logout']
);

Route::view(
    '/login',
    'login.index'
)->name('login');

Route::view(
    '/login-user',
    'login.index2'
)->name('login-user');

Route::get(
    '/head-produksi',
    [App\Http\Controllers\DashboardProduksiController::class, 'index']
)->middleware(['auth.staff', 'divisi:Head Produksi']);

Route::middleware(['auth.staff', 'divisi:Head Produksi'])->prefix('config-toko')->name('config-toko.')->group(function () {
    Route::get('/', [App\Http\Controllers\ConfigTokoController::class, 'index'])->name('index');
    Route::post('/reset-penjualan', [App\Http\Controllers\ConfigTokoController::class, 'resetPenjualan'])->name('reset-penjualan');
});

Route::get(
    '/master-bahan',
    [BahanController::class, 'index']
)->middleware(['auth.staff', 'divisi:Head Produksi']);

Route::post(
    '/master-bahan',
    [BahanController::class, 'simpan']
)->middleware(['auth.staff', 'divisi:Head Produksi']);

Route::put(
    '/master-bahan/{id}',
    [BahanController::class, 'update']
)->middleware(['auth.staff', 'divisi:Head Produksi']);

Route::delete(
    '/master-bahan/{id}',
    [BahanController::class, 'hapus']
)->middleware(['auth.staff', 'divisi:Head Produksi']);

Route::redirect('/master-produk', '/master-paket-produk');
Route::redirect('/master-produk/{any}', '/master-paket-produk/{any}')->where('any', '.*');

Route::get(
    '/master-paket-produk',
    [PaketProdukController::class, 'index']
)->middleware(['auth.staff', 'divisi:Head Produksi']);

Route::get(
    '/master-paket-produk/create',
    [PaketProdukController::class, 'create']
)->middleware(['auth.staff', 'divisi:Head Produksi']);

Route::post(
    '/master-paket-produk',
    [PaketProdukController::class, 'store']
)->middleware(['auth.staff', 'divisi:Head Produksi']);

Route::get(
    '/master-paket-produk/{id}/edit',
    [PaketProdukController::class, 'edit']
)->middleware(['auth.staff', 'divisi:Head Produksi']);

Route::put(
    '/master-paket-produk/{id}',
    [PaketProdukController::class, 'update']
)->middleware(['auth.staff', 'divisi:Head Produksi']);

Route::delete(
    '/master-paket-produk/{id}',
    [PaketProdukController::class, 'destroy']
)->middleware(['auth.staff', 'divisi:Head Produksi']);

Route::put(
    '/master-paket-produk/{id}/toggle',
    [PaketProdukController::class, 'toggle']
)->middleware(['auth.staff', 'divisi:Head Produksi']);

//nota pesanan
Route::get(
    '/nota-pesanan',
    [PesananController::class, 'index']
);

Route::get(
    '/nota-pesanan/{id}',
    [PesananController::class, 'detail']
);

//Route::get(
//    '/nota-pesanan/create',
 //   [PesananController::class, 'create']
//);

//Route::post(
  //  '/nota-pesanan',
    //[PesananController::class, 'store']
//);

Route::get(
    '/nota-pesanan/{id}',
    [PesananController::class, 'detail']
);

Route::get(
    '/promo-produk',
    [ProdukController::class, 'promo']
)->name('promo-produk');

Route::get(
    '/produk/{id}',
    [ProdukController::class, 'detail']
);

Route::get(
    '/produk/custom/{jenis}',
    [ProdukController::class, 'customDetail']
);

Route::get('/pesan/paket/{id}', [PesanController::class, 'formPaket']);
Route::post('/pesan/paket/{id}', [PesanController::class, 'simpanPaket']);
Route::get('/pesan/custom/{jenis}', [PesanController::class, 'formCustom']);
Route::post('/pesan/custom/{jenis}', [PesanController::class, 'simpanCustom']);
Route::get('/pesan/tambah-paket', [PesanController::class, 'tambahPaket']);
Route::get('/pesan/tambah-custom', [PesanController::class, 'tambahCustom']);
Route::post('/pesan/hitung-harga', [PesanController::class, 'hitungHarga']);

Route::get(
    '/',
    [BerandaController::class, 'index']
);

Route::get(
    '/keranjang',
    [CustomerController::class, 'keranjang']
);

Route::post(
    '/customer/register',
    [CustomerController::class, 'register']
);

Route::post(
    '/customer/login',
    [CustomerController::class, 'login']
);

Route::get(
    '/customer/logout',
    [CustomerController::class, 'logout']
);

Route::get(
    '/reset-password',
    [CustomerController::class, 'resetPasswordForm']
)->name('customer.reset-password');

Route::post(
    '/keranjang/tambah',
    [CustomerController::class, 'tambahKeranjang']
);

Route::post(
    '/keranjang/hapus',
    [CustomerController::class, 'hapusKeranjang']
);

Route::view('/profil', 'customer.profil');

Route::get('/pesanan-saya', [CustomerController::class, 'pesananSaya'])->name('pesanan.saya');
Route::get('/pesanan/{kode}', [CustomerController::class, 'detailPesanan'])->name('pesanan.detail');
Route::get('/pesanan/{kode}/cetak-nota', [CetakNotaController::class, 'cetakPelanggan'])->name('pesanan.cetak-nota')->middleware('auth.customer');
Route::get('/pesanan/{kode}/edit', [CustomerController::class, 'customerEdit'])->name('pesanan.edit')->middleware('auth.customer');
Route::put('/pesanan/{kode}', [CustomerController::class, 'customerUpdate'])->name('pesanan.update')->middleware('auth.customer');
Route::get('/pesanan/{kode}/bayar', [OrderPembayaranController::class, 'form'])->name('pesanan.bayar')->middleware('auth.customer');
Route::post('/pesanan/{kode}/bayar', [OrderPembayaranController::class, 'submit'])->name('pesanan.bayar.submit')->middleware('auth.customer');
Route::get('/checkout/sukses/{kode}', [CustomerController::class, 'checkoutSukses'])->name('checkout.sukses');
Route::get('/lacak', [CustomerController::class, 'lacakForm'])->name('lacak.form');
Route::post('/lacak', [CustomerController::class, 'lacakCari'])->name('lacak.cari');
Route::get('/lacak/{kode}', [CustomerController::class, 'lacak'])->name('lacak');

Route::get(
    '/master-slider-banner',
    [SliderBannerController::class, 'index']
)->middleware(['auth.staff', 'divisi:Head Produksi']);

Route::get(
    '/master-slider-banner/create',
    [SliderBannerController::class, 'create']
)->middleware(['auth.staff', 'divisi:Head Produksi']);

Route::post(
    '/master-slider-banner',
    [SliderBannerController::class, 'store']
)->middleware(['auth.staff', 'divisi:Head Produksi']);

Route::get(
    '/master-slider-banner/{id}/edit',
    [SliderBannerController::class, 'edit']
)->middleware(['auth.staff', 'divisi:Head Produksi']);

Route::put(
    '/master-slider-banner/{id}',
    [SliderBannerController::class, 'update']
)->middleware(['auth.staff', 'divisi:Head Produksi']);

Route::delete(
    '/master-slider-banner/{id}',
    [SliderBannerController::class, 'destroy']
)->middleware(['auth.staff', 'divisi:Head Produksi']);

Route::redirect('/semua-produk', '/promo-produk');

Route::post(
    '/checkout',
    [CustomerController::class, 'checkout']
);

Route::get(
    '/master-a3-bahan',
    [A3BahanController::class, 'index']
);

Route::post(
    '/master-a3-bahan',
    [A3BahanController::class, 'store']
);

Route::put(
    '/master-a3-bahan/{id}',
    [A3BahanController::class, 'update']
);

Route::delete(
    '/master-a3-bahan/{id}',
    [A3BahanController::class, 'destroy']
);

Route::get(
    '/master-a3-finishing',
    [A3FinishingController::class, 'index']
);

Route::post(
    '/master-a3-finishing',
    [A3FinishingController::class, 'store']
);

Route::put(
    '/master-a3-finishing/{id}',
    [A3FinishingController::class, 'update']
);

Route::put(
    '/master-a3-finishing/{id}/toggle',
    [A3FinishingController::class, 'toggle']
);

Route::delete(
    '/master-a3-finishing/{id}',
    [A3FinishingController::class, 'destroy']
);

Route::get(
    '/master-a3-harga',
    [A3HargaController::class, 'index']
);

Route::post(
    '/master-a3-harga',
    [A3HargaController::class, 'store']
);

Route::delete(
    '/master-a3-harga/{id}',
    [A3HargaController::class, 'destroy']
);

Route::get(
    '/master-a3-finishing-harga',
    [A3FinishingHargaController::class, 'index']
);

Route::post(
    '/master-a3-finishing-harga',
    [A3FinishingHargaController::class, 'store']
);

Route::delete(
    '/master-a3-finishing-harga/{id}',
    [A3FinishingHargaController::class, 'destroy']
);

Route::put(
    '/master-a3-finishing-harga/{id}',
    [A3FinishingHargaController::class, 'update']
);

Route::put(
    '/master-a3-finishing-harga/{id}/toggle',
    [A3FinishingHargaController::class, 'toggle']
);

Route::put(
    '/master-a3-harga/{id}',
    [A3HargaController::class, 'update']
);

Route::put(
    '/master-a3-harga/{id}/toggle',
    [A3HargaController::class, 'toggle']
);

Route::put(
    '/master-a3-bahan/{id}/toggle',
    [A3BahanController::class, 'toggle']
);

Route::get(
    '/master-banner-bahan',
    [BannerBahanController::class, 'index']
);

Route::post(
    '/master-banner-bahan',
    [BannerBahanController::class, 'store']
);

Route::put(
    '/master-banner-bahan/{id}',
    [BannerBahanController::class, 'update']
);

Route::put(
    '/master-banner-bahan/{id}/toggle',
    [BannerBahanController::class, 'toggle']
);

Route::delete(
    '/master-banner-bahan/{id}',
    [BannerBahanController::class, 'destroy']
);

Route::get(
    '/master-banner-finishing',
    [BannerFinishingController::class, 'index']
);

Route::post(
    '/master-banner-finishing',
    [BannerFinishingController::class, 'store']
);

Route::put(
    '/master-banner-finishing/{id}',
    [BannerFinishingController::class, 'update']
);

Route::put(
    '/master-banner-finishing/{id}/toggle',
    [BannerFinishingController::class, 'toggle']
);

Route::delete(
    '/master-banner-finishing/{id}',
    [BannerFinishingController::class, 'destroy']
);

Route::get(
    '/master-banner-harga',
    [BannerHargaController::class, 'index']
);

Route::post(
    '/master-banner-harga',
    [BannerHargaController::class, 'store']
);

Route::put(
    '/master-banner-harga/{id}',
    [BannerHargaController::class, 'update']
);

Route::put(
    '/master-banner-harga/{id}/toggle',
    [BannerHargaController::class, 'toggle']
);

Route::delete(
    '/master-banner-harga/{id}',
    [BannerHargaController::class, 'destroy']
);

Route::get(
    '/master-banner-finishing-harga',
    [BannerFinishingHargaController::class, 'index']
);

Route::post(
    '/master-banner-finishing-harga',
    [BannerFinishingHargaController::class, 'store']
);

Route::put(
    '/master-banner-finishing-harga/{id}',
    [BannerFinishingHargaController::class, 'update']
);

Route::put(
    '/master-banner-finishing-harga/{id}/toggle',
    [BannerFinishingHargaController::class, 'toggle']
);

Route::delete(
    '/master-banner-finishing-harga/{id}',
    [BannerFinishingHargaController::class, 'destroy']
);

Route::get(
    '/master-dtf-bahan',
    [DtfBahanController::class, 'index']
);

Route::post(
    '/master-dtf-bahan',
    [DtfBahanController::class, 'store']
);

Route::put(
    '/master-dtf-bahan/{id}',
    [DtfBahanController::class, 'update']
);

Route::put(
    '/master-dtf-bahan/{id}/toggle',
    [DtfBahanController::class, 'toggle']
);

Route::delete(
    '/master-dtf-bahan/{id}',
    [DtfBahanController::class, 'destroy']
);

Route::get(
    '/master-dtf-finishing',
    [DtfFinishingController::class, 'index']
);

Route::post(
    '/master-dtf-finishing',
    [DtfFinishingController::class, 'store']
);

Route::put(
    '/master-dtf-finishing/{id}',
    [DtfFinishingController::class, 'update']
);

Route::put(
    '/master-dtf-finishing/{id}/toggle',
    [DtfFinishingController::class, 'toggle']
);

Route::delete(
    '/master-dtf-finishing/{id}',
    [DtfFinishingController::class, 'destroy']
);

Route::get(
    '/master-dtf-harga',
    [DtfHargaController::class, 'index']
);

Route::post(
    '/master-dtf-harga',
    [DtfHargaController::class, 'store']
);

Route::put(
    '/master-dtf-harga/{id}',
    [DtfHargaController::class, 'update']
);

Route::put(
    '/master-dtf-harga/{id}/toggle',
    [DtfHargaController::class, 'toggle']
);

Route::delete(
    '/master-dtf-harga/{id}',
    [DtfHargaController::class, 'destroy']
);

Route::get(
    '/master-dtf-finishing-harga',
    [DtfFinishingHargaController::class, 'index']
);

Route::post(
    '/master-dtf-finishing-harga',
    [DtfFinishingHargaController::class, 'store']
);

Route::put(
    '/master-dtf-finishing-harga/{id}',
    [DtfFinishingHargaController::class, 'update']
);

Route::put(
    '/master-dtf-finishing-harga/{id}/toggle',
    [DtfFinishingHargaController::class, 'toggle']
);

Route::delete(
    '/master-dtf-finishing-harga/{id}',
    [DtfFinishingHargaController::class, 'destroy']
);

Route::get('/master-cutting-bahan', [CuttingBahanController::class, 'index']);
Route::post('/master-cutting-bahan', [CuttingBahanController::class, 'store']);
Route::put('/master-cutting-bahan/{id}', [CuttingBahanController::class, 'update']);
Route::put('/master-cutting-bahan/{id}/toggle', [CuttingBahanController::class, 'toggle']);
Route::delete('/master-cutting-bahan/{id}', [CuttingBahanController::class, 'destroy']);

Route::get('/master-cutting-finishing', [CuttingFinishingController::class, 'index']);
Route::post('/master-cutting-finishing', [CuttingFinishingController::class, 'store']);
Route::put('/master-cutting-finishing/{id}', [CuttingFinishingController::class, 'update']);
Route::put('/master-cutting-finishing/{id}/toggle', [CuttingFinishingController::class, 'toggle']);
Route::delete('/master-cutting-finishing/{id}', [CuttingFinishingController::class, 'destroy']);

Route::get('/master-cutting-harga', [CuttingHargaController::class, 'index']);
Route::post('/master-cutting-harga', [CuttingHargaController::class, 'store']);
Route::put('/master-cutting-harga/{id}', [CuttingHargaController::class, 'update']);
Route::put('/master-cutting-harga/{id}/toggle', [CuttingHargaController::class, 'toggle']);
Route::delete('/master-cutting-harga/{id}', [CuttingHargaController::class, 'destroy']);

Route::get('/master-cutting-finishing-harga', [CuttingFinishingHargaController::class, 'index']);
Route::post('/master-cutting-finishing-harga', [CuttingFinishingHargaController::class, 'store']);
Route::put('/master-cutting-finishing-harga/{id}', [CuttingFinishingHargaController::class, 'update']);
Route::put('/master-cutting-finishing-harga/{id}/toggle', [CuttingFinishingHargaController::class, 'toggle']);
Route::delete('/master-cutting-finishing-harga/{id}', [CuttingFinishingHargaController::class, 'destroy']);

Route::get(
    '/master-indoor-bahan',
    [IndoorBahanController::class, 'index']
);

Route::post(
    '/master-indoor-bahan',
    [IndoorBahanController::class, 'store']
);

Route::put(
    '/master-indoor-bahan/{id}',
    [IndoorBahanController::class, 'update']
);

Route::put(
    '/master-indoor-bahan/{id}/toggle',
    [IndoorBahanController::class, 'toggle']
);

Route::delete(
    '/master-indoor-bahan/{id}',
    [IndoorBahanController::class, 'destroy']
);

Route::get(
    '/master-indoor-finishing',
    [IndoorFinishingController::class, 'index']
);

Route::post(
    '/master-indoor-finishing',
    [IndoorFinishingController::class, 'store']
);

Route::put(
    '/master-indoor-finishing/{id}',
    [IndoorFinishingController::class, 'update']
);

Route::put(
    '/master-indoor-finishing/{id}/toggle',
    [IndoorFinishingController::class, 'toggle']
);

Route::delete(
    '/master-indoor-finishing/{id}',
    [IndoorFinishingController::class, 'destroy']
);

Route::get(
    '/master-indoor-harga',
    [IndoorHargaController::class, 'index']
);

Route::post(
    '/master-indoor-harga',
    [IndoorHargaController::class, 'store']
);

Route::put(
    '/master-indoor-harga/{id}',
    [IndoorHargaController::class, 'update']
);

Route::put(
    '/master-indoor-harga/{id}/toggle',
    [IndoorHargaController::class, 'toggle']
);

Route::delete(
    '/master-indoor-harga/{id}',
    [IndoorHargaController::class, 'destroy']
);

Route::get(
    '/master-indoor-finishing-harga',
    [IndoorFinishingHargaController::class, 'index']
);

Route::post(
    '/master-indoor-finishing-harga',
    [IndoorFinishingHargaController::class, 'store']
);

Route::put(
    '/master-indoor-finishing-harga/{id}',
    [IndoorFinishingHargaController::class, 'update']
);

Route::put(
    '/master-indoor-finishing-harga/{id}/toggle',
    [IndoorFinishingHargaController::class, 'toggle']
);

Route::delete(
    '/master-indoor-finishing-harga/{id}',
    [IndoorFinishingHargaController::class, 'destroy']
);

Route::get(
    '/master-textile-bahan',
    [TextileBahanController::class, 'index']
);

Route::post(
    '/master-textile-bahan',
    [TextileBahanController::class, 'store']
);

Route::put(
    '/master-textile-bahan/{id}',
    [TextileBahanController::class, 'update']
);

Route::put(
    '/master-textile-bahan/{id}/toggle',
    [TextileBahanController::class, 'toggle']
);

Route::delete(
    '/master-textile-bahan/{id}',
    [TextileBahanController::class, 'destroy']
);

Route::get(
    '/master-textile-finishing',
    [TextileFinishingController::class, 'index']
);

Route::post(
    '/master-textile-finishing',
    [TextileFinishingController::class, 'store']
);

Route::put(
    '/master-textile-finishing/{id}',
    [TextileFinishingController::class, 'update']
);

Route::put(
    '/master-textile-finishing/{id}/toggle',
    [TextileFinishingController::class, 'toggle']
);

Route::delete(
    '/master-textile-finishing/{id}',
    [TextileFinishingController::class, 'destroy']
);

Route::get(
    '/master-textile-harga',
    [TextileHargaController::class, 'index']
);

Route::post(
    '/master-textile-harga',
    [TextileHargaController::class, 'store']
);

Route::put(
    '/master-textile-harga/{id}',
    [TextileHargaController::class, 'update']
);

Route::put(
    '/master-textile-harga/{id}/toggle',
    [TextileHargaController::class, 'toggle']
);

Route::delete(
    '/master-textile-harga/{id}',
    [TextileHargaController::class, 'destroy']
);

Route::get(
    '/master-textile-finishing-harga',
    [TextileFinishingHargaController::class, 'index']
);

Route::post(
    '/master-textile-finishing-harga',
    [TextileFinishingHargaController::class, 'store']
);

Route::put(
    '/master-textile-finishing-harga/{id}',
    [TextileFinishingHargaController::class, 'update']
);

Route::put(
    '/master-textile-finishing-harga/{id}/toggle',
    [TextileFinishingHargaController::class, 'toggle']
);

Route::delete(
    '/master-textile-finishing-harga/{id}',
    [TextileFinishingHargaController::class, 'destroy']
);

Route::get(
    '/master-karyawan',
    [KaryawanController::class, 'index']
)->middleware(['auth.staff', 'divisi:Head Produksi']);

Route::get(
    '/master-karyawan/create',
    [KaryawanController::class, 'create']
)->middleware(['auth.staff', 'divisi:Head Produksi']);

Route::post(
    '/master-karyawan',
    [KaryawanController::class, 'store']
)->middleware(['auth.staff', 'divisi:Head Produksi']);

Route::get(
    '/master-karyawan/{id}/edit',
    [KaryawanController::class, 'edit']
)->middleware(['auth.staff', 'divisi:Head Produksi']);

Route::put(
    '/master-karyawan/{id}',
    [KaryawanController::class, 'update']
)->middleware(['auth.staff', 'divisi:Head Produksi']);

Route::delete(
    '/master-karyawan/{id}',
    [KaryawanController::class, 'destroy']
)->middleware(['auth.staff', 'divisi:Head Produksi']);

Route::get(
    '/master-pelanggan',
    [PelangganController::class, 'index']
)->middleware(['auth.staff', 'divisi:Head Produksi']);

Route::post(
    '/master-pelanggan/{id}/reset-password',
    [PelangganController::class, 'resetPassword']
)->middleware(['auth.staff', 'divisi:Head Produksi']);

// --- Order lifecycle routes (staff) ---
Route::middleware('auth.staff')->group(function () {
    Route::get('/nota-pesanan/{id}/cetak', [CetakNotaController::class, 'cetak'])->name('nota.cetak');

    Route::get('/order/lacak', [OrderLacakController::class, 'form'])->name('order.lacak.form');
    Route::post('/order/lacak', [OrderLacakController::class, 'cari'])->name('order.lacak.cari');
    Route::get('/order/lacak/{kode}', [OrderLacakController::class, 'show'])->name('order.lacak');

    Route::middleware('divisi:Admin')->prefix('order')->name('order.admin.')->group(function () {
        Route::get('/admin', [OrderAdminController::class, 'index'])->name('index');
        Route::get('/ambil', [OrderAdminController::class, 'ambil'])->name('ambil');
        Route::get('/semua', [OrderAdminController::class, 'semua'])->name('semua');

        Route::prefix('admin/buat-pesanan')->name('buat-pesanan.')->group(function () {
            Route::get('/', [AdminBuatPesananController::class, 'index'])->name('index');
            Route::get('/keranjang', [AdminBuatPesananController::class, 'keranjang'])->name('keranjang');
            Route::post('/keranjang/hapus', [AdminBuatPesananController::class, 'hapusKeranjang'])->name('keranjang.hapus');
            Route::post('/checkout', [AdminBuatPesananController::class, 'checkout'])->name('checkout');
            Route::get('/sukses/{kode}', [AdminBuatPesananController::class, 'checkoutSukses'])->name('sukses');
            Route::get('/paket/{id}', [AdminBuatPesananController::class, 'formPaket'])->name('paket');
            Route::post('/paket/{id}', [AdminBuatPesananController::class, 'simpanPaket'])->name('paket.simpan');
            Route::get('/custom/{jenis}', [AdminBuatPesananController::class, 'formCustom'])->name('custom');
            Route::post('/custom/{jenis}', [AdminBuatPesananController::class, 'simpanCustom'])->name('custom.simpan');
            Route::get('/tambah-custom', [AdminBuatPesananController::class, 'tambahCustom'])->name('tambah-custom');
            Route::post('/hitung-harga', [AdminBuatPesananController::class, 'hitungHarga'])->name('hitung-harga');
        });

        Route::get('/admin/{id}', [OrderAdminController::class, 'detail'])->name('detail');
        Route::put('/admin/{id}', [OrderAdminController::class, 'update'])->name('update');
        Route::post('/admin/{id}/approve', [OrderAdminController::class, 'approve'])->name('approve');
    });

    Route::middleware('divisi:Admin')->prefix('master-rekening-bank')->name('rekening.')->group(function () {
        Route::get('/', [RekeningBankController::class, 'index'])->name('index');
        Route::post('/', [RekeningBankController::class, 'store'])->name('store');
        Route::put('/{id}', [RekeningBankController::class, 'update'])->name('update');
        Route::delete('/{id}', [RekeningBankController::class, 'destroy'])->name('destroy');
    });

    Route::middleware('divisi:Kasir')->prefix('order/kasir')->name('order.kasir.')->group(function () {
        Route::get('/', [OrderKasirController::class, 'index'])->name('index');
        Route::get('/pelunasan', [OrderKasirController::class, 'pelunasan'])->name('pelunasan');
        Route::get('/penjualan', [OrderKasirController::class, 'penjualan'])->name('penjualan');
        Route::get('/ambil', [OrderKasirController::class, 'ambil'])->name('ambil');
        Route::post('/{id}/selesai-pelunasan', [OrderKasirController::class, 'selesaiPelunasan'])->name('selesai-pelunasan');
        Route::post('/{id}/diambil', [OrderKasirController::class, 'markDiambil'])->name('diambil');
        Route::get('/{id}', [OrderKasirController::class, 'detail'])->name('detail');
        Route::post('/{id}/pembayaran', [OrderKasirController::class, 'tambahPembayaran'])->name('pembayaran');
        Route::post('/{id}/status-pembayaran', [OrderKasirController::class, 'updateStatusPembayaran'])->name('status-pembayaran');
        Route::post('/{id}/produksi', [OrderKasirController::class, 'teruskanProduksi'])->name('produksi');
    });

    Route::middleware('divisi:Banner,Indoor,A3,Cutting,Textile,DTF,Finishing Banner')->prefix('order/produksi')->name('order.produksi.')->group(function () {
        Route::get('/', [OrderProduksiController::class, 'index'])->name('index');
        Route::get('/{id}', [OrderProduksiController::class, 'detail'])->name('detail');
        Route::post('/{pesananId}/item/{itemId}', [OrderProduksiController::class, 'updateItem'])->name('item');
    });

    Route::middleware('divisi:Head Produksi')->prefix('order/head')->name('order.head.')->group(function () {
        Route::get('/qc', [OrderHeadProduksiController::class, 'qc'])->name('qc');
        Route::get('/qc/{id}', [OrderHeadProduksiController::class, 'qcDetail'])->name('qc.detail');
        Route::get('/produksi', [OrderHeadProduksiController::class, 'produksi'])->name('produksi');
        Route::get('/produksi/{id}', [OrderHeadProduksiController::class, 'produksiDetail'])->name('produksi.detail');
        Route::get('/maintenance', [OrderHeadProduksiController::class, 'maintenance'])->name('maintenance');
        Route::get('/maintenance/{id}', [OrderHeadProduksiController::class, 'maintenanceDetail'])->name('maintenance.detail');
        Route::post('/{id}/selesai', [OrderHeadProduksiController::class, 'selesai'])->name('selesai');
        Route::post('/{id}/lempar', [OrderHeadProduksiController::class, 'lemparUlang'])->name('lempar');
        Route::post('/{id}/maintenance', [OrderHeadProduksiController::class, 'setMaintenance'])->name('maintenance-set');
        Route::post('/{pesananId}/item/{itemId}/lanjut-produksi', [OrderHeadProduksiController::class, 'lanjutProduksiItem'])->name('lanjut-produksi');
    });
});