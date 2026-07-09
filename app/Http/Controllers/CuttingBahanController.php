<?php

namespace App\Http\Controllers;

use App\Models\CuttingBahan;
use Illuminate\Http\Request;

class CuttingBahanController extends Controller
{
    public function index()
    {
        $bahans = CuttingBahan::latest()->get();

        return view(
            'head-produksi.master-Cutting-bahan',
            compact('bahans')
        );
    }

    public function store(Request $request)
    {
        CuttingBahan::create([
            'nama_bahan' => $request->nama_bahan,
            'aktif' => true,
        ]);

        return back();
    }

    public function update(Request $request, $id)
    {
        $bahan = CuttingBahan::findOrFail($id);

        $bahan->update([
            'nama_bahan' => $request->nama_bahan,
        ]);

        return back();
    }

    public function toggle($id)
    {
        $bahan = CuttingBahan::findOrFail($id);

        $bahan->update([
            'aktif' => ! $bahan->aktif,
        ]);

        return back();
    }

    public function destroy($id)
    {
        CuttingBahan::destroy($id);

        return back();
    }
}

