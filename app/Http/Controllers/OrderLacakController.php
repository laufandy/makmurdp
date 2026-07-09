<?php

namespace App\Http\Controllers;

use App\Models\Pesanan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OrderLacakController extends Controller
{
    public function form()
    {
        return view('order.lacak.form');
    }

    public function cari(Request $request)
    {
        $request->validate([
            'kode' => 'required|string|max:10',
        ]);

        $kode = strtoupper(trim($request->kode));

        if (! Pesanan::where('kode_unik', $kode)->exists()) {
            return back()
                ->with('error', 'Kode unik tidak ditemukan. Periksa kembali kode Anda.')
                ->withInput();
        }

        return redirect()->route('order.lacak', $kode);
    }

    public function show(string $kode)
    {
        $kode = strtoupper(trim($kode));

        $pesanan = Pesanan::with(['detailPesanans.lampirans', 'statusHistories', 'pembayarans'])
            ->where('kode_unik', $kode)
            ->firstOrFail();

        $urlKelola = $this->urlKelolaOrder($pesanan);

        return view('order.lacak.detail', compact('pesanan', 'urlKelola'));
    }

    private function urlKelolaOrder(Pesanan $pesanan): ?string
    {
        $divisi = Auth::user()?->divisi;

        return match ($divisi) {
            'Admin' => match ($pesanan->status) {
                Pesanan::STATUS_ORDER_SELESAI => route('order.admin.ambil'),
                default => route('order.admin.detail', $pesanan->id),
            },
            'Kasir' => match (true) {
                $pesanan->siapDiambil() => route('order.kasir.ambil'),
                $pesanan->perluPelunasan() => route('order.kasir.detail', $pesanan->id),
                $pesanan->status === Pesanan::STATUS_REVIEW_KASIR => route('order.kasir.detail', $pesanan->id),
                default => route('order.kasir.pelunasan'),
            },
            'Head Produksi' => match (true) {
                $pesanan->status === Pesanan::STATUS_REVIEW_HEAD_PRODUKSI => route('order.head.qc.detail', $pesanan->id),
                $pesanan->punyaItemMaintenance() => route('order.head.maintenance.detail', $pesanan->id),
                $pesanan->status === Pesanan::STATUS_PRODUKSI => route('order.head.produksi.detail', $pesanan->id),
                default => null,
            },
            default => in_array($divisi, config('produksi.divisi_produksi'), true)
                ? route('order.produksi.detail', $pesanan->id)
                : null,
        };
    }
}
