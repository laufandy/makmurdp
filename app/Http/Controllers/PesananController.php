<?php

namespace App\Http\Controllers;

use App\Models\Pesanan;
use App\Models\DetailPesanan;
use Illuminate\Http\Request;


class PesananController extends Controller
{
    public function index()
    {
        $pesanans = Pesanan::latest()->get();

        return view(
            'head-produksi.nota-pesanan',
            compact('pesanans')
        );
    }
public function detail($id)
{
    $pesanan = Pesanan::with(
        'detailPesanans.produk'
    )->findOrFail($id);

    return view(
        'head-produksi.detail-nota',
        compact('pesanan')
    );
}


}