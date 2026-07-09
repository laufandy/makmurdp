<?php

namespace App\Http\Controllers;

use App\Models\DetailPenjualan;
use App\Models\PembayaranPesanan;
use App\Models\Penjualan;
use App\Models\Pesanan;
use App\Services\OrderStatusService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class OrderKasirController extends Controller
{
    public function __construct(
        protected OrderStatusService $orderStatus
    ) {}

    public function index()
    {
        $pesanans = Pesanan::where('status', Pesanan::STATUS_REVIEW_KASIR)->latest()->get();

        return view('order.kasir.index', compact('pesanans'));
    }

    public function penjualan()
    {
        $penjualans = Penjualan::with('kasir')->latest()->paginate(20);

        return view('order.kasir.penjualan', compact('penjualans'));
    }

    public function pelunasan()
    {
        $pesanans = Pesanan::antrianPelunasan();

        return view('order.kasir.pelunasan', compact('pesanans'));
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

        return view('order.kasir.ambil', compact('pesanans'));
    }

    public function detail(int $id)
    {
        $pesanan = Pesanan::with([
            'detailPesanans',
            'pembayarans' => fn ($q) => $q->with('user')->orderBy('created_at'),
            'statusHistories',
            'diambilOleh',
        ])->findOrFail($id);

        $this->otomatisLunasJikaCukup($pesanan);
        $pesanan->refresh();
        $pesanan->load([
            'detailPesanans',
            'pembayarans' => fn ($q) => $q->with('user')->orderBy('created_at'),
        ]);

        return view('order.kasir.detail', compact('pesanan'));
    }

    public function tambahPembayaran(Request $request, int $id)
    {
        $pesanan = Pesanan::with('pembayarans')->findOrFail($id);
        $modePelunasan = $pesanan->perluPelunasan();
        $statusPembayaran = $request->input('status_pembayaran_cek', $pesanan->status_pembayaran);
        $bayarSaatAmbil = $statusPembayaran === 'Bayar Saat Ambil' && ! $modePelunasan;

        $request->merge([
            'jumlah' => $request->filled('jumlah')
                ? (int) preg_replace('/\D/', '', (string) $request->input('jumlah'))
                : null,
        ]);

        $request->validate([
            'jumlah' => ($bayarSaatAmbil || $modePelunasan) ? 'nullable|integer|min:1' : 'required|integer|min:1',
            'metode' => $request->filled('jumlah') ? 'required|in:Tunai,QRIS,Transfer Bank' : 'nullable|in:Tunai,QRIS,Transfer Bank',
            'keterangan' => 'nullable|string',
        ]);

        if ($request->filled('status_pembayaran')) {
            $pesanan->update(['status_pembayaran' => $request->status_pembayaran]);
            $pesanan->refresh();
        } elseif ($request->input('action') === 'save_produksi' && $statusPembayaran !== $pesanan->status_pembayaran) {
            $pesanan->update(['status_pembayaran' => $statusPembayaran]);
            $pesanan->refresh();
        }

        $statusOtomatisLunas = false;

        if ($request->filled('jumlah')) {
            PembayaranPesanan::create([
                'pesanan_id' => $pesanan->id,
                'jumlah' => $request->jumlah,
                'metode' => $request->metode,
                'keterangan' => $request->keterangan,
                'user_id' => Auth::id(),
            ]);

            $pesanan->refresh();
            $pesanan->load('pembayarans');
            $statusOtomatisLunas = $this->otomatisLunasJikaCukup($pesanan);
        } elseif ($pesanan->pembayaranCukup()) {
            $pesanan->load('pembayarans');
            $statusOtomatisLunas = $this->otomatisLunasJikaCukup($pesanan);
        }

        $pesanLunas = $statusOtomatisLunas ? ' Status pembayaran otomatis menjadi Lunas.' : '';
        $pesanSiapAmbil = '';
        if ($statusOtomatisLunas && $pesanan->fresh()->status === Pesanan::STATUS_ORDER_SELESAI) {
            $pesanSiapAmbil = ' Order masuk antrian pengambilan.';
        }

        if ($modePelunasan) {
            if (! $request->filled('jumlah') && $request->input('action') !== 'update_status') {
                return back()->with('error', 'Jumlah pembayaran wajib diisi.');
            }

            return back()->with('success', 'Pembayaran pelunasan dicatat.'.$pesanLunas.$pesanSiapAmbil);
        }

        if ($request->input('action') === 'save_produksi') {
            $pesanan->refresh();
            $pesanan->load('detailPesanans');

            if ($pesanan->status !== Pesanan::STATUS_REVIEW_KASIR) {
                return back()->with('error', 'Pesanan tidak dalam status Review Kasir.');
            }

            $this->prosesTeruskanProduksi($pesanan);

            $pesan = $bayarSaatAmbil && ! $request->filled('jumlah')
                ? 'Order diteruskan ke produksi (bayar saat ambil).'
                : 'Pembayaran dicatat dan order diteruskan ke produksi.'.$pesanLunas.$pesanSiapAmbil;

            return redirect()->route('order.kasir.index')->with('success', $pesan);
        }

        if (! $request->filled('jumlah')) {
            return back()->with('error', 'Jumlah pembayaran wajib diisi untuk status ini.');
        }

        return back()->with('success', 'Pembayaran dicatat.'.$pesanLunas.$pesanSiapAmbil);
    }

    public function updateStatusPembayaran(Request $request, int $id)
    {
        $pesanan = Pesanan::findOrFail($id);
        $modePelunasan = $pesanan->perluPelunasan();

        $request->validate([
            'status_pembayaran' => 'required|in:Belum Lunas,DP,Lunas,Bayar Saat Ambil',
        ]);

        $pesanan->update(['status_pembayaran' => $request->status_pembayaran]);
        $pesanan->load('pembayarans');
        $statusOtomatisLunas = $this->otomatisLunasJikaCukup($pesanan);
        $pesanLunas = $statusOtomatisLunas ? ' Status pembayaran otomatis disesuaikan menjadi Lunas.' : '';
        $pesanSiapAmbil = ($statusOtomatisLunas && $pesanan->fresh()->status === Pesanan::STATUS_ORDER_SELESAI)
            ? ' Order masuk antrian pengambilan.'
            : '';

        if ($modePelunasan) {
            return back()->with('success', 'Status pembayaran diperbarui.'.$pesanLunas.$pesanSiapAmbil);
        }

        if ($request->input('action') === 'update_produksi') {
            $pesanan->load('detailPesanans');

            if ($pesanan->status !== Pesanan::STATUS_REVIEW_KASIR) {
                return back()->with('error', 'Pesanan tidak dalam status Review Kasir.');
            }

            $this->prosesTeruskanProduksi($pesanan);

            return redirect()->route('order.kasir.index')->with('success', 'Status diperbarui dan order diteruskan ke produksi.'.$pesanLunas.$pesanSiapAmbil);
        }

        return back()->with('success', 'Status pembayaran diperbarui.'.$pesanLunas.$pesanSiapAmbil);
    }

    public function teruskanProduksi(int $id)
    {
        $pesanan = Pesanan::with('detailPesanans')->findOrFail($id);

        if ($pesanan->status !== Pesanan::STATUS_REVIEW_KASIR) {
            return back()->with('error', 'Pesanan tidak dalam status Review Kasir.');
        }

        $this->prosesTeruskanProduksi($pesanan);

        return redirect()->route('order.kasir.index')->with('success', 'Order diteruskan ke produksi.');
    }

    public function selesaiPelunasan(Request $request, int $id)
    {
        $pesanan = Pesanan::with('pembayarans')->findOrFail($id);

        if (! $pesanan->perluPelunasan()) {
            return back()->with('error', 'Pesanan tidak memerlukan pelunasan.');
        }

        $request->validate([
            'status_pembayaran' => 'required|in:Lunas',
        ]);

        $pesanan->update(['status_pembayaran' => 'Lunas']);
        $pesanan->refresh();
        $pesanan->load('pembayarans');

        if (! $pesanan->siapDilunasi()) {
            return back()->with('error', 'Total pembayaran belum mencukupi. Pastikan total bayar ≥ total harga order.');
        }

        try {
            if ($pesanan->status === Pesanan::STATUS_PELUNASAN_ORDER) {
                $this->orderStatus->selesaikanPelunasan($pesanan);
            }
        } catch (\InvalidArgumentException $e) {
            return back()->with('error', $e->getMessage());
        }

        return redirect()->route('order.kasir.pelunasan')->with('success', 'Pelunasan berhasil. Order siap diambil pelanggan.');
    }

    public function markDiambil(int $id)
    {
        $pesanan = Pesanan::with('pembayarans')->findOrFail($id);

        try {
            $this->orderStatus->tandaiDiambil($pesanan, Auth::id());
        } catch (\InvalidArgumentException $e) {
            return back()->with('error', $e->getMessage());
        }

        return redirect()->route('order.kasir.ambil')->with('success', 'Order ditandai sudah diambil pada '.now()->format('d/m/Y H:i').'.');
    }

    protected function otomatisLunasJikaCukup(Pesanan $pesanan): bool
    {
        $pesanan->loadMissing('pembayarans');
        $berubah = false;

        if ($pesanan->status_pembayaran !== 'Lunas' && $pesanan->pembayaranCukup()) {
            $pesanan->update(['status_pembayaran' => 'Lunas']);

            if ($pesanan->penjualan) {
                $pesanan->penjualan->update(['status_pembayaran' => 'Lunas']);
            }

            $pesanan->refresh();
            $berubah = true;
        }

        if ($pesanan->status === Pesanan::STATUS_PELUNASAN_ORDER && $pesanan->siapDilunasi()) {
            $this->orderStatus->selesaikanPelunasan($pesanan);
            $berubah = true;
        }

        return $berubah;
    }

    protected function prosesTeruskanProduksi(Pesanan $pesanan): void
    {
        DB::transaction(function () use ($pesanan) {
            foreach ($pesanan->detailPesanans as $detail) {
                if (! $detail->divisi_tugas) {
                    $detail->update([
                        'divisi_tugas' => $this->orderStatus->tentukanDivisiTugas($detail),
                    ]);
                }
            }

            $divisiAwal = $this->orderStatus->divisiAwalProduksi($pesanan);

            $pesanan->update([
                'status' => Pesanan::STATUS_PRODUKSI,
                'divisi_aktif' => $divisiAwal,
            ]);

            $this->orderStatus->log(
                $pesanan,
                Pesanan::STATUS_PRODUKSI,
                Pesanan::STATUS_REVIEW_KASIR,
                $divisiAwal,
                'Diteruskan ke produksi oleh kasir'
            );

            if (! $pesanan->penjualan) {
                $penjualan = Penjualan::create([
                    'pesanan_id' => $pesanan->id,
                    'kode_unik' => $pesanan->kode_unik,
                    'customer_nama' => $pesanan->nama_customer,
                    'total' => $pesanan->total_harga,
                    'jenis_pembayaran' => $pesanan->jenis_pembayaran,
                    'status_pembayaran' => $pesanan->status_pembayaran,
                    'kasir_id' => Auth::id(),
                ]);

                foreach ($pesanan->detailPesanans as $detail) {
                    DetailPenjualan::create([
                        'penjualan_id' => $penjualan->id,
                        'nama_item' => $detail->namaTampilan(),
                        'qty' => $detail->qty,
                        'harga' => $detail->harga,
                        'jenis_produksi' => $detail->jenis_produksi,
                    ]);
                }
            }
        });
    }
}
