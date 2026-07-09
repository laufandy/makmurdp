<?php

namespace App\Http\Controllers;

use App\Models\BannerBahan;
use App\Models\BannerHarga;
use Illuminate\Http\Request;

class BannerHargaController extends Controller
{
    public function index()
    {
        $bahans = BannerBahan::where('aktif', true)->get();

        $hargas = BannerHarga::with('bahan')
            ->latest()
            ->get();

        return view(
            'head-produksi.master-banner-harga',
            compact('bahans', 'hargas')
        );
    }

    public function store(Request $request)
    {
        BannerHarga::create([
            'banner_bahan_id' => $request->banner_bahan_id,
            'luas_min' => $request->luas_min,
            'luas_max' => $request->luas_max,
            'harga' => $request->harga,
            'aktif' => true,
        ]);

        return back();
    }

    public function update(Request $request, $id)
    {
        $harga = BannerHarga::findOrFail($id);

        $harga->update([
            'banner_bahan_id' => $request->banner_bahan_id,
            'luas_min' => $request->luas_min,
            'luas_max' => $request->luas_max,
            'harga' => $request->harga,
        ]);

        return back();
    }

    public function toggle($id)
    {
        $harga = BannerHarga::findOrFail($id);

        $harga->update([
            'aktif' => ! $harga->aktif,
        ]);

        return back();
    }

    public function destroy($id)
    {
        BannerHarga::destroy($id);

        return back();
    }
}
