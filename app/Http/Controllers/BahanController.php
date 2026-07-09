<?php

namespace App\Http\Controllers;

use App\Models\Bahan;
use Illuminate\Http\Request;

class BahanController extends Controller
{
    public function index()
    {
        $bahans = Bahan::orderBy('nama_bahan')->get();

        return view(
            'head-produksi.master-bahan',
            compact('bahans')
        );
    }

    public function simpan(Request $request)
    {
        Bahan::create([
            'nama_bahan' => $request->nama_bahan,
            'satuan' => $request->satuan,
            'harga' => $request->harga,
            'keterangan' => $request->keterangan,
        ]);

        return back();
    }

    public function hapus($id)
    {
        Bahan::findOrFail($id)->delete();

        return back();
    }

    public function update(Request $request, $id)
{
    $bahan = Bahan::findOrFail($id);

    $bahan->update([
        'nama_bahan' => $request->nama_bahan,
        'satuan' => $request->satuan,
        'harga' => $request->harga,
        'keterangan' => $request->keterangan,
    ]);

    return back();
}
}