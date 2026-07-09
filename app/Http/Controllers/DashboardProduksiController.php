<?php

namespace App\Http\Controllers;

use App\Models\PaketProduk;
use App\Models\SliderBanner;
use App\Models\Pesanan;

class DashboardProduksiController extends Controller
{
    public function index()
    {
        $antrianReviewHead = Pesanan::reviewHeadProduksi()->count();
        $antrianReviewHeadList = Pesanan::reviewHeadProduksi()
            ->latest()
            ->limit(5)
            ->get();

        return view(
            'head-produksi.dashboard',
            [
                'totalPaketProduk' => PaketProduk::count(),
                'totalSliderBanner' => SliderBanner::count(),
                'totalPesanan' => Pesanan::count(),
                'antrianReviewHead' => $antrianReviewHead,
                'antrianReviewHeadList' => $antrianReviewHeadList,
                'menungguVerifikasi' => Pesanan::where(
                    'status',
                    'Menunggu Verifikasi'
                )->count(),
            ]
        );
    }
}