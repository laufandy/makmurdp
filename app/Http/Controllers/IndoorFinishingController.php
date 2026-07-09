<?php

namespace App\Http\Controllers;

use App\Models\IndoorFinishing;
use Illuminate\Http\Request;

class IndoorFinishingController extends Controller
{
    public function index()
    {
        $finishings = IndoorFinishing::latest()->get();

        return view(
            'head-produksi.master-indoor-finishing',
            compact('finishings')
        );
    }

    public function store(Request $request)
    {
        IndoorFinishing::create([
            'nama_finishing' => $request->nama_finishing,
            'aktif' => true,
        ]);

        return back();
    }

    public function update(Request $request, $id)
    {
        $finishing = IndoorFinishing::findOrFail($id);

        $finishing->update([
            'nama_finishing' => $request->nama_finishing,
        ]);

        return back();
    }

    public function toggle($id)
    {
        $finishing = IndoorFinishing::findOrFail($id);

        $finishing->update([
            'aktif' => ! $finishing->aktif,
        ]);

        return back();
    }

    public function destroy($id)
    {
        IndoorFinishing::destroy($id);

        return back();
    }
}
