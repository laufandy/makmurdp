@extends('tata-letak.utama')

@section('konten')

<section class="max-w-7xl mx-auto px-4 py-8">

    <div class="grid lg:grid-cols-2 gap-8 items-center">

        {{-- Banner --}}
        <div>

            <div class="bg-gray-200 rounded-3xl h-[350px] flex items-center justify-center">

                <span class="text-gray-500 text-xl">
                    Banner Promosi
                </span>

            </div>

        </div>

        {{-- Konten --}}
        <div>

            <h1 class="text-4xl md:text-6xl font-bold leading-tight">

                SOLUSI DIGITAL PRINTING
                <br>
                CEPAT & MUDAH

            </h1>

            <p class="mt-6 text-lg text-gray-600">

                Cetak Banner, Brosur,
                ID Card, Stiker,
                Undangan dan kebutuhan
                percetakan lainnya.

            </p>

            <div class="flex flex-wrap gap-4 mt-8">

                <button
                    class="bg-brand text-white px-8 py-3 rounded-full font-semibold hover:bg-brand-dark transition">

                    ORDER SEKARANG

                </button>

                <a
                    href="{{ route('lacak.form') }}"
                    class="border-2 border-brand text-brand px-8 py-3 rounded-full font-semibold hover:bg-brand-light transition">

                    LACAK ORDER

                </a>

            </div>

        </div>

    </div>

</section>

@endsection