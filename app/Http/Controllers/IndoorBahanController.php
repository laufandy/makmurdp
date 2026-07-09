<?php

namespace App\Http\Controllers;

use App\Models\IndoorBahan;
use Illuminate\Http\Request;

class IndoorBahanController extends Controller
{
    public function index()
    {
        $bahans = IndoorBahan::latest()->get();

        return view(
            'head-produksi.master-indoor-bahan',
            compact('bahans')
        );
    }

    public function store(Request $request)
    {
        IndoorBahan::create([
            'nama_bahan' => $request->nama_bahan,
            'aktif' => true,
        ]);

        return back();
    }

    public function update(Request $request, $id)
    {
        $bahan = IndoorBahan::findOrFail($id);

        $bahan->update([
            'nama_bahan' => $request->nama_bahan,
        ]);

        return back();
    }

    public function toggle($id)
    {
        $bahan = IndoorBahan::findOrFail($id);

        $bahan->update([
            'aktif' => ! $bahan->aktif,
        ]);

        return back();
    }

    public function destroy($id)
    {
        IndoorBahan::destroy($id);

        return back();
    }
}
