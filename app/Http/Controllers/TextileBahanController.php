<?php

namespace App\Http\Controllers;

use App\Models\TextileBahan;
use Illuminate\Http\Request;

class TextileBahanController extends Controller
{
    public function index()
    {
        $bahans = TextileBahan::latest()->get();

        return view(
            'head-produksi.master-textile-bahan',
            compact('bahans')
        );
    }

    public function store(Request $request)
    {
        TextileBahan::create([
            'nama_bahan' => $request->nama_bahan,
            'aktif' => true,
        ]);

        return back();
    }

    public function update(Request $request, $id)
    {
        $bahan = TextileBahan::findOrFail($id);

        $bahan->update([
            'nama_bahan' => $request->nama_bahan,
        ]);

        return back();
    }

    public function toggle($id)
    {
        $bahan = TextileBahan::findOrFail($id);

        $bahan->update([
            'aktif' => ! $bahan->aktif,
        ]);

        return back();
    }

    public function destroy($id)
    {
        TextileBahan::destroy($id);

        return back();
    }
}
