<?php

namespace App\Http\Controllers;

use App\Models\A3Bahan;
use Illuminate\Http\Request;

class A3BahanController extends Controller
{
    public function index()
    {
        $bahans =
            A3Bahan::latest()->get();

        return view(
            'head-produksi.master-a3-bahan',
            compact('bahans')
        );
    }

    public function store(Request $request)
    {
        A3Bahan::create([

            'nama_bahan' =>
                $request->nama_bahan,

            'aktif' => true,

        ]);

        return back();
    }

    public function update(
        Request $request,
        $id
    )
    {
        $bahan =
            A3Bahan::findOrFail($id);

        $bahan->update([

            'nama_bahan' =>
                $request->nama_bahan,

        ]);

        return back();
    }

public function toggle($id)
{
    $bahan =
        A3Bahan::findOrFail($id);

    $bahan->update([

        'aktif' =>
            !$bahan->aktif

    ]);

    return back();
}

    public function destroy($id)
    {
        A3Bahan::destroy($id);

        return back();
    }
}