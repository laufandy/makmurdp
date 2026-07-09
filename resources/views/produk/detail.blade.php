@extends('tata-letak.utama')

@section('konten')

<div class="max-w-7xl mx-auto py-8 px-4">

    <a href="{{ route('promo-produk') }}" class="text-brand hover:underline mb-6 inline-block">← Kembali</a>

    @if(session('success'))
        <div class="bg-green-100 text-green-800 p-3 rounded-xl mb-6">
            {{ session('success') }}
        </div>
    @endif

    <div class="grid lg:grid-cols-2 gap-8 lg:gap-12">

        {{-- Kolom kiri --}}
        <div>
            @include('komponen.detail._galeri-produk', [
                'gambarUrl' => $produk->gambar ? asset('storage/' . $produk->gambar) : asset('gambar/default-produk.jpg'),
                'alt' => $produk->nama_produk,
            ])

            @include('komponen.detail._produk-lainnya', [
                'customItems' => $customLainnya,
                'paketItems' => $produkLainnya,
            ])

            @include('komponen.detail._ulasan-produk')
        </div>

        {{-- Kolom kanan --}}
        <div>
            <h1 class="text-2xl sm:text-3xl font-bold mb-2">
                {{ $produk->nama_produk }}
            </h1>

            <div class="mb-6 text-gray-700 space-y-2">
                @if($produk->kategori)
                    <p>
                        <span class="font-semibold text-gray-900">Kategori:</span>
                        {{ $produk->kategori }}
                    </p>
                @endif

                @if($produk->labelDivisiProduksi())
                    <p>
                        <span class="font-semibold text-gray-900">Divisi produksi:</span>
                        {{ $produk->labelDivisiProduksi() }}
                    </p>
                @endif

                @if($produk->keterangan)
                    <p class="leading-relaxed">
                        <span class="font-semibold text-gray-900">Rincian:</span>
                        {{ $produk->keterangan }}
                    </p>
                @endif
            </div>

            @include('komponen.detail._rincian-harga', [
                'tipe' => 'paket',
                'produk' => $produk,
            ])

            @include('komponen.detail._ringkasan-keranjang', [
                'keranjangItems' => $keranjangItems,
            ])

            <div class="grid grid-cols-2 gap-3">
                <form action="/pesan/paket/{{ $produk->id }}" method="POST">
                    @csrf
                    <input type="hidden" name="qty" value="1">
                    <input type="hidden" name="redirect" value="detail">
                    <button
                        type="submit"
                        class="w-full bg-brand text-white py-4 rounded-2xl font-bold text-lg hover:bg-brand-dark transition">
                        🛒 Keranjang
                    </button>
                </form>

                <a
                    href="/pesan/paket/{{ $produk->id }}"
                    class="block w-full text-center bg-gray-900 text-white py-4 rounded-2xl font-bold text-lg hover:bg-gray-800 transition">
                    ORDER
                </a>
            </div>
        </div>

    </div>

</div>

@endsection
