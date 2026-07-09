<?php

namespace App\Http\Controllers;

use App\Models\DtfBahan;
use App\Models\DtfHarga;
use Illuminate\Http\Request;

class DtfHargaController extends Controller
{
    public function index()
    {
        $bahans = DtfBahan::where('aktif', true)->get();

        $hargas = DtfHarga::with('bahan')
            ->latest()
            ->get();

        return view(
            'head-produksi.master-dtf-harga',
            compact('bahans', 'hargas')
        );
    }

    public function store(Request $request)
    {
        DtfHarga::create([
            'dtf_bahan_id' => $request->dtf_bahan_id,
            'luas_min' => $request->luas_min,
            'luas_max' => $request->luas_max,
            'harga' => $request->harga,
            'aktif' => true,
        ]);

        return back();
    }

    public function update(Request $request, $id)
    {
        $harga = DtfHarga::findOrFail($id);

        $harga->update([
            'dtf_bahan_id' => $request->dtf_bahan_id,
            'luas_min' => $request->luas_min,
            'luas_max' => $request->luas_max,
            'harga' => $request->harga,
        ]);

        return back();
    }

    public function toggle($id)
    {
        $harga = DtfHarga::findOrFail($id);

        $harga->update([
            'aktif' => ! $harga->aktif,
        ]);

        return back();
    }

    public function destroy($id)
    {
        DtfHarga::destroy($id);

        return back();
    }
}
