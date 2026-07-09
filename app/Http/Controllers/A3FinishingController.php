<?php

namespace App\Http\Controllers;

use App\Models\A3Finishing;
use Illuminate\Http\Request;

class A3FinishingController extends Controller
{
    public function index()
    {
        $finishings =
            A3Finishing::latest()->get();

        return view(
            'head-produksi.master-a3-finishing',
            compact('finishings')
        );
    }

    public function store(Request $request)
    {
        A3Finishing::create([

            'nama_finishing' =>
                $request->nama_finishing,

            'aktif' => true,

        ]);

        return back();
    }

    public function update(
        Request $request,
        $id
    )
    {
        $finishing =
            A3Finishing::findOrFail($id);

        $finishing->update([

            'nama_finishing' =>
                $request->nama_finishing,

        ]);

        return back();
    }

    public function toggle($id)
    {
        $finishing =
            A3Finishing::findOrFail($id);

        $finishing->update([

            'aktif' =>
                !$finishing->aktif

        ]);

        return back();
    }

    public function destroy($id)
    {
        A3Finishing::destroy($id);

        return back();
    }
}