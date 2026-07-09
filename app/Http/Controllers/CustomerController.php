<?php

namespace App\Http\Controllers;

use App\Models\Pesanan;
use App\Models\Customer;
use App\Models\KeranjangLampiran;
use App\Services\CheckoutService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class CustomerController extends Controller
{
    public function __construct(
        protected CheckoutService $checkoutService
    ) {}

    public function register(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'nomor_hp' => 'required|unique:customers',
            'email' => 'required|email|unique:customers',
            'password' => 'required|min:6',
            'password_confirmation' => 'required|same:password',
        ]);

        Customer::create([
            'nama' => $request->nama,
            'nomor_hp' => $request->nomor_hp,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        return redirect('/login-user')
            ->with('success', 'Pendaftaran berhasil, silakan login.');
    }

    public function login(Request $request)
    {
        $request->validate([
            'nomor_hp' => 'required',
            'password' => 'required',
        ]);

        $customer = Customer::where('nomor_hp', $request->nomor_hp)->first();

        if (! $customer || ! Hash::check($request->password, $customer->password)) {
            return back()->with('error', 'Nomor HP atau Password salah.');
        }

        session([
            'customer_id' => $customer->id,
            'customer_nama' => $customer->nama,
            'customer_hp' => $customer->nomor_hp,
            'customer_email' => $customer->email,
        ]);

        return redirect('/');
    }

    public function logout()
    {
        session()->forget([
            'customer_id',
            'customer_nama',
            'customer_hp',
            'customer_email',
        ]);

        return redirect('/');
    }

    public function resetPasswordForm()
    {
        $adminWhatsapp = config('toko.admin_whatsapp');
        $adminDisplay = config('toko.admin_whatsapp_display');

        $pesanWa = 'Halo admin, saya ingin reset password akun MakmurCust.';

        if (session('customer_id')) {
            $pesanWa .= ' Nama: '.session('customer_nama').', No HP: '.session('customer_hp');
        }

        $waUrl = 'https://wa.me/'.$adminWhatsapp.'?text='.urlencode($pesanWa);

        return view('customer.reset-password', compact('adminDisplay', 'waUrl'));
    }

    public function keranjang()
    {
        $items = session('keranjang_items', []);
        $itemIds = collect($items)->pluck('id')->filter()->all();

        $lampiranByItem = KeranjangLampiran::whereIn('keranjang_item_id', $itemIds)
            ->get()
            ->groupBy('keranjang_item_id');

        return view('keranjang.index', compact('items', 'lampiranByItem'));
    }

    public function tambahKeranjang(Request $request)
    {
        return redirect('/pesan/paket/'.$request->produk_id);
    }

    public function hapusKeranjang(Request $request)
    {
        $request->validate(['item_id' => 'required|string']);

        $items = session('keranjang_items', []);
        $items = array_values(array_filter($items, fn ($item) => ($item['id'] ?? '') !== $request->item_id));

        KeranjangLampiran::hapusUntukItem($request->item_id);
        session(['keranjang_items' => $items]);

        return back();
    }

    public function checkout(Request $request)
    {
        if (! session('customer_id')) {
            return redirect('/login-user')->with('error', 'Silakan login untuk checkout.');
        }

        $items = session('keranjang_items', []);

        if (empty($items)) {
            return back()->with('error', 'Keranjang kosong.');
        }

        $pesanan = $this->checkoutService->proses(
            $items,
            (int) session('customer_id'),
            session('customer_nama'),
            session('customer_hp')
        );

        session()->forget(['keranjang_items', 'keranjang']);

        return redirect()->route('checkout.sukses', $pesanan->kode_unik);
    }

    public function checkoutSukses(string $kode)
    {
        $pesanan = Pesanan::where('kode_unik', $kode)->firstOrFail();

        return view('customer.checkout-sukses', compact('pesanan'));
    }

    public function pesananSaya()
    {
        if (! session('customer_id')) {
            return redirect('/login-user');
        }

        $pesanans = Pesanan::where('customer_id', session('customer_id'))
            ->latest()
            ->get();

        return view('customer.pesanan', compact('pesanans'));
    }

    public function detailPesanan(string $kode)
    {
        $pesanan = Pesanan::with([
            'detailPesanans.lampirans',
            'statusHistories',
            'pembayarans' => fn ($q) => $q->orderBy('created_at'),
        ])
            ->where('kode_unik', $kode)
            ->firstOrFail();

        if (session('customer_id') && $pesanan->customer_id !== (int) session('customer_id')) {
            abort(403);
        }

        return view('customer.detail-pesanan', compact('pesanan'));
    }

    public function customerEdit(string $kode)
    {
        $pesanan = Pesanan::with('detailPesanans')
            ->where('kode_unik', $kode)
            ->where('customer_id', session('customer_id'))
            ->where('status', Pesanan::STATUS_REVIEW_ADMIN)
            ->firstOrFail();

        return view('customer.edit-pesanan', compact('pesanan'));
    }

    public function customerUpdate(Request $request, string $kode)
    {
        $pesanan = Pesanan::with('detailPesanans')
            ->where('kode_unik', $kode)
            ->where('customer_id', session('customer_id'))
            ->where('status', Pesanan::STATUS_REVIEW_ADMIN)
            ->firstOrFail();

        $request->validate([
            'items' => 'required|array',
            'items.*.id' => 'required|integer',
            'items.*.keterangan' => 'nullable|string|max:1000',
        ]);

        foreach ($request->items as $itemData) {
            $detail = $pesanan->detailPesanans->firstWhere('id', $itemData['id']);
            if ($detail) {
                $detail->update(['keterangan' => $itemData['keterangan'] ?? null]);
            }
        }

        return redirect()->route('pesanan.detail', $kode)->with('success', 'Perubahan disimpan.');
    }

    public function lacakForm()
    {
        if (Auth::check()) {
            return redirect()->route('order.lacak.form');
        }

        return view('customer.lacak-form');
    }

    public function lacakCari(Request $request)
    {
        $request->validate([
            'kode' => 'required|string|max:10',
        ]);

        $kode = strtoupper(trim($request->kode));

        if (Auth::check()) {
            if (! Pesanan::where('kode_unik', $kode)->exists()) {
                return redirect()->route('order.lacak.form')
                    ->with('error', 'Kode unik tidak ditemukan. Periksa kembali kode Anda.')
                    ->withInput();
            }

            return redirect()->route('order.lacak', $kode);
        }

        if (! Pesanan::where('kode_unik', $kode)->exists()) {
            return back()
                ->with('error', 'Kode unik tidak ditemukan. Periksa kembali kode Anda.')
                ->withInput();
        }

        return redirect()->route('lacak', $kode);
    }

    public function lacak(string $kode)
    {
        if (Auth::check()) {
            return redirect()->route('order.lacak', strtoupper(trim($kode)));
        }

        $kode = strtoupper(trim($kode));

        $pesanan = Pesanan::with([
            'detailPesanans.lampirans',
            'statusHistories',
            'pembayarans' => fn ($q) => $q->orderBy('created_at'),
        ])
            ->where('kode_unik', $kode)
            ->firstOrFail();

        return view('customer.lacak', compact('pesanan'));
    }
}
