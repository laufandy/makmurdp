<?php

namespace App\Http\Controllers;

use App\Models\Pesanan;
use Illuminate\Support\Facades\Auth;

class CetakNotaController extends Controller
{
    public function cetak(int $id)
    {
        $pesanan = Pesanan::with(['detailPesanans', 'pembayarans', 'dibuatOleh'])->findOrFail($id);

        $namaTtd = Auth::user()?->name
            ?? $pesanan->dibuatOleh?->name
            ?? 'Makmur';

        return view('cetak.nota', compact('pesanan', 'namaTtd'));
    }

    public function cetakPelanggan(string $kode)
    {
        $kode = strtoupper(trim($kode));

        $pesanan = Pesanan::with(['detailPesanans', 'pembayarans', 'dibuatOleh'])
            ->where('kode_unik', $kode)
            ->firstOrFail();

        if (! session('customer_id')) {
            abort(403, 'Login diperlukan untuk mencetak nota.');
        }

        if ((int) $pesanan->customer_id !== (int) session('customer_id')) {
            abort(403, 'Nota ini bukan milik akun Anda.');
        }

        if (! $pesanan->bolehCetakNotaPelanggan()) {
            abort(403, 'Nota hanya dapat dicetak setelah pembayaran lunas.');
        }

        $namaTtd = $pesanan->dibuatOleh?->name ?? 'Makmur';

        return view('cetak.nota', compact('pesanan', 'namaTtd'));
    }
}
