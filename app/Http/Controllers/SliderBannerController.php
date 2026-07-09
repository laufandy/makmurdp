<?php

namespace App\Http\Controllers;

use App\Models\SliderBanner;
use Illuminate\Http\Request;

class SliderBannerController extends Controller
{
    public function index()
    {
        $sliders = SliderBanner::orderBy('urutan')->get();

        return view(
            'head-produksi.master-slider-banner',
            compact('sliders')
        );
    }

    public function create()
    {
        return view('head-produksi.tambah-slider-banner');
    }

    public function store(Request $request)
    {
        $gambar = null;

        if ($request->hasFile('gambar')) {
            $gambar = $request
                ->file('gambar')
                ->store('slider-banner', 'public');
        }

        SliderBanner::create([
            'judul' => $request->judul,
            'gambar' => $gambar,
            'aktif' => true,
            'urutan' => $request->urutan,
        ]);

        return redirect('/master-slider-banner');
    }

    public function edit($id)
    {
        $slider = SliderBanner::findOrFail($id);

        return view(
            'head-produksi.edit-slider-banner',
            compact('slider')
        );
    }

    public function update(Request $request, $id)
    {
        $slider = SliderBanner::findOrFail($id);

        if ($request->hasFile('gambar')) {
            $slider->gambar = $request
                ->file('gambar')
                ->store('slider-banner', 'public');
        }

        $slider->judul = $request->judul;
        $slider->urutan = $request->urutan;
        $slider->save();

        return redirect('/master-slider-banner');
    }

    public function destroy($id)
    {
        SliderBanner::destroy($id);

        return redirect('/master-slider-banner');
    }
}
