<?php

namespace App\Http\Controllers;

use App\Models\TextileFinishing;
use App\Models\TextileFinishingHarga;
use Illuminate\Http\Request;

class TextileFinishingHargaController extends Controller
{
    public function index()
    {
        $finishings = TextileFinishing::orderBy('nama_finishing')->get();

        $hargas = TextileFinishingHarga::with('finishing')
            ->latest()
            ->get();

        return view(
            'head-produksi.master-textile-finishing-harga',
            compact('finishings', 'hargas')
        );
    }

    public function store(Request $request)
    {
        $request->validate([
            'textile_finishing_id' => 'required',
            'luas_min' => 'required|integer',
            'luas_max' => 'required|integer',
            'harga' => 'required|integer|min:0',
        ]);

        TextileFinishingHarga::create([
            'textile_finishing_id' => $request->textile_finishing_id,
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

        $harga = TextileFinishingHarga::findOrFail($id);

        $harga->update([
            'textile_finishing_id' => $request->textile_finishing_id,
            'luas_min' => $request->luas_min,
            'luas_max' => $request->luas_max,
            'harga' => $request->harga,
        ]);

        return back();
    }

    public function toggle($id)
    {
        $harga = TextileFinishingHarga::findOrFail($id);

        $harga->update([
            'aktif' => ! $harga->aktif,
        ]);

        return back();
    }

    public function destroy($id)
    {
        TextileFinishingHarga::destroy($id);

        return back();
    }
}
