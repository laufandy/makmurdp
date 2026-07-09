<?php

namespace App\Http\Controllers;

use App\Models\SliderBanner;
use App\Models\PaketProduk;

class BerandaController extends Controller
{
    public function index()
    {
        $banners = SliderBanner::where(
            'aktif',
            true
        )->orderBy('urutan')->get();

        $produkUnggulan = PaketProduk::where('aktif', true)
            ->where('unggulan', true)
            ->get();

        return view(
            'beranda.index',
            compact(
                'banners',
                'produkUnggulan'
            )
        );
    }
}
