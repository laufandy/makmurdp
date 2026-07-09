<section class="max-w-7xl mx-auto px-4 py-6">

    <div class="border-2 border-brand/30 rounded-3xl p-4 sm:p-6">

        <h2 class="text-center text-2xl sm:text-3xl font-bold mb-6 sm:mb-8">
            PRODUK UNGGULAN
        </h2>

        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">

            @forelse($produkUnggulan as $produk)

                <div class="group bg-white rounded-2xl overflow-hidden border-2 border-brand/30 hover:shadow-xl transition duration-300">

                    <div class="aspect-square overflow-hidden">
                        <img
                            src="{{ $produk->gambar ? asset('storage/' . $produk->gambar) : asset('gambar/default-produk.jpg') }}"
                            alt="{{ $produk->nama_produk }}"
                            class="w-full h-full object-cover group-hover:scale-110 transition duration-300">
                    </div>

                    <div class="p-3">
                        <h3 class="text-center font-semibold mb-3">
                            {{ $produk->nama_produk }}
                        </h3>

                        <div class="grid grid-cols-2 gap-2">
                            <a
                                href="/produk/{{ $produk->id }}"
                                class="text-center bg-gray-200 hover:bg-gray-300 py-2 rounded-lg">
                                Detail
                            </a>
                            <a
                                href="/pesan/paket/{{ $produk->id }}"
                                class="text-center bg-brand text-white py-2 rounded-lg hover:bg-brand-dark transition">
                                🛒 Keranjang
                            </a>
                        </div>
                    </div>

                </div>

            @empty
                <p class="col-span-full text-center text-gray-500">Belum ada produk unggulan.</p>
            @endforelse

        </div>

        <div class="text-center mt-8">
            <a
                href="{{ route('promo-produk') }}"
                class="inline-block border-2 border-brand text-brand px-8 py-3 rounded-full font-semibold hover:bg-brand-light transition">
                Lihat Semua Promo Produk
            </a>
        </div>

    </div>

</section>
