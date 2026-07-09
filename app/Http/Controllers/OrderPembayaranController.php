<?php

namespace App\Http\Controllers;

use App\Models\Pesanan;
use App\Models\RekeningBank;
use App\Services\OrderStatusService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class OrderPembayaranController extends Controller
{
    public function __construct(
        protected OrderStatusService $orderStatus
    ) {}

    public function form(string $kode)
    {
        $pesanan = Pesanan::where('kode_unik', $kode)
            ->where('customer_id', session('customer_id'))
            ->where('status', Pesanan::STATUS_MENUNGGU_PEMBAYARAN)
            ->firstOrFail();

        $rekenings = RekeningBank::where('aktif', true)->orderBy('urutan')->get();

        return view('customer.bayar', compact('pesanan', 'rekenings'));
    }

    public function submit(Request $request, string $kode)
    {
        $pesanan = Pesanan::where('kode_unik', $kode)
            ->where('customer_id', session('customer_id'))
            ->where('status', Pesanan::STATUS_MENUNGGU_PEMBAYARAN)
            ->firstOrFail();

        $rules = [
            'jenis_pembayaran' => 'required|in:DP,Lunas,Bayar Saat Ambil',
        ];

        if (in_array($request->jenis_pembayaran, ['DP', 'Lunas'], true)) {
            $rules['bukti_transfer'] = 'required|image|max:10240';
        } else {
            $rules['bukti_transfer'] = 'nullable|image|max:10240';
        }

        $request->validate($rules);

        $buktiPath = $pesanan->bukti_transfer_path;

        if ($request->hasFile('bukti_transfer')) {
            if ($buktiPath) {
                Storage::disk('public')->delete($buktiPath);
            }
            $buktiPath = $request->file('bukti_transfer')->store('bukti-transfer', 'public');
        }

        $statusPembayaran = match ($request->jenis_pembayaran) {
            'DP' => 'DP',
            'Lunas' => 'Lunas',
            default => 'Bayar Saat Ambil',
        };

        $pesanan->update([
            'jenis_pembayaran' => $request->jenis_pembayaran,
            'status_pembayaran' => $statusPembayaran,
            'bukti_transfer_path' => $buktiPath,
        ]);

        $this->orderStatus->ubahStatus(
            $pesanan,
            Pesanan::STATUS_REVIEW_KASIR,
            'Pelanggan mengirim pembayaran: '.$request->jenis_pembayaran
        );

        return redirect()->route('pesanan.detail', $kode)->with('success', 'Bukti pembayaran terkirim, menunggu verifikasi kasir.');
    }
}
