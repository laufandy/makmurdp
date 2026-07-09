<?php

namespace App\Http\Controllers;

use App\Models\CuttingBahan;
use App\Models\CuttingHarga;
use Illuminate\Http\Request;

class CuttingHargaController extends Controller
{
    public function index()
    {
        $bahans = CuttingBahan::where('aktif', true)->get();

        $hargas = CuttingHarga::with('bahan')
            ->latest()
            ->get();

        return view(
            'head-produksi.master-Cutting-harga',
            compact('bahans', 'hargas')
        );
    }

    public function store(Request $request)
    {
        CuttingHarga::create([
            'cutting_bahan_id' => $request->cutting_bahan_id,
            'luas_min' => $request->luas_min,
            'luas_max' => $request->luas_max,
            'harga' => $request->harga,
            'aktif' => true,
        ]);

        return back();
    }

    public function update(Request $request, $id)
    {
        $harga = CuttingHarga::findOrFail($id);

        $harga->update([
            'cutting_bahan_id' => $request->cutting_bahan_id,
            'luas_min' => $request->luas_min,
            'luas_max' => $request->luas_max,
            'harga' => $request->harga,
        ]);

        return back();
    }

    public function toggle($id)
    {
        $harga = CuttingHarga::findOrFail($id);

        $harga->update([
            'aktif' => ! $harga->aktif,
        ]);

        return back();
    }

    public function destroy($id)
    {
        CuttingHarga::destroy($id);

        return back();
    }
}

