@extends('tata-letak.utama')

@section('konten')

<section class="max-w-7xl mx-auto px-4 py-8">

    <a href="/" class="text-brand hover:underline mb-4 inline-block">← Kembali ke Beranda</a>

    <div class="border-2 border-brand/30 rounded-3xl p-6">

        <h1 class="text-center text-3xl font-bold mb-8">
            SEMUA PRODUK
        </h1>

        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">

            @forelse($paketProduks as $produk)

                <div class="group bg-white rounded-2xl overflow-hidden border-2 border-brand/30 hover:shadow-xl transition duration-300">

                    <div class="aspect-square overflow-hidden">
                        <img
                            src="{{ $produk->gambar ? asset('storage/' . $produk->gambar) : asset('gambar/default-produk.jpg') }}"
                            alt="{{ $produk->nama_produk }}"
                            class="w-full h-full object-cover group-hover:scale-110 transition duration-300">
                    </div>

                    <div class="p-3">
                        <h3 class="text-center font-semibold mb-1">
                            {{ $produk->nama_produk }}
                        </h3>
                        <p class="text-center text-sm text-gray-500 mb-3">
                            Rp {{ number_format($produk->harga_dasar, 0, ',', '.') }}
                        </p>

                        <div class="grid grid-cols-2 gap-2">
                            <a
                                href="/produk/{{ $produk->id }}"
                                class="text-center bg-gray-200 hover:bg-gray-300 py-2 rounded-lg text-sm">
                                Detail
                            </a>
                            <a
                                href="/pesan/paket/{{ $produk->id }}"
                                class="text-center bg-brand text-white py-2 rounded-lg hover:bg-brand-dark transition text-sm">
                                🛒 Keranjang
                            </a>
                        </div>
                    </div>

                </div>

            @empty
                <p class="col-span-full text-center text-gray-500">Belum ada paket produk.</p>
            @endforelse

        </div>

    </div>

</section>

@endsection
