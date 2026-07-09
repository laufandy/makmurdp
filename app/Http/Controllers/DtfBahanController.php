<?php

namespace App\Http\Controllers;

use App\Models\DtfBahan;
use Illuminate\Http\Request;

class DtfBahanController extends Controller
{
    public function index()
    {
        $bahans = DtfBahan::latest()->get();

        return view(
            'head-produksi.master-dtf-bahan',
            compact('bahans')
        );
    }

    public function store(Request $request)
    {
        DtfBahan::create([
            'nama_bahan' => $request->nama_bahan,
            'aktif' => true,
        ]);

        return back();
    }

    public function update(Request $request, $id)
    {
        $bahan = DtfBahan::findOrFail($id);

        $bahan->update([
            'nama_bahan' => $request->nama_bahan,
        ]);

        return back();
    }

    public function toggle($id)
    {
        $bahan = DtfBahan::findOrFail($id);

        $bahan->update([
            'aktif' => ! $bahan->aktif,
        ]);

        return back();
    }

    public function destroy($id)
    {
        DtfBahan::destroy($id);

        return back();
    }
}
