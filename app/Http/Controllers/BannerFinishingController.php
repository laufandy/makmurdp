<?php

namespace App\Http\Controllers;

use App\Models\BannerFinishing;
use Illuminate\Http\Request;

class BannerFinishingController extends Controller
{
    public function index()
    {
        $finishings = BannerFinishing::latest()->get();

        return view(
            'head-produksi.master-banner-finishing',
            compact('finishings')
        );
    }

    public function store(Request $request)
    {
        BannerFinishing::create([
            'nama_finishing' => $request->nama_finishing,
            'aktif' => true,
        ]);

        return back();
    }

    public function update(Request $request, $id)
    {
        $finishing = BannerFinishing::findOrFail($id);

        $finishing->update([
            'nama_finishing' => $request->nama_finishing,
        ]);

        return back();
    }

    public function toggle($id)
    {
        $finishing = BannerFinishing::findOrFail($id);

        $finishing->update([
            'aktif' => ! $finishing->aktif,
        ]);

        return back();
    }

    public function destroy($id)
    {
        BannerFinishing::destroy($id);

        return back();
    }
}
