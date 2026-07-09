<?php

namespace App\Http\Controllers;

use App\Models\PaketProduk;
use Illuminate\Http\Request;

class PaketProdukController extends Controller
{
    public function index()
    {
        $paketProduks = PaketProduk::latest()->get();

        return view(
            'head-produksi.master-paket-produk',
            compact('paketProduks')
        );
    }

    public function create()
    {
        return view(
            'head-produksi.tambah-paket-produk'
        );
    }

    public function store(Request $request)
    {
        $gambar = null;

        if ($request->hasFile('gambar')) {
            $gambar = $request
                ->file('gambar')
                ->store('produk', 'public');
        }

        PaketProduk::create([
            'kategori' => $request->kategori,
            'nama_produk' => $request->nama_produk,
            'jenis_perhitungan' => $request->jenis_perhitungan,
            'departemen_produksi' => $request->departemen_produksi ?: null,
            'harga_dasar' => $request->harga_dasar,
            'aktif' => true,
            'unggulan' => $request->has('unggulan'),
            'keterangan' => $request->keterangan,
            'gambar' => $gambar,
        ]);

        return redirect('/master-paket-produk');
    }

    public function toggle($id)
    {
        $paketProduk = PaketProduk::findOrFail($id);

        $paketProduk->aktif = ! $paketProduk->aktif;
        $paketProduk->save();

        return back();
    }

    public function edit($id)
    {
        $paketProduk = PaketProduk::findOrFail($id);

        return view(
            'head-produksi.edit-paket-produk',
            compact('paketProduk')
        );
    }

    public function update(Request $request, $id)
    {
        $paketProduk = PaketProduk::findOrFail($id);

        $data = [
            'kategori' => $request->kategori,
            'nama_produk' => $request->nama_produk,
            'jenis_perhitungan' => $request->jenis_perhitungan,
            'departemen_produksi' => $request->departemen_produksi ?: null,
            'harga_dasar' => $request->harga_dasar,
            'unggulan' => $request->has('unggulan'),
            'keterangan' => $request->keterangan,
        ];

        if ($request->hasFile('gambar')) {
            $data['gambar'] = $request
                ->file('gambar')
                ->store('produk', 'public');
        }

        $paketProduk->update($data);

        return redirect('/master-paket-produk');
    }

    public function destroy($id)
    {
        $paketProduk = PaketProduk::findOrFail($id);
        $paketProduk->delete();

        return redirect('/master-paket-produk')
            ->with('success', 'Paket produk berhasil dihapus');
    }
}
