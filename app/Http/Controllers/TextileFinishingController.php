<?php

namespace App\Http\Controllers;

use App\Models\TextileFinishing;
use Illuminate\Http\Request;

class TextileFinishingController extends Controller
{
    public function index()
    {
        $finishings = TextileFinishing::latest()->get();

        return view(
            'head-produksi.master-textile-finishing',
            compact('finishings')
        );
    }

    public function store(Request $request)
    {
        TextileFinishing::create([
            'nama_finishing' => $request->nama_finishing,
            'aktif' => true,
        ]);

        return back();
    }

    public function update(Request $request, $id)
    {
        $finishing = TextileFinishing::findOrFail($id);

        $finishing->update([
            'nama_finishing' => $request->nama_finishing,
        ]);

        return back();
    }

    public function toggle($id)
    {
        $finishing = TextileFinishing::findOrFail($id);

        $finishing->update([
            'aktif' => ! $finishing->aktif,
        ]);

        return back();
    }

    public function destroy($id)
    {
        TextileFinishing::destroy($id);

        return back();
    }
}
