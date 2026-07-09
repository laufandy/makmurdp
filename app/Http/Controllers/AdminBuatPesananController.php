<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\KeranjangLampiran;
use App\Models\PaketProduk;
use App\Models\Pesanan;
use App\Rules\NomorWhatsappIndonesia;
use App\Services\CheckoutService;
use App\Services\HargaProduksiService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminBuatPesananController extends PesanController
{
    protected string $keranjangSessionKey = 'admin_keranjang_items';

    public function __construct(
        HargaProduksiService $hargaService,
        protected CheckoutService $checkoutService
    ) {
        parent::__construct($hargaService);
    }

    public function index()
    {
        $paketProduks = PaketProduk::where('aktif', true)->orderBy('nama_produk')->get();

        $customItems = [
            ['jenis' => 'a3', 'label' => 'Cetak A3', 'ikon' => 'fa-print'],
            ['jenis' => 'banner', 'label' => 'Banner', 'ikon' => 'fa-image'],
            ['jenis' => 'indoor', 'label' => 'Indoor', 'ikon' => 'fa-file-lines'],
            ['jenis' => 'textile', 'label' => 'Textile', 'ikon' => 'fa-shirt'],
            ['jenis' => 'dtf', 'label' => 'DTF', 'ikon' => 'fa-layer-group'],
            ['jenis' => 'cutting', 'label' => 'Cutting', 'ikon' => 'fa-scissors'],
        ];

        return view('order.admin.buat-pesanan.index', compact('paketProduks', 'customItems'));
    }

    public function formPaket($id)
    {
        $paket = PaketProduk::where('aktif', true)->findOrFail($id);

        return view('order.admin.buat-pesanan.paket', compact('paket'));
    }

    public function formCustom($jenis)
    {
        $jenis = strtolower($jenis);
        $this->validasiJenis($jenis);

        $data = $this->dataMasterCustom($jenis);
        $hitungHargaUrl = route('order.admin.buat-pesanan.hitung-harga');

        return view('order.admin.buat-pesanan.custom', array_merge(compact('jenis', 'hitungHargaUrl'), $data));
    }

    public function tambahCustom()
    {
        $jenisList = [
            'a3' => 'Cetak A3',
            'banner' => 'Banner',
            'indoor' => 'Indoor',
            'textile' => 'Textile',
            'dtf' => 'DTF',
            'cutting' => 'Cutting',
        ];

        return view('order.admin.buat-pesanan.tambah-custom', compact('jenisList'));
    }

    public function keranjang()
    {
        $items = session($this->keranjangSessionKey, []);
        $itemIds = collect($items)->pluck('id')->filter()->all();

        $lampiranByItem = KeranjangLampiran::whereIn('keranjang_item_id', $itemIds)
            ->get()
            ->groupBy('keranjang_item_id');

        return view('order.admin.buat-pesanan.keranjang', compact('items', 'lampiranByItem'));
    }

    public function hapusKeranjang(Request $request)
    {
        $request->validate(['item_id' => 'required|string']);

        $items = session($this->keranjangSessionKey, []);
        $items = array_values(array_filter($items, fn ($item) => ($item['id'] ?? '') !== $request->item_id));

        KeranjangLampiran::hapusUntukItem($request->item_id);
        session([$this->keranjangSessionKey => $items]);

        return back();
    }

    public function checkout(Request $request)
    {
        $request->validate([
            'nama_customer' => 'required|string|max:100',
            'nomor_hp' => ['required', new NomorWhatsappIndonesia],
        ]);

        $items = session($this->keranjangSessionKey, []);

        if (empty($items)) {
            return back()->with('error', 'Keranjang kosong.');
        }

        $hp = $request->nomor_hp;
        $customer = Customer::where('nomor_hp', $hp)->first();

        $pesanan = $this->checkoutService->proses(
            $items,
            $customer?->id,
            $request->nama_customer,
            $hp,
            Auth::id(),
            'Pesanan dibuat oleh admin'
        );

        session()->forget($this->keranjangSessionKey);

        return redirect()->route('order.admin.buat-pesanan.sukses', $pesanan->kode_unik);
    }

    public function checkoutSukses(string $kode)
    {
        $pesanan = Pesanan::where('kode_unik', $kode)->firstOrFail();

        return view('order.admin.buat-pesanan.sukses', compact('pesanan'));
    }

    protected function redirectSetelahSimpanKeranjang(string $message)
    {
        return redirect()->route('order.admin.buat-pesanan.keranjang')->with('success', $message);
    }
}
