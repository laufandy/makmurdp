<?php

namespace App\Http\Controllers;

use App\Models\BannerFinishing;
use App\Models\BannerFinishingHarga;
use Illuminate\Http\Request;

class BannerFinishingHargaController extends Controller
{
    public function index()
    {
        $finishings = BannerFinishing::orderBy('nama_finishing')->get();

        $hargas = BannerFinishingHarga::with('finishing')
            ->latest()
            ->get();

        return view(
            'head-produksi.master-banner-finishing-harga',
            compact('finishings', 'hargas')
        );
    }

    public function store(Request $request)
    {
        $request->validate([
            'banner_finishing_id' => 'required',
            'luas_min' => 'required|integer',
            'luas_max' => 'required|integer',
            'harga' => 'required|integer|min:0',
        ]);

        BannerFinishingHarga::create([
            'banner_finishing_id' => $request->banner_finishing_id,
            'luas_min' => $request->luas_min,
            'luas_max' => $request->luas_max,
            'harga' => $request->harga,
            'aktif' => true,
        ]);

        return back();
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'harga' => 'integer|min:0',
        ]);

        $harga = BannerFinishingHarga::findOrFail($id);

        $harga->update([
            'banner_finishing_id' => $request->banner_finishing_id,
            'luas_min' => $request->luas_min,
            'luas_max' => $request->luas_max,
            'harga' => $request->harga,
        ]);

        return back();
    }

    public function toggle($id)
    {
        $harga = BannerFinishingHarga::findOrFail($id);

        $harga->update([
            'aktif' => ! $harga->aktif,
        ]);

        return back();
    }

    public function destroy($id)
    {
        BannerFinishingHarga::destroy($id);

        return back();
    }
}
