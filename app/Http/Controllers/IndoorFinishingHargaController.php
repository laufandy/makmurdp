<?php

namespace App\Http\Controllers;

use App\Models\IndoorFinishing;
use App\Models\IndoorFinishingHarga;
use Illuminate\Http\Request;

class IndoorFinishingHargaController extends Controller
{
    public function index()
    {
        $finishings = IndoorFinishing::orderBy('nama_finishing')->get();

        $hargas = IndoorFinishingHarga::with('finishing')
            ->latest()
            ->get();

        return view(
            'head-produksi.master-indoor-finishing-harga',
            compact('finishings', 'hargas')
        );
    }

    public function store(Request $request)
    {
        $request->validate([
            'indoor_finishing_id' => 'required',
            'luas_min' => 'required|integer',
            'luas_max' => 'required|integer',
            'harga' => 'required|integer|min:0',
        ]);

        IndoorFinishingHarga::create([
            'indoor_finishing_id' => $request->indoor_finishing_id,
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

        $harga = IndoorFinishingHarga::findOrFail($id);

        $harga->update([
            'indoor_finishing_id' => $request->indoor_finishing_id,
            'luas_min' => $request->luas_min,
            'luas_max' => $request->luas_max,
            'harga' => $request->harga,
        ]);

        return back();
    }

    public function toggle($id)
    {
        $harga = IndoorFinishingHarga::findOrFail($id);

        $harga->update([
            'aktif' => ! $harga->aktif,
        ]);

        return back();
    }

    public function destroy($id)
    {
        IndoorFinishingHarga::destroy($id);

        return back();
    }
}
