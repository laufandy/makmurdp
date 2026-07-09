<?php

namespace App\Http\Controllers;

use App\Models\TextileBahan;
use App\Models\TextileHarga;
use Illuminate\Http\Request;

class TextileHargaController extends Controller
{
    public function index()
    {
        $bahans = TextileBahan::where('aktif', true)->get();

        $hargas = TextileHarga::with('bahan')
            ->latest()
            ->get();

        return view(
            'head-produksi.master-textile-harga',
            compact('bahans', 'hargas')
        );
    }

    public function store(Request $request)
    {
        TextileHarga::create([
            'textile_bahan_id' => $request->textile_bahan_id,
            'luas_min' => $request->luas_min,
            'luas_max' => $request->luas_max,
            'harga' => $request->harga,
            'aktif' => true,
        ]);

        return back();
    }

    public function update(Request $request, $id)
    {
        $harga = TextileHarga::findOrFail($id);

        $harga->update([
            'textile_bahan_id' => $request->textile_bahan_id,
            'luas_min' => $request->luas_min,
            'luas_max' => $request->luas_max,
            'harga' => $request->harga,
        ]);

        return back();
    }

    public function toggle($id)
    {
        $harga = TextileHarga::findOrFail($id);

        $harga->update([
            'aktif' => ! $harga->aktif,
        ]);

        return back();
    }

    public function destroy($id)
    {
        TextileHarga::destroy($id);

        return back();
    }
}
