<?php

namespace App\Http\Controllers;

use App\Models\DetailPesanan;
use App\Models\Pesanan;
use App\Services\OrderStatusService;
use Illuminate\Http\Request;
class OrderAdminController extends Controller
{
    public function __construct(
        protected OrderStatusService $orderStatus
    ) {}

    public function index()
    {
        $pesanans = Pesanan::where('status', Pesanan::STATUS_REVIEW_ADMIN)
            ->latest()
            ->get();

        return view('order.admin.index', compact('pesanans'));
    }

    public function ambil()
    {
        $pesanans = Pesanan::query()
            ->siapDiambil()
            ->with('pembayarans')
            ->latest()
            ->get()
            ->filter(fn (Pesanan $p) => $p->pembayaranCukup())
            ->values();

        return view('order.admin.ambil', compact('pesanans'));
    }

    public function semua(Request $request)
    {
        $request->validate([
            'nama' => 'nullable|string|max:100',
            'kode' => 'nullable|string|max:10',
            'nomor_hp' => 'nullable|string|max:20',
            'status' => 'nullable|string|max:50',
            'status_pembayaran' => 'nullable|string|max:50',
            'tanggal_dari' => 'nullable|date',
            'tanggal_sampai' => 'nullable|date|after_or_equal:tanggal_dari',
            'folder_cetak' => 'nullable|string|max:255',
        ]);

        $query = Pesanan::query()->latest();

        if ($request->filled('nama')) {
            $query->where('nama_customer', 'like', '%'.$request->nama.'%');
        }

        if ($request->filled('kode')) {
            $query->where('kode_unik', 'like', '%'.strtoupper(trim($request->kode)).'%');
        }

        if ($request->filled('nomor_hp')) {
            $query->where('nomor_hp', 'like', '%'.$request->nomor_hp.'%');
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('status_pembayaran')) {
            $query->where('status_pembayaran', $request->status_pembayaran);
        }

        if ($request->filled('folder_cetak')) {
            $query->where('folder_cetak', 'like', '%'.$request->folder_cetak.'%');
        }

        if ($request->filled('tanggal_dari')) {
            $query->whereDate('created_at', '>=', $request->tanggal_dari);
        }

        if ($request->filled('tanggal_sampai')) {
            $query->whereDate('created_at', '<=', $request->tanggal_sampai);
        }

        $pesanans = $query->with('dibuatOleh')->paginate(25)->withQueryString();

        $statusOrder = [
            Pesanan::STATUS_REVIEW_ADMIN,
            Pesanan::STATUS_MENUNGGU_PEMBAYARAN,
            Pesanan::STATUS_REVIEW_KASIR,
            Pesanan::STATUS_PRODUKSI,
            Pesanan::STATUS_REVIEW_HEAD_PRODUKSI,
            Pesanan::STATUS_PELUNASAN_ORDER,
            Pesanan::STATUS_ORDER_SELESAI,
            Pesanan::STATUS_MAINTENANCE,
            Pesanan::STATUS_ORDER_DIAMBIL,
        ];

        $filters = $request->only([
            'nama', 'kode', 'nomor_hp', 'status', 'status_pembayaran',
            'tanggal_dari', 'tanggal_sampai', 'folder_cetak',
        ]);

        return view('order.admin.semua', compact('pesanans', 'statusOrder', 'filters'));
    }

    public function detail(int $id)
    {
        $pesanan = Pesanan::with([
            'detailPesanans.lampirans',
            'statusHistories',
            'pembayarans' => fn ($q) => $q->with('user')->orderBy('created_at'),
            'diambilOleh',
            'dibuatOleh',
        ])->findOrFail($id);

        return view('order.admin.detail', compact('pesanan'));
    }

    public function update(Request $request, int $id)
    {
        $pesanan = Pesanan::with('detailPesanans')->findOrFail($id);

        if ($pesanan->status !== Pesanan::STATUS_REVIEW_ADMIN) {
            return back()->with('error', 'Pesanan tidak dapat diedit pada status ini.');
        }

        $request->validate([
            'estimasi_selesai' => 'nullable|date',
            'folder_cetak' => 'nullable|string|max:255',
            'keterangan_admin' => 'nullable|string',
            'items' => 'nullable|array',
            'items.*.id' => 'required|integer',
            'items.*.qty' => 'required|integer|min:1',
            'items.*.keterangan' => 'nullable|string',
        ]);

        $pesanan->update([
            'estimasi_selesai' => $request->estimasi_selesai,
            'folder_cetak' => $request->folder_cetak,
            'keterangan_admin' => $request->keterangan_admin,
        ]);

        foreach ($request->items ?? [] as $itemData) {
            $detail = $pesanan->detailPesanans->firstWhere('id', $itemData['id']);
            if ($detail) {
                $detail->update([
                    'qty' => $itemData['qty'],
                    'keterangan' => $itemData['keterangan'] ?? $detail->keterangan,
                ]);
            }
        }

        if ($request->input('action') === 'save_approve') {
            $pesanan->refresh();

            if (blank($pesanan->folder_cetak)) {
                return back()->with('error', 'Folder Cetak wajib diisi sebelum approve.');
            }

            $this->orderStatus->ubahStatus(
                $pesanan,
                Pesanan::STATUS_MENUNGGU_PEMBAYARAN,
                'Disetujui admin, menunggu pembayaran pelanggan'
            );

            return redirect()->route('order.admin.index')->with('success', 'Pesanan disimpan dan disetujui.');
        }

        return back()->with('success', 'Pesanan diperbarui.');
    }

    public function approve(Request $request, int $id)
    {
        $pesanan = Pesanan::findOrFail($id);

        $request->validate([
            'folder_cetak' => 'required|string|max:255',
            'estimasi_selesai' => 'nullable|date',
        ]);

        $pesanan->update([
            'folder_cetak' => $request->folder_cetak,
            'estimasi_selesai' => $request->estimasi_selesai ?? $pesanan->estimasi_selesai,
        ]);

        $this->orderStatus->ubahStatus(
            $pesanan,
            Pesanan::STATUS_MENUNGGU_PEMBAYARAN,
            'Disetujui admin, menunggu pembayaran pelanggan'
        );

        return redirect()->route('order.admin.index')->with('success', 'Pesanan disetujui.');
    }
}
