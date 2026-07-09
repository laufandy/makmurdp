<?php

namespace App\Http\Controllers;

use App\Models\A3Bahan;
use App\Models\A3Finishing;
use App\Models\A3Harga;
use App\Models\BannerBahan;
use App\Models\BannerFinishing;
use App\Models\BannerHarga;
use App\Models\CuttingBahan;
use App\Models\CuttingFinishing;
use App\Models\CuttingHarga;
use App\Models\DtfBahan;
use App\Models\DtfFinishing;
use App\Models\DtfHarga;
use App\Models\IndoorBahan;
use App\Models\IndoorFinishing;
use App\Models\IndoorHarga;
use App\Models\KeranjangLampiran;
use App\Models\PaketProduk;
use App\Models\TextileBahan;
use App\Models\TextileFinishing;
use App\Models\TextileHarga;
use App\Services\HargaProduksiService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PesanController extends Controller
{
    protected string $keranjangSessionKey = 'keranjang_items';

    public function __construct(
        protected HargaProduksiService $hargaService
    ) {}

    public function formPaket($id)
    {
        $paket = PaketProduk::where('aktif', true)->findOrFail($id);

        return view('pesan.paket', compact('paket'));
    }

    public function simpanPaket(Request $request, $id)
    {
        $request->validate([
            'qty' => 'required|integer|min:1',
            'keterangan' => 'nullable|string|max:1000',
        ]);

        $this->validasiLampiranPaket($request);

        $paket = PaketProduk::where('aktif', true)->findOrFail($id);

        $itemId = $this->tambahItemKeranjang([
            'tipe' => 'paket',
            'paket_produk_id' => $paket->id,
            'jenis' => null,
            'nama' => $paket->nama_produk,
            'qty' => (int) $request->qty,
            'keterangan' => $request->keterangan,
            'harga' => (int) $paket->harga_dasar * (int) $request->qty,
        ]);

        $this->simpanLampiran($request, $itemId);

        if ($request->input('redirect') === 'detail') {
            return redirect('/produk/'.$id)
                ->with('success', 'Paket produk ditambahkan ke keranjang.');
        }

        return $this->redirectSetelahSimpanKeranjang('Paket produk ditambahkan ke keranjang.');
    }

    public function formCustom($jenis)
    {
        $jenis = strtolower($jenis);
        $this->validasiJenis($jenis);

        $data = $this->dataMasterCustom($jenis);

        return view('pesan.custom', array_merge(compact('jenis'), $data));
    }

    public function simpanCustom(Request $request, $jenis)
    {
        $jenis = strtolower($jenis);
        $this->validasiJenis($jenis);
        $this->validasiLampiran($request);

        if ($jenis === 'a3') {
            $request->validate([
                'bahan_id' => 'required|integer',
                'sisi' => 'required|string',
                'qty' => 'required|integer|min:1',
                'keterangan' => 'nullable|string|max:1000',
                'finishing_ids' => 'nullable|array',
            ]);

            if (! $this->hargaService->bahanPunyaHargaAktif('a3', (int) $request->bahan_id)) {
                return back()->with('error', 'Bahan tidak tersedia atau belum memiliki harga.')->withInput();
            }

            $finishingIds = $request->finishing_ids ?? [];
            $harga = $this->hargaService->hitungA3(
                (int) $request->bahan_id,
                $request->sisi,
                (int) $request->qty,
                $finishingIds
            );

            $bahan = A3Bahan::findOrFail($request->bahan_id);

            $itemId = $this->tambahItemKeranjang([
                'tipe' => 'custom',
                'jenis' => 'a3',
                'nama' => 'Cetak A3 — '.$bahan->nama_bahan.' ('.$request->sisi.')',
                'qty' => (int) $request->qty,
                'sisi' => $request->sisi,
                'bahan_id' => (int) $request->bahan_id,
                'bahan_label' => $bahan->nama_bahan,
                'finishing_ids' => $finishingIds,
                'finishing_labels' => $this->labelFinishings(A3Finishing::class, $finishingIds),
                'keterangan' => $request->keterangan,
                'harga' => $harga,
            ]);
        } else {
            $request->validate([
                'bahan_id' => 'required|integer',
                'panjang' => 'required|numeric|min:0.01',
                'lebar' => 'required|numeric|min:0.01',
                'keterangan' => 'nullable|string|max:1000',
                'finishing_ids' => 'nullable|array',
            ]);

            if (! $this->hargaService->bahanPunyaHargaAktif($jenis, (int) $request->bahan_id)) {
                return back()->with('error', 'Bahan tidak tersedia atau belum memiliki harga.')->withInput();
            }

            $finishingIds = $request->finishing_ids ?? [];
            $luas = ((float) $request->panjang * (float) $request->lebar) / 10000;

            if ($jenis === 'cutting' && ! $this->hargaService->validasiFinishingCutting((int) $request->bahan_id, $finishingIds)) {
                return back()->with('error', 'Finishing tidak valid untuk bahan cutting ini.');
            }

            $harga = $this->hargaService->hitungPerLuas(
                $jenis,
                (int) $request->bahan_id,
                $luas,
                $finishingIds
            );

            $bahanModel = match ($jenis) {
                'banner' => BannerBahan::class,
                'dtf' => DtfBahan::class,
                'indoor' => IndoorBahan::class,
                'textile' => TextileBahan::class,
                'cutting' => CuttingBahan::class,
            };

            $finishingModel = match ($jenis) {
                'banner' => BannerFinishing::class,
                'dtf' => DtfFinishing::class,
                'indoor' => IndoorFinishing::class,
                'textile' => TextileFinishing::class,
                'cutting' => CuttingFinishing::class,
            };

            $bahan = $bahanModel::findOrFail($request->bahan_id);
            $labelJenis = ucfirst($jenis);

            $itemId = $this->tambahItemKeranjang([
                'tipe' => 'custom',
                'jenis' => $jenis,
                'nama' => $labelJenis.' — '.$bahan->nama_bahan,
                'qty' => 1,
                'panjang' => (float) $request->panjang,
                'lebar' => (float) $request->lebar,
                'ukuran' => $request->panjang.' x '.$request->lebar.' cm',
                'bahan_id' => (int) $request->bahan_id,
                'bahan_label' => $bahan->nama_bahan,
                'finishing_ids' => $finishingIds,
                'finishing_labels' => $this->labelFinishings($finishingModel, $finishingIds),
                'keterangan' => $request->keterangan,
                'harga' => $harga,
            ]);
        }

        $this->simpanLampiran($request, $itemId);

        return $this->redirectSetelahSimpanKeranjang('Custom order ditambahkan ke keranjang.');
    }

    public function tambahPaket()
    {
        $paketProduks = PaketProduk::where('aktif', true)->orderBy('nama_produk')->get();

        return view('pesan.tambah-paket', compact('paketProduks'));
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

        return view('pesan.tambah-custom', compact('jenisList'));
    }

    public function hitungHarga(Request $request)
    {
        $jenis = strtolower($request->jenis ?? '');
        $harga = 0;

        if ($jenis === 'a3') {
            if (! $this->hargaService->bahanPunyaHargaAktif('a3', (int) $request->bahan_id)) {
                return response()->json([
                    'harga' => 0,
                    'harga_format' => null,
                    'harga_tersedia' => false,
                ]);
            }

            $harga = $this->hargaService->hitungA3(
                (int) $request->bahan_id,
                $request->sisi ?? '1 Sisi',
                max(1, (int) $request->qty),
                $request->finishing_ids ?? []
            );
        } elseif (in_array($jenis, ['banner', 'dtf', 'indoor', 'textile', 'cutting'], true)) {
            if (! $this->hargaService->bahanPunyaHargaAktif($jenis, (int) $request->bahan_id)) {
                return response()->json([
                    'harga' => 0,
                    'harga_format' => null,
                    'harga_tersedia' => false,
                ]);
            }

            $luas = ((float) $request->panjang * (float) $request->lebar) / 10000;
            $harga = $this->hargaService->hitungPerLuas(
                $jenis,
                (int) $request->bahan_id,
                $luas,
                $request->finishing_ids ?? []
            );
        }

        return response()->json([
            'harga' => $harga,
            'harga_format' => $harga > 0 ? 'Rp '.number_format($harga, 0, ',', '.') : null,
            'harga_tersedia' => $harga > 0,
        ]);
    }

    protected function validasiJenis(string $jenis): void
    {
        if (! in_array($jenis, ['a3', 'banner', 'indoor', 'textile', 'dtf', 'cutting'], true)) {
            abort(404);
        }
    }

    protected function dataMasterCustom(string $jenis): array
    {
        return match ($jenis) {
            'a3' => [
                'bahans' => $this->hargaService->filterBahansSiapPesan(
                    A3Bahan::where('aktif', true)->orderBy('nama_bahan'),
                    A3Harga::class,
                    'a3_bahan_id'
                ),
                'finishings' => A3Finishing::where('aktif', true)->orderBy('nama_finishing')->get(),
                'judul' => 'Pesan Cetak A3',
            ],
            'banner' => [
                'bahans' => $this->hargaService->filterBahansSiapPesan(
                    BannerBahan::where('aktif', true)->orderBy('nama_bahan'),
                    BannerHarga::class,
                    'banner_bahan_id'
                ),
                'finishings' => BannerFinishing::where('aktif', true)->orderBy('nama_finishing')->get(),
                'judul' => 'Pesan Banner',
            ],
            'dtf' => [
                'bahans' => $this->hargaService->filterBahansSiapPesan(
                    DtfBahan::where('aktif', true)->orderBy('nama_bahan'),
                    DtfHarga::class,
                    'dtf_bahan_id'
                ),
                'finishings' => DtfFinishing::where('aktif', true)->orderBy('nama_finishing')->get(),
                'judul' => 'Pesan DTF',
            ],
            'indoor' => [
                'bahans' => $this->hargaService->filterBahansSiapPesan(
                    IndoorBahan::where('aktif', true)->orderBy('nama_bahan'),
                    IndoorHarga::class,
                    'indoor_bahan_id'
                ),
                'finishings' => IndoorFinishing::where('aktif', true)->orderBy('nama_finishing')->get(),
                'judul' => 'Pesan Indoor',
            ],
            'textile' => [
                'bahans' => $this->hargaService->filterBahansSiapPesan(
                    TextileBahan::where('aktif', true)->orderBy('nama_bahan'),
                    TextileHarga::class,
                    'textile_bahan_id'
                ),
                'finishings' => TextileFinishing::where('aktif', true)->orderBy('nama_finishing')->get(),
                'judul' => 'Pesan Textile',
            ],
            'cutting' => [
                'bahansA3' => $this->hargaService->filterBahansSiapPesan(
                    CuttingBahan::where('aktif', true)->where('nama_bahan', 'like', 'Size A3+%')->orderBy('nama_bahan'),
                    CuttingHarga::class,
                    'cutting_bahan_id'
                ),
                'bahansUv' => $this->hargaService->filterBahansSiapPesan(
                    CuttingBahan::where('aktif', true)->where('nama_bahan', 'like', 'Mesin UV%')->orderBy('nama_bahan'),
                    CuttingHarga::class,
                    'cutting_bahan_id'
                ),
                'finishings' => CuttingFinishing::where('aktif', true)->orderBy('nama_finishing')->get(),
                'judul' => 'Pesan Cutting',
            ],
        };
    }

    protected function tambahItemKeranjang(array $item): string
    {
        $items = session($this->keranjangSessionKey, []);
        $item['id'] = (string) Str::uuid();
        $items[] = $item;
        session([$this->keranjangSessionKey => $items]);
        session()->forget('keranjang');

        return $item['id'];
    }

    protected function redirectSetelahSimpanKeranjang(string $message)
    {
        return redirect('/keranjang')->with('success', $message);
    }

    protected function validasiLampiran(Request $request): void
    {
        $request->validate([
            'lampirans' => 'nullable|array',
            'lampirans.*' => 'image|mimes:jpeg,jpg,png,gif,webp|max:10240',
        ], [
            'lampirans.*.image' => 'Setiap lampiran harus berupa gambar.',
            'lampirans.*.max' => 'Ukuran setiap gambar maksimal 10 MB.',
            'lampirans.*.mimes' => 'Format gambar: JPG, PNG, GIF, atau WebP.',
        ]);
    }

    protected function validasiLampiranPaket(Request $request): void
    {
        $request->validate([
            'lampirans' => 'nullable|array',
            'lampirans.*' => 'file|mimes:jpeg,jpg,png,gif,webp,pdf|max:10240',
        ], [
            'lampirans.*.max' => 'Ukuran setiap lampiran maksimal 10 MB.',
            'lampirans.*.mimes' => 'Format lampiran: JPG, PNG, GIF, WebP, atau PDF.',
        ]);
    }

    protected function simpanLampiran(Request $request, string $itemId): void
    {
        if (! $request->hasFile('lampirans')) {
            return;
        }

        foreach ($request->file('lampirans') as $file) {
            if (! $file->isValid()) {
                continue;
            }

            $path = $file->store('keranjang-lampiran/'.$itemId, 'public');

            KeranjangLampiran::create([
                'keranjang_item_id' => $itemId,
                'session_id' => session()->getId(),
                'nama_asli' => $file->getClientOriginalName(),
                'path' => $path,
                'mime' => $file->getMimeType(),
                'ukuran_byte' => $file->getSize(),
            ]);
        }
    }

    protected function labelFinishings(string $modelClass, array $ids): array
    {
        if ($ids === []) {
            return [];
        }

        return $modelClass::whereIn('id', $ids)->pluck('nama_finishing')->all();
    }
}
