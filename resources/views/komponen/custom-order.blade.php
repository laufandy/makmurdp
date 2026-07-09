@php
    $customItems = [
        ['jenis' => 'a3', 'label' => 'Cetak A3', 'ikon' => 'fa-print'],
        ['jenis' => 'banner', 'label' => 'Banner', 'ikon' => 'fa-image'],
        ['jenis' => 'indoor', 'label' => 'Indoor', 'ikon' => 'fa-file-lines'],
        ['jenis' => 'textile', 'label' => 'Textile', 'ikon' => 'fa-shirt'],
        ['jenis' => 'dtf', 'label' => 'DTF', 'ikon' => 'fa-layer-group'],
        ['jenis' => 'cutting', 'label' => 'Cutting', 'ikon' => 'fa-scissors'],
    ];
@endphp

<section id="custom-order" class="max-w-7xl mx-auto px-4 py-6">

    <div class="border-2 border-brand/30 rounded-3xl p-4 sm:p-6">

        <h2 class="text-center text-2xl sm:text-3xl font-bold mb-2">
            CUSTOM ORDER
        </h2>
        <p class="text-center text-gray-600 mb-6 sm:mb-8 text-sm sm:text-base">
            Pesan sesuai spesifikasi bahan, ukuran, dan finishing Anda
        </p>

        <div class="grid grid-cols-2 sm:grid-cols-3 gap-3 md:gap-4 max-w-4xl mx-auto">

            @foreach($customItems as $item)
                <div class="bg-white rounded-xl border-2 border-brand/30 p-3 text-center hover:shadow-lg transition">

                    <div class="text-xl text-brand mb-2">
                        <i class="fa-solid {{ $item['ikon'] }}"></i>
                    </div>

                    <h3 class="font-semibold text-sm mb-3">{{ $item['label'] }}</h3>

                    <div class="grid grid-cols-1 gap-1.5">
                        <a
                            href="/produk/custom/{{ $item['jenis'] }}"
                            class="bg-gray-200 hover:bg-gray-300 py-1.5 rounded-lg text-xs">
                            Detail
                        </a>
                        <a
                            href="/pesan/custom/{{ $item['jenis'] }}"
                            class="bg-brand text-white py-1.5 rounded-lg hover:bg-brand-dark transition text-xs">
                            🛒 Keranjang
                        </a>
                    </div>

                </div>
            @endforeach

        </div>

        <div class="text-center mt-8">
            <a
                href="/pesan/tambah-custom"
                class="inline-block border-2 border-brand text-brand px-8 py-3 rounded-full font-semibold hover:bg-brand-light transition">
                + Tambah Custom Order
            </a>
        </div>

    </div>

</section>
