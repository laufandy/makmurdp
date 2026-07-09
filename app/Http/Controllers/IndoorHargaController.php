<?php

namespace App\Http\Controllers;

use App\Models\IndoorBahan;
use App\Models\IndoorHarga;
use Illuminate\Http\Request;

class IndoorHargaController extends Controller
{
    public function index()
    {
        $bahans = IndoorBahan::where('aktif', true)->get();

        $hargas = IndoorHarga::with('bahan')
            ->latest()
            ->get();

        return view(
            'head-produksi.master-indoor-harga',
            compact('bahans', 'hargas')
        );
    }

    public function store(Request $request)
    {
        IndoorHarga::create([
            'indoor_bahan_id' => $request->indoor_bahan_id,
            'luas_min' => $request->luas_min,
            'luas_max' => $request->luas_max,
            'harga' => $request->harga,
            'aktif' => true,
        ]);

        return back();
    }

    public function update(Request $request, $id)
    {
        $harga = IndoorHarga::findOrFail($id);

        $harga->update([
            'indoor_bahan_id' => $request->indoor_bahan_id,
            'luas_min' => $request->luas_min,
            'luas_max' => $request->luas_max,
            'harga' => $request->harga,
        ]);

        return back();
    }

    public function toggle($id)
    {
        $harga = IndoorHarga::findOrFail($id);

        $harga->update([
            'aktif' => ! $harga->aktif,
        ]);

        return back();
    }

    public function destroy($id)
    {
        IndoorHarga::destroy($id);

        return back();
    }
}
