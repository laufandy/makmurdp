<?php

namespace App\Providers;

use App\Models\Pesanan;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        View::composer(['order._sidebar', 'head-produksi.layout'], function ($view) {
            if (! Auth::check()) {
                return;
            }

            $divisi = Auth::user()->divisi;

            if ($divisi === 'Head Produksi') {
                $view->with(
                    'antrianReviewHead',
                    Pesanan::reviewHeadProduksi()->count()
                );
                $view->with(
                    'antrianMaintenance',
                    Pesanan::hitungAntrianMaintenance()
                );
            }

            if (in_array($divisi, ['Admin', 'Kasir'], true)) {
                $view->with(
                    'antrianSiapDiambil',
                    Pesanan::hitungAntrianSiapDiambil()
                );
            }

            if ($divisi === 'Admin') {
                $view->with(
                    'adminKeranjangCount',
                    count(session('admin_keranjang_items', []))
                );
            }

            if ($divisi === 'Kasir') {
                $view->with(
                    'antrianPelunasan',
                    Pesanan::hitungAntrianPelunasan()
                );
            }
        });
    }
}
