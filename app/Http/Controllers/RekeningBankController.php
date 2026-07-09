<?php

namespace App\Http\Controllers;

use App\Models\RekeningBank;
use Illuminate\Http\Request;

class RekeningBankController extends Controller
{
    public function index()
    {
        $rekenings = RekeningBank::orderBy('urutan')->get();

        return view('order.admin.rekening', compact('rekenings'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_bank' => 'required|string|max:100',
            'nomor_rekening' => 'required|string|max:50',
            'atas_nama' => 'required|string|max:100',
            'urutan' => 'nullable|integer|min:0',
        ]);

        RekeningBank::create([
            'nama_bank' => $request->nama_bank,
            'nomor_rekening' => $request->nomor_rekening,
            'atas_nama' => $request->atas_nama,
            'aktif' => $request->boolean('aktif', true),
            'urutan' => $request->urutan ?? 0,
        ]);

        return back()->with('success', 'Rekening ditambahkan.');
    }

    public function update(Request $request, int $id)
    {
        $rekening = RekeningBank::findOrFail($id);

        $request->validate([
            'nama_bank' => 'required|string|max:100',
            'nomor_rekening' => 'required|string|max:50',
            'atas_nama' => 'required|string|max:100',
            'urutan' => 'nullable|integer|min:0',
        ]);

        $rekening->update([
            'nama_bank' => $request->nama_bank,
            'nomor_rekening' => $request->nomor_rekening,
            'atas_nama' => $request->atas_nama,
            'aktif' => $request->boolean('aktif'),
            'urutan' => $request->urutan ?? 0,
        ]);

        return back()->with('success', 'Rekening diperbarui.');
    }

    public function destroy(int $id)
    {
        RekeningBank::findOrFail($id)->delete();

        return back()->with('success', 'Rekening dihapus.');
    }
}
