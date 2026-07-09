<section class="max-w-7xl mx-auto px-4 py-6">

    <div class="border-2 border-brand/30 rounded-3xl p-6">

        <h2 class="text-center text-3xl font-bold mb-8">
            PRODUK LAINNYA
        </h2>

        @php

        $produkLainnya = [

            [
                'nama' => 'Kalender',
                'gambar' => 'kalender.jpg'
            ],

            [
                'nama' => 'Kartu Nama',
                'gambar' => 'kartu-nama.jpg'
            ],

            [
                'nama' => 'Nota',
                'gambar' => 'nota.jpg'
            ],

            [
                'nama' => 'Sertifikat',
                'gambar' => 'sertifikat.jpg'
            ],

            [
                'nama' => 'Undangan',
                'gambar' => 'undangan.jpg'
            ],

            [
                'nama' => 'Yasin',
                'gambar' => 'yasin.jpg'
            ],

        ];

        @endphp

        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-5">

            @foreach($produkLainnya as $produk)

                <div
                    class="group bg-white rounded-2xl overflow-hidden border-2 border-brand/30 hover:shadow-xl transition duration-300">

                    <div class="aspect-square overflow-hidden">

                        <img
                            src="{{ asset('gambar/produk/' . $produk['gambar']) }}"
                            alt="{{ $produk['nama'] }}"
                            class="w-full h-full object-cover group-hover:scale-110 transition duration-300">

                    </div>

                    <div class="p-3 text-center">

                        <h3 class="font-semibold">
                            {{ $produk['nama'] }}
                        </h3>

                    </div>

                </div>

            @endforeach

        </div>

    </div>

</section>