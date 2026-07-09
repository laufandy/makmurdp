<?php

namespace App\Http\Controllers;

use App\Models\DetailPesanan;
use App\Models\Pesanan;
use App\Services\OrderStatusService;
use Illuminate\Http\Request;

class OrderHeadProduksiController extends Controller
{
    public function __construct(
        protected OrderStatusService $orderStatus
    ) {}

    public function qc()
    {
        $pesanans = Pesanan::reviewHeadProduksi()
            ->latest()
            ->get();

        return view('order.head.qc', compact('pesanans'));
    }

    public function qcDetail(int $id)
    {
        $pesanan = Pesanan::with(['detailPesanans.lampirans', 'statusHistories'])
            ->findOrFail($id);

        if ($pesanan->status !== Pesanan::STATUS_REVIEW_HEAD_PRODUKSI) {
            return redirect()->route('order.head.qc')
                ->with('error', 'Order tidak dalam tahap review Head Produksi.');
        }

        return view('order.head.qc-detail', compact('pesanan'));
    }

    public function produksi()
    {
        $pesanans = Pesanan::where('status', Pesanan::STATUS_PRODUKSI)
            ->with('detailPesanans')
            ->latest()
            ->get();

        return view('order.head.produksi', compact('pesanans'));
    }

    public function produksiDetail(int $id)
    {
        $pesanan = Pesanan::with(['detailPesanans.lampirans', 'statusHistories'])
            ->findOrFail($id);

        if ($pesanan->status !== Pesanan::STATUS_PRODUKSI) {
            return redirect()->route('order.head.produksi')
                ->with('error', 'Order tidak dalam tahap produksi.');
        }

        return view('order.head.produksi-detail', compact('pesanan'));
    }

    public function maintenance()
    {
        $pesanans = Pesanan::denganItemMaintenance()
            ->with(['detailPesanans' => fn ($q) => $q->where('dalam_maintenance', true)])
            ->latest()
            ->get();

        return view('order.head.maintenance', compact('pesanans'));
    }

    public function maintenanceDetail(int $id)
    {
        $pesanan = Pesanan::with(['detailPesanans.lampirans', 'statusHistories'])
            ->findOrFail($id);

        if (! $pesanan->punyaItemMaintenance()) {
            return redirect()->route('order.head.maintenance')
                ->with('error', 'Order tidak memiliki item dalam maintenance.');
        }

        return view('order.head.maintenance-detail', compact('pesanan'));
    }

    public function selesai(int $id)
    {
        $pesanan = Pesanan::with('detailPesanans')->findOrFail($id);

        if ($pesanan->status !== Pesanan::STATUS_REVIEW_HEAD_PRODUKSI) {
            return back()->with('error', 'Order tidak dalam tahap review Head Produksi.');
        }

        $this->orderStatus->selesaikanDariQc($pesanan);

        return redirect()->route('order.head.qc')->with('success', 'Order ditandai selesai.');
    }

    public function lemparUlang(Request $request, int $id)
    {
        $pesanan = Pesanan::with('detailPesanans')->findOrFail($id);
        $statusLama = $pesanan->status;

        if ($pesanan->status !== Pesanan::STATUS_REVIEW_HEAD_PRODUKSI) {
            return back()->with('error', 'Order tidak dalam tahap review Head Produksi.');
        }

        $request->validate([
            'divisi_tujuan' => 'required|string|in:'.implode(',', config('produksi.divisi_produksi')),
            'keterangan' => 'nullable|string|max:500',
        ]);

        foreach ($pesanan->detailPesanans as $detail) {
            if ($detail->divisi_tugas === $request->divisi_tujuan) {
                $detail->update(['status_produksi' => DetailPesanan::STATUS_PROSES]);
            }
        }

        $pesanan->update([
            'status' => Pesanan::STATUS_PRODUKSI,
            'divisi_aktif' => $request->divisi_tujuan,
        ]);

        $this->orderStatus->log(
            $pesanan,
            'Produksi - '.$request->divisi_tujuan,
            $statusLama,
            'Head Produksi',
            $request->keterangan ?? 'Dikembalikan ke produksi'
        );

        return redirect()->route('order.head.qc')->with('success', 'Order dikembalikan ke produksi.');
    }

    public function setMaintenance(Request $request, int $id)
    {
        $pesanan = Pesanan::with('detailPesanans')->findOrFail($id);

        if (! $pesanan->bisaAktifkanMaintenance()) {
            return back()->with('error', 'Maintenance hanya dapat diaktifkan saat order dalam Produksi atau Review Head Produksi.');
        }

        $itemIds = array_map('intval', (array) $request->input('item_ids', []));

        $request->validate([
            'item_ids' => 'required|array|min:1',
            'item_ids.*' => 'integer',
            'estimasi_selesai' => 'required|date',
            'keterangan' => 'nullable|string|max:500',
        ]);

        $validIds = $pesanan->detailPesanans->pluck('id')->all();
        $selectedIds = array_values(array_intersect($itemIds, $validIds));

        if (empty($selectedIds)) {
            return back()->with('error', 'Pilih minimal satu item pesanan yang valid.');
        }

        $pesanan->update(['estimasi_selesai' => $request->estimasi_selesai]);

        $this->orderStatus->aktifkanMaintenanceItems(
            $pesanan,
            $selectedIds,
            $request->keterangan
        );

        return redirect()
            ->route('order.head.maintenance.detail', $pesanan->id)
            ->with('success', count($selectedIds).' item dimasukkan ke maintenance. Item lain tetap dapat diproduksi.');
    }

    public function lanjutProduksiItem(int $pesananId, int $itemId)
    {
        $pesanan = Pesanan::findOrFail($pesananId);
        $detail = DetailPesanan::where('pesanan_id', $pesananId)->findOrFail($itemId);

        try {
            $this->orderStatus->lanjutProduksiItem($detail);
        } catch (\InvalidArgumentException $e) {
            return back()->with('error', $e->getMessage());
        }

        $pesanan->refresh();

        if ($pesanan->punyaItemMaintenance()) {
            return back()->with('success', 'Item dikembalikan ke antrian produksi divisi '.$detail->divisi_tugas.'.');
        }

        return redirect()
            ->route('order.head.maintenance')
            ->with('success', 'Semua item maintenance selesai. Item dikembalikan ke antrian produksi.');
    }
}
