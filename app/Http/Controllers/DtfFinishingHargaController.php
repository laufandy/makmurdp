<?php

namespace App\Http\Controllers;

use App\Models\DtfFinishing;
use App\Models\DtfFinishingHarga;
use Illuminate\Http\Request;

class DtfFinishingHargaController extends Controller
{
    public function index()
    {
        $finishings = DtfFinishing::orderBy('nama_finishing')->get();

        $hargas = DtfFinishingHarga::with('finishing')
            ->latest()
            ->get();

        return view(
            'head-produksi.master-dtf-finishing-harga',
            compact('finishings', 'hargas')
        );
    }

    public function store(Request $request)
    {
        $request->validate([
            'dtf_finishing_id' => 'required',
            'luas_min' => 'required|integer',
            'luas_max' => 'required|integer',
            'harga' => 'required|integer|min:0',
        ]);

        DtfFinishingHarga::create([
            'dtf_finishing_id' => $request->dtf_finishing_id,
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

        $harga = DtfFinishingHarga::findOrFail($id);

        $harga->update([
            'dtf_finishing_id' => $request->dtf_finishing_id,
            'luas_min' => $request->luas_min,
            'luas_max' => $request->luas_max,
            'harga' => $request->harga,
        ]);

        return back();
    }

    public function toggle($id)
    {
        $harga = DtfFinishingHarga::findOrFail($id);

        $harga->update([
            'aktif' => ! $harga->aktif,
        ]);

        return back();
    }

    public function destroy($id)
    {
        DtfFinishingHarga::destroy($id);

        return back();
    }
}
