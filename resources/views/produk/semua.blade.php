@extends('tata-letak.utama')

@section('konten')

<section class="max-w-7xl mx-auto px-4 py-10">

    <h1 class="text-4xl font-bold mb-8">

        Semua Produk

    </h1>

    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">

        @foreach($produks as $produk)

            <div
                class="bg-white border rounded-2xl overflow-hidden shadow">

                <img
                    src="{{ $produk->gambar
                        ? asset('storage/' . $produk->gambar)
                        : asset('gambar/default-produk.jpg') }}"
                    class="w-full h-60 object-cover">

                <div class="p-4">

                    <h3 class="font-bold text-lg mb-3">

                        {{ $produk->nama_produk }}

                    </h3>

                    <p class="text-gray-600 mb-3">
                        {{ $produk->kategori }}
                    </p>

                    <p class="font-bold text-lg text-green-600 mb-3">
                        Rp {{ number_format($produk->harga_dasar) }}
                    </p>

                    <div class="grid grid-cols-2 gap-2">

                        <a
                            href="/produk/{{ $produk->id }}"
                            class="bg-gray-200 text-center py-2 rounded">

                            Detail

                        </a>

                        <a
                            href="/pesan/paket/{{ $produk->id }}"
                            class="bg-brand text-white text-center py-2 rounded hover:bg-brand-dark transition">

                            🛒 Keranjang

                        </a>

                    </div>

                </div>

            </div>

        @endforeach

    </div>

</section>

@endsection