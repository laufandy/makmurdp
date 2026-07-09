<?php

namespace App\Http\Controllers;

use App\Models\A3Harga;
use App\Models\A3Bahan;
use Illuminate\Http\Request;

class A3HargaController extends Controller
{
    public function index()
    {
        $bahans =
            A3Bahan::where(
                'aktif',
                true
            )->get();

        $hargas =
            A3Harga::with('bahan')
                ->latest()
                ->get();

        return view(
            'head-produksi.master-a3-harga',
            compact(
                'bahans',
                'hargas'
            )
        );
    }

    public function store(Request $request)
    {
        A3Harga::create([

            'a3_bahan_id' =>
                $request->a3_bahan_id,

            'sisi' =>
                $request->sisi,

            'qty_min' =>
                $request->qty_min,

            'qty_max' =>
                $request->qty_max,

            'harga' =>
                $request->harga,

            'aktif' => true,

        ]);

        return back();
    }

    public function update(
    Request $request,
    $id
)
{
    $harga =
        A3Harga::findOrFail($id);

    $harga->update([

        'a3_bahan_id' =>
            $request->a3_bahan_id,

        'sisi' =>
            $request->sisi,

        'qty_min' =>
            $request->qty_min,

        'qty_max' =>
            $request->qty_max,

        'harga' =>
            $request->harga,

    ]);

    return back();
}

public function toggle($id)
{
    $harga =
        A3Harga::findOrFail($id);

    $harga->update([

        'aktif' =>
            !$harga->aktif

    ]);

    return back();
}

    public function destroy($id)
    {
        A3Harga::destroy($id);

        return back();
    }
}