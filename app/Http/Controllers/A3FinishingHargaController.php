<?php

namespace App\Http\Controllers;

use App\Models\A3Finishing;
use App\Models\A3FinishingHarga;
use Illuminate\Http\Request;

class A3FinishingHargaController extends Controller
{
    public function index()
    {
        $finishings =
            A3Finishing::orderBy(
                'nama_finishing'
            )->get();

        $hargas =
            A3FinishingHarga::with(
                'finishing'
            )
            ->latest()
            ->get();

        return view(
            'head-produksi.master-a3-finishing-harga',
            compact(
                'finishings',
                'hargas'
            )
        );
    }

    public function store(Request $request)
    {
        $request->validate([

            'a3_finishing_id' => 'required',

            'qty_min' => 'required|integer',

            'qty_max' => 'required|integer',

            'harga' => 'required|integer',

        ]);

        A3FinishingHarga::create([

            'a3_finishing_id' =>
                $request->a3_finishing_id,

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
            A3FinishingHarga::findOrFail(
                $id
            );

        $harga->update([

            'a3_finishing_id' =>
                $request->a3_finishing_id,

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
            A3FinishingHarga::findOrFail(
                $id
            );

        $harga->update([

            'aktif' =>
                !$harga->aktif

        ]);

        return back();
    }

    public function destroy($id)
    {
        A3FinishingHarga::destroy(
            $id
        );

        return back();
    }
}