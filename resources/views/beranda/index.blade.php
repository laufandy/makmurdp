@extends('tata-letak.utama')

@section('konten')


<section class="max-w-7xl mx-auto px-4 py-6 lg:py-8">

    <div class="grid lg:grid-cols-[45%_55%] gap-6 lg:gap-10 items-center">

        <!-- SLIDER BANNER -->
        <div>

            <div
                class="relative bg-white rounded-3xl shadow-lg overflow-hidden h-[280px] sm:h-[400px] lg:h-[650px]">

                <img
                    id="gambarSlider"
                    src="{{ count($banners) ? asset('storage/' . $banners[0]->gambar) : '' }}"
                    alt="Banner Promosi"
                    class="w-full h-full object-contain">

                <!-- Tombol Sebelumnya -->
                <button
                    id="prevSlide"
                    class="absolute left-2 lg:left-3 top-1/2 -translate-y-1/2 bg-brand/70 hover:bg-brand text-white w-9 h-9 lg:w-12 lg:h-12 rounded-full transition text-sm lg:text-base">

                    ❮

                </button>

                <!-- Tombol Berikutnya -->
                <button
                    id="nextSlide"
                    class="absolute right-2 lg:right-3 top-1/2 -translate-y-1/2 bg-brand/70 hover:bg-brand text-white w-9 h-9 lg:w-12 lg:h-12 rounded-full transition text-sm lg:text-base">

                    ❯

                </button>

            </div>

        </div>

        <!-- KONTEN -->
        <div>

            <h1
                class="text-3xl sm:text-4xl md:text-6xl font-extrabold leading-tight">

                SOLUSI DIGITAL
                <br>
                PRINTING
                <br>
                CEPAT & MUDAH

            </h1>

            <p
                class="mt-4 lg:mt-6 text-base lg:text-lg text-gray-600 leading-relaxed">

                Cetak Banner, Brosur, ID Card,
                Stiker, Undangan, Kalender,
                Nota dan berbagai kebutuhan
                percetakan lainnya dengan
                kualitas terbaik dan harga
                terjangkau.

            </p>

            <div
                class="flex flex-col sm:flex-row flex-wrap gap-3 sm:gap-4 mt-6 lg:mt-8">

                <!-- ALL PRODUCT -->
                <a
                    href="{{ route('promo-produk') }}"
                    class="bg-brand text-white px-6 sm:px-8 py-3 sm:py-4 rounded-full font-semibold hover:bg-brand-dark transition text-center">

                    LIHAT SEMUA PRODUK

                </a>

                <!-- TRACKING -->
                <a
                    href="{{ route('lacak.form') }}"
                    class="border-2 border-brand text-brand px-6 sm:px-8 py-3 sm:py-4 rounded-full font-semibold hover:bg-brand-light transition text-center">

                    LACAK ORDER

                </a>

            </div>

        </div>

    </div>

</section>

<script>

document.addEventListener('DOMContentLoaded', function () {

    const gambar = document.getElementById('gambarSlider');

    const banners = [

        @foreach($banners as $banner)

            "{{ asset('storage/' . $banner->gambar) }}",

        @endforeach

    ];

    let index = 0;

    if (banners.length === 0)
{
    return;
}
    
    function tampilkanBanner()
    {
        gambar.src = banners[index];
    }

    document
        .getElementById('nextSlide')
        .addEventListener('click', function () {

            index++;

            if(index >= banners.length)
            {
                index = 0;
            }

            tampilkanBanner();

        });

    document
        .getElementById('prevSlide')
        .addEventListener('click', function () {

            index--;

            if(index < 0)
            {
                index = banners.length - 1;
            }

            tampilkanBanner();

        });

    setInterval(() => {

        index++;

        if(index >= banners.length)
        {
            index = 0;
        }

        tampilkanBanner();

    }, 4000);

});

</script>

@include('komponen.produk-unggulan')

@include('komponen.custom-order')

@endsection