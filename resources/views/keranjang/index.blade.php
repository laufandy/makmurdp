@extends('tata-letak.utama')

@section('konten')

<div class="max-w-6xl mx-auto py-8 px-4">

    <h1 class="text-3xl font-bold mb-6">Keranjang Belanja</h1>

    @php
        $total = collect($items)->sum('harga');
    @endphp

    @if(count($items) > 0)

        <div class="space-y-5">

            @foreach($items as $item)

                <div class="border rounded-2xl p-5 flex flex-col md:flex-row gap-5 md:items-start">

                    <div class="flex-1">

                        <div class="flex items-center gap-2 mb-1">
                            <h3 class="text-xl font-bold">{{ $item['nama'] }}</h3>
                            <span class="text-xs px-2 py-1 rounded-full {{ ($item['tipe'] ?? '') === 'custom' ? 'bg-purple-100 text-purple-700' : 'bg-blue-100 text-blue-700' }}">
                                {{ ($item['tipe'] ?? '') === 'custom' ? 'Custom' : 'Paket' }}
                            </span>
                        </div>

                        @if(!empty($item['bahan_label']))
                            <p class="text-gray-600">Bahan: {{ $item['bahan_label'] }}</p>
                        @endif

                        @if(!empty($item['sisi']))
                            <p class="text-gray-600">Sisi: {{ $item['sisi'] }}</p>
                        @endif

                        @if(!empty($item['ukuran']))
                            <p class="text-gray-600">Ukuran: {{ $item['ukuran'] }}</p>
                        @endif

                        @if(!empty($item['finishing_labels']))
                            <p class="text-gray-600">
                                Finishing: {{ implode(', ', $item['finishing_labels']) }}
                            </p>
                        @endif

                        <p class="text-gray-600">Qty: {{ $item['qty'] ?? 1 }}</p>

                        @if(!empty($item['keterangan']))
                            <p class="text-gray-600 mt-1">Keterangan: {{ $item['keterangan'] }}</p>
                        @endif

                        @php
                            $lampirans = $lampiranByItem[$item['id']] ?? collect();
                        @endphp

                        @if($lampirans->count())
                            <div class="mt-3">
                                <p class="text-gray-600 font-medium mb-2">
                                    Lampiran ({{ $lampirans->count() }}):
                                </p>
                                <div class="flex flex-wrap gap-2">
                                    @foreach($lampirans as $lampiran)
                                        @include('komponen._thumbnail-lampiran', ['lampiran' => $lampiran])
                                    @endforeach
                                </div>
                            </div>
                        @endif

                        <p class="font-bold mt-2">
                            Subtotal: Rp {{ number_format($item['harga'] ?? 0, 0, ',', '.') }}
                        </p>

                    </div>

                    <div class="w-full sm:w-auto">
                        <form action="/keranjang/hapus" method="POST">
                            @csrf
                            <input type="hidden" name="item_id" value="{{ $item['id'] }}">
                            <button class="w-full sm:w-auto bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-xl min-h-[44px]">
                                Hapus
                            </button>
                        </form>
                    </div>

                </div>

            @endforeach

        </div>

        <div class="mt-8 border rounded-2xl p-6 bg-gray-50">

            <div class="flex justify-between text-2xl font-bold">
                <span>Total Belanja</span>
                <span>Rp {{ number_format($total, 0, ',', '.') }}</span>
            </div>

            <div class="mt-4 flex flex-col sm:flex-row flex-wrap gap-3">
                <a
                    href="/pesan/tambah-paket"
                    class="inline-block w-full sm:w-auto text-center border-2 border-blue-600 text-blue-600 px-6 py-2 rounded-xl hover:bg-blue-50 transition">
                    + Tambah Order Paket
                </a>
                <a
                    href="/pesan/tambah-custom"
                    class="inline-block w-full sm:w-auto text-center border-2 border-brand text-brand px-6 py-2 rounded-xl hover:bg-brand-light transition">
                    + Tambah Custom Order
                </a>
            </div>

            <div class="mt-6">
                <form action="/checkout" method="POST">
                    @csrf
                    <button
                        type="submit"
                        class="w-full sm:w-auto bg-brand text-white px-6 py-3 rounded-xl hover:bg-brand-dark transition">
                        Checkout
                    </button>
                </form>
                <p class="text-xs text-gray-500 mt-2">
                    Setelah checkout Anda akan mendapatkan Kode Unik 10 digit untuk pelacakan pesanan.
                </p>
            </div>

        </div>

    @else

        <div class="border rounded-xl p-8 text-center">
            <p class="mb-6">Keranjang masih kosong.</p>
            <div class="flex flex-wrap justify-center gap-3 mb-4">
                <a
                    href="/pesan/tambah-paket"
                    class="inline-block border-2 border-blue-600 text-blue-600 px-6 py-2 rounded-xl hover:bg-blue-50 transition">
                    + Tambah Order Paket
                </a>
                <a
                    href="/pesan/tambah-custom"
                    class="inline-block border-2 border-brand text-brand px-6 py-2 rounded-xl hover:bg-brand-light transition">
                    + Tambah Custom Order
                </a>
            </div>
            <a href="/" class="text-gray-500 hover:text-brand hover:underline text-sm">atau lihat katalog produk</a>
        </div>

    @endif

</div>

@endsection
