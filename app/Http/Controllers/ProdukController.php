<?php

namespace App\Http\Controllers;

use App\Models\PaketProduk;

class ProdukController extends Controller
{
    private const CUSTOM_ITEMS = [
        ['jenis' => 'a3', 'label' => 'Cetak A3', 'ikon' => 'fa-print'],
        ['jenis' => 'banner', 'label' => 'Banner', 'ikon' => 'fa-image'],
        ['jenis' => 'indoor', 'label' => 'Indoor', 'ikon' => 'fa-file-lines'],
        ['jenis' => 'textile', 'label' => 'Textile', 'ikon' => 'fa-shirt'],
        ['jenis' => 'dtf', 'label' => 'DTF', 'ikon' => 'fa-layer-group'],
        ['jenis' => 'cutting', 'label' => 'Cutting', 'ikon' => 'fa-scissors'],
    ];

    public function detail($id)
    {
        $produk = PaketProduk::with(['hargas', 'subPaketProduks'])
            ->where('aktif', true)
            ->findOrFail($id);

        $produkLainnya = PaketProduk::where('aktif', true)
            ->where('id', '!=', $id)
            ->when($produk->kategori, function ($q) use ($produk) {
                $q->where('kategori', $produk->kategori);
            })
            ->orderByDesc('unggulan')
            ->orderBy('nama_produk')
            ->limit(4)
            ->get();

        if ($produkLainnya->count() < 4) {
            $tambahan = PaketProduk::where('aktif', true)
                ->where('id', '!=', $id)
                ->whereNotIn('id', $produkLainnya->pluck('id'))
                ->orderByDesc('unggulan')
                ->orderBy('nama_produk')
                ->limit(4 - $produkLainnya->count())
                ->get();

            $produkLainnya = $produkLainnya->merge($tambahan)->values();
        }

        $customLainnya = self::CUSTOM_ITEMS;

        $keranjangItems = session('keranjang_items', []);

        return view(
            'produk.detail',
            compact('produk', 'produkLainnya', 'customLainnya', 'keranjangItems')
        );
    }

    public function promo()
    {
        $paketProduks = PaketProduk::where('aktif', true)
            ->orderBy('nama_produk')
            ->get();

        return view('produk.promo', compact('paketProduks'));
    }

    public function customDetail($jenis)
    {
        $jenis = strtolower($jenis);

        $deskripsi = match ($jenis) {
            'a3' => [
                'judul' => 'Cetak A3',
                'ikon' => 'fa-print',
                'teks' => 'Cetak digital ukuran A3 dengan berbagai pilihan bahan kertas dan finishing. Cocok untuk poster, brosur, dan materi promosi.',
            ],
            'banner' => [
                'judul' => 'Banner',
                'ikon' => 'fa-image',
                'teks' => 'Cetak banner outdoor dan indoor dengan berbagai bahan fleksibel. Ukuran disesuaikan kebutuhan Anda.',
            ],
            'indoor' => [
                'judul' => 'Indoor',
                'ikon' => 'fa-file-lines',
                'teks' => 'Cetak indoor untuk kebutuhan HVS, ivory, art paper, dan finishing laminasi/potong.',
            ],
            'textile' => [
                'judul' => 'Textile',
                'ikon' => 'fa-shirt',
                'teks' => 'Cetak pada kain dan tekstil untuk kaos, spanduk kain, dan kebutuhan fashion printing.',
            ],
            'dtf' => [
                'judul' => 'DTF',
                'ikon' => 'fa-layer-group',
                'teks' => 'Direct to Film printing untuk desain detail pada berbagai media. Pilihan finishing tersedia.',
            ],
            'cutting' => [
                'judul' => 'Cutting',
                'ikon' => 'fa-scissors',
                'teks' => 'Layanan potong presisi untuk stiker, label, dan materi cetak. Tersedia Kiss Cut (Size A3+) dan Die Cut.',
            ],
            default => abort(404),
        };

        $customLainnya = collect(self::CUSTOM_ITEMS)
            ->where('jenis', '!=', $jenis)
            ->values()
            ->all();

        $produkLainnya = PaketProduk::where('aktif', true)
            ->orderByDesc('unggulan')
            ->orderBy('nama_produk')
            ->limit(4)
            ->get();

        $keranjangItems = session('keranjang_items', []);

        return view('produk.custom', compact('jenis', 'deskripsi', 'customLainnya', 'produkLainnya', 'keranjangItems'));
    }
}
