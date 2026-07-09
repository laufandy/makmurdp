<?php

namespace App\Http\Controllers;

use App\Models\CuttingFinishing;
use App\Models\CuttingFinishingHarga;
use Illuminate\Http\Request;

class CuttingFinishingHargaController extends Controller
{
    public function index()
    {
        $finishings = CuttingFinishing::orderBy('nama_finishing')->get();

        $hargas = CuttingFinishingHarga::with('finishing')
            ->latest()
            ->get();

        return view(
            'head-produksi.master-Cutting-finishing-harga',
            compact('finishings', 'hargas')
        );
    }

    public function store(Request $request)
    {
        $request->validate([
            'cutting_finishing_id' => 'required',
            'luas_min' => 'required|integer',
            'luas_max' => 'required|integer',
            'harga' => 'required|integer|min:0',
        ]);

        CuttingFinishingHarga::create([
            'cutting_finishing_id' => $request->cutting_finishing_id,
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

        $harga = CuttingFinishingHarga::findOrFail($id);

        $harga->update([
            'cutting_finishing_id' => $request->cutting_finishing_id,
            'luas_min' => $request->luas_min,
            'luas_max' => $request->luas_max,
            'harga' => $request->harga,
        ]);

        return back();
    }

    public function toggle($id)
    {
        $harga = CuttingFinishingHarga::findOrFail($id);

        $harga->update([
            'aktif' => ! $harga->aktif,
        ]);

        return back();
    }

    public function destroy($id)
    {
        CuttingFinishingHarga::destroy($id);

        return back();
    }
}

