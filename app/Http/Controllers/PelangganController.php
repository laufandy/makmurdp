<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class PelangganController extends Controller
{
    public function index(Request $request)
    {
        $cari = trim((string) $request->query('cari', ''));

        $pelanggans = Customer::query()
            ->when($cari !== '', function ($query) use ($cari) {
                $query->where(function ($q) use ($cari) {
                    $q->where('nama', 'like', "%{$cari}%")
                        ->orWhere('nomor_hp', 'like', "%{$cari}%")
                        ->orWhere('email', 'like', "%{$cari}%");
                });
            })
            ->orderBy('nama')
            ->paginate(20)
            ->withQueryString();

        return view('head-produksi.master-pelanggan', compact('pelanggans', 'cari'));
    }

    public function resetPassword(Request $request, $id)
    {
        $pelanggan = Customer::findOrFail($id);

        $passwordBaru = Str::password(8, letters: true, numbers: true, symbols: false);

        $pelanggan->update([
            'password' => Hash::make($passwordBaru),
        ]);

        $hpWa = $this->normalisasiWhatsapp($pelanggan->nomor_hp);
        $pesanWa = 'Halo '.$pelanggan->nama.', password akun MakmurCust Anda telah direset. Password baru: '.$passwordBaru.'. Silakan login dan segera ganti password.';
        $waUrl = 'https://wa.me/'.$hpWa.'?text='.urlencode($pesanWa);

        return back()->with([
            'reset_pelanggan_id' => $pelanggan->id,
            'reset_pelanggan_nama' => $pelanggan->nama,
            'reset_pelanggan_hp' => $pelanggan->nomor_hp,
            'password_baru' => $passwordBaru,
            'wa_pelanggan_url' => $waUrl,
        ]);
    }

    private function normalisasiWhatsapp(string $nomor): string
    {
        $nomor = preg_replace('/\D/', '', $nomor);

        if (str_starts_with($nomor, '0')) {
            return '62'.substr($nomor, 1);
        }

        if (str_starts_with($nomor, '8')) {
            return '62'.$nomor;
        }

        return $nomor;
    }
}
