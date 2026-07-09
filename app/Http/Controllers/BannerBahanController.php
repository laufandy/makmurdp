<?php

namespace App\Http\Controllers;

use App\Models\BannerBahan;
use Illuminate\Http\Request;

class BannerBahanController extends Controller
{
    public function index()
    {
        $bahans = BannerBahan::latest()->get();

        return view(
            'head-produksi.master-banner-bahan',
            compact('bahans')
        );
    }

    public function store(Request $request)
    {
        BannerBahan::create([
            'nama_bahan' => $request->nama_bahan,
            'aktif' => true,
        ]);

        return back();
    }

    public function update(Request $request, $id)
    {
        $bahan = BannerBahan::findOrFail($id);

        $bahan->update([
            'nama_bahan' => $request->nama_bahan,
        ]);

        return back();
    }

    public function toggle($id)
    {
        $bahan = BannerBahan::findOrFail($id);

        $bahan->update([
            'aktif' => ! $bahan->aktif,
        ]);

        return back();
    }

    public function destroy($id)
    {
        BannerBahan::destroy($id);

        return back();
    }
}
