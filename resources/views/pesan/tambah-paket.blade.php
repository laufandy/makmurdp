@extends('tata-letak.utama')

@section('konten')

<div class="max-w-6xl mx-auto py-8 px-4">

    <a href="/keranjang" class="text-brand hover:underline mb-4 inline-block">← Kembali ke Keranjang</a>

    <h1 class="text-3xl font-bold mb-2">Tambah Order Paket</h1>
    <p class="text-gray-600 mb-8">Pilih paket produk untuk ditambahkan ke keranjang.</p>

    @if($paketProduks->count())

        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">

            @foreach($paketProduks as $paket)

                <div class="group bg-white rounded-2xl overflow-hidden border-2 border-brand/30 hover:shadow-xl transition duration-300">

                    <div class="aspect-square overflow-hidden">
                        <img
                            src="{{ $paket->gambar ? asset('storage/' . $paket->gambar) : asset('gambar/default-produk.jpg') }}"
                            alt="{{ $paket->nama_produk }}"
                            class="w-full h-full object-cover group-hover:scale-110 transition duration-300">
                    </div>

                    <div class="p-3">
                        <h3 class="text-center font-semibold mb-1 line-clamp-2">
                            {{ $paket->nama_produk }}
                        </h3>
                        <p class="text-center text-sm text-gray-500 mb-3">
                            Rp {{ number_format($paket->harga_dasar, 0, ',', '.') }}
                        </p>

                        <div class="grid grid-cols-2 gap-2">
                            <a
                                href="/produk/{{ $paket->id }}"
                                class="text-center bg-gray-200 hover:bg-gray-300 py-2 rounded-lg text-sm">
                                Detail
                            </a>
                            <a
                                href="/pesan/paket/{{ $paket->id }}"
                                class="text-center bg-brand text-white py-2 rounded-lg hover:bg-brand-dark transition text-sm">
                                Pesan
                            </a>
                        </div>
                    </div>

                </div>

            @endforeach

        </div>

    @else

        <div class="border rounded-xl p-8 text-center text-gray-500">
            Belum ada paket produk aktif.
        </div>

    @endif

</div>

@endsection
