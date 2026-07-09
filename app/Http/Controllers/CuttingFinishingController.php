<?php

namespace App\Http\Controllers;

use App\Models\CuttingFinishing;
use Illuminate\Http\Request;

class CuttingFinishingController extends Controller
{
    public function index()
    {
        $finishings = CuttingFinishing::latest()->get();

        return view(
            'head-produksi.master-Cutting-finishing',
            compact('finishings')
        );
    }

    public function store(Request $request)
    {
        CuttingFinishing::create([
            'nama_finishing' => $request->nama_finishing,
            'aktif' => true,
        ]);

        return back();
    }

    public function update(Request $request, $id)
    {
        $finishing = CuttingFinishing::findOrFail($id);

        $finishing->update([
            'nama_finishing' => $request->nama_finishing,
        ]);

        return back();
    }

    public function toggle($id)
    {
        $finishing = CuttingFinishing::findOrFail($id);

        $finishing->update([
            'aktif' => ! $finishing->aktif,
        ]);

        return back();
    }

    public function destroy($id)
    {
        CuttingFinishing::destroy($id);

        return back();
    }
}

