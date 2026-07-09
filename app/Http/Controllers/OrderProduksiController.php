<?php

namespace App\Http\Controllers;

use App\Models\DetailPesanan;
use App\Models\Pesanan;
use App\Services\OrderStatusService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OrderProduksiController extends Controller
{
    public function __construct(
        protected OrderStatusService $orderStatus
    ) {}

    public function index()
    {
        $divisi = Auth::user()->divisi;

        $pesanans = Pesanan::where('status', Pesanan::STATUS_PRODUKSI)
            ->where(function ($q) use ($divisi) {
                $q->where('divisi_aktif', $divisi)
                    ->orWhereHas('detailPesanans', function ($q2) use ($divisi) {
                        $q2->where('divisi_tugas', $divisi)
                            ->where('dalam_maintenance', false)
                            ->where('status_produksi', '!=', DetailPesanan::STATUS_SELESAI_FINISHING);
                    });
            })
            ->latest()
            ->get();

        return view('order.produksi.index', compact('pesanans', 'divisi'));
    }

    public function detail(int $id)
    {
        $divisi = Auth::user()->divisi;
        $pesanan = Pesanan::with(['detailPesanans.lampirans', 'statusHistories'])->findOrFail($id);

        return view('order.produksi.detail', compact('pesanan', 'divisi'));
    }

    public function updateItem(Request $request, int $pesananId, int $itemId)
    {
        $divisi = Auth::user()->divisi;
        $pesanan = Pesanan::findOrFail($pesananId);
        $detail = DetailPesanan::where('pesanan_id', $pesananId)->findOrFail($itemId);

        if ($detail->divisi_tugas !== $divisi) {
            return back()->with('error', 'Item ini bukan tugas divisi Anda.');
        }

        if ($detail->dalamMaintenance()) {
            return back()->with('error', 'Item sedang dalam maintenance. Hubungi Head Produksi.');
        }

        $opsiStatus = config('produksi.status_produksi_opsi.'.$divisi)
            ?? [
                DetailPesanan::STATUS_PROSES,
                DetailPesanan::STATUS_SELESAI_PRODUKSI,
                DetailPesanan::STATUS_SELESAI_FINISHING,
            ];

        $request->validate([
            'status_produksi' => 'required|in:'.implode(',', $opsiStatus),
            'keterangan_produksi' => 'nullable|string',
        ]);

        $detail->update([
            'status_produksi' => $request->status_produksi,
            'keterangan_produksi' => $request->keterangan_produksi,
        ]);

        if ($request->status_produksi === DetailPesanan::STATUS_SELESAI_PRODUKSI) {
            $this->orderStatus->handoffBannerKeFinishing($detail);
        }

        $pesanan->load('detailPesanans');
        $this->orderStatus->cekDanSerahkanKeHeadProduksi($pesanan);

        return back()->with('success', 'Status item diperbarui.');
    }
}
