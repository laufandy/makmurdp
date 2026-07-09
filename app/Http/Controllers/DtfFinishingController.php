<?php

namespace App\Http\Controllers;

use App\Models\DtfFinishing;
use Illuminate\Http\Request;

class DtfFinishingController extends Controller
{
    public function index()
    {
        $finishings = DtfFinishing::latest()->get();

        return view(
            'head-produksi.master-dtf-finishing',
            compact('finishings')
        );
    }

    public function store(Request $request)
    {
        DtfFinishing::create([
            'nama_finishing' => $request->nama_finishing,
            'aktif' => true,
        ]);

        return back();
    }

    public function update(Request $request, $id)
    {
        $finishing = DtfFinishing::findOrFail($id);

        $finishing->update([
            'nama_finishing' => $request->nama_finishing,
        ]);

        return back();
    }

    public function toggle($id)
    {
        $finishing = DtfFinishing::findOrFail($id);

        $finishing->update([
            'aktif' => ! $finishing->aktif,
        ]);

        return back();
    }

    public function destroy($id)
    {
        DtfFinishing::destroy($id);

        return back();
    }
}
