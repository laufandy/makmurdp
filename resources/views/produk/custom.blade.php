@extends('tata-letak.utama')

@section('konten')

<div class="max-w-7xl mx-auto py-8 px-4">

    <a href="/#custom-order" class="text-brand hover:underline mb-6 inline-block">← Kembali</a>

    @if(session('success'))
        <div class="bg-green-100 text-green-800 p-3 rounded-xl mb-6">
            {{ session('success') }}
        </div>
    @endif

    <div class="grid lg:grid-cols-2 gap-8 lg:gap-12">

        {{-- Kolom kiri --}}
        <div>
            @include('komponen.detail._galeri-produk', [
                'ikon' => $deskripsi['ikon'],
                'alt' => $deskripsi['judul'],
            ])

            @include('komponen.detail._produk-lainnya', [
                'customItems' => $customLainnya,
                'paketItems' => $produkLainnya,
            ])

            @include('komponen.detail._ulasan-produk')
        </div>

        {{-- Kolom kanan --}}
        <div>
            <h1 class="text-3xl font-bold mb-2">
                {{ $deskripsi['judul'] }}
            </h1>

            <div class="mb-6 text-gray-700">
                <p class="leading-relaxed">
                    <span class="font-semibold text-gray-900">Rincian:</span>
                    {{ $deskripsi['teks'] }}
                </p>
            </div>

            @include('komponen.detail._rincian-harga', [
                'tipe' => 'custom',
            ])

            @include('komponen.detail._ringkasan-keranjang', [
                'keranjangItems' => $keranjangItems,
            ])

            <div class="grid grid-cols-2 gap-3">
                <a
                    href="/pesan/custom/{{ $jenis }}"
                    class="block w-full text-center bg-brand text-white py-4 rounded-2xl font-bold text-lg hover:bg-brand-dark transition">
                    🛒 Keranjang
                </a>

                <a
                    href="/pesan/custom/{{ $jenis }}"
                    class="block w-full text-center bg-gray-900 text-white py-4 rounded-2xl font-bold text-lg hover:bg-gray-800 transition">
                    ORDER
                </a>
            </div>
        </div>

    </div>

</div>

@endsection
