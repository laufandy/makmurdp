<?php

namespace App\Http\Controllers;

use App\Services\ResetPenjualanService;
use Illuminate\Http\Request;

class ConfigTokoController extends Controller
{
    public function __construct(
        protected ResetPenjualanService $resetPenjualan
    ) {}

    public function index()
    {
        $ringkasan = $this->resetPenjualan->ringkasan();

        return view('head-produksi.config-toko', compact('ringkasan'));
    }

    public function resetPenjualan(Request $request)
    {
        $request->validate([
            'konfirmasi' => 'required|in:RESET',
        ], [
            'konfirmasi.in' => 'Ketik RESET untuk mengonfirmasi.',
        ]);

        $dihapus = $this->resetPenjualan->resetSemua();

        return redirect()
            ->route('config-toko.index')
            ->with(
                'success',
                "Reset berhasil. {$dihapus['pesanan']} pesanan dan {$dihapus['penjualan']} penjualan dihapus."
            );
    }
}
