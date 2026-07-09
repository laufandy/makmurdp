@extends('head-produksi.layout')

@section('isi-dashboard')

<div class="bg-white rounded-xl p-6">

    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
        <div>
            <h1 class="text-2xl font-bold">Buat Pesanan</h1>
            <p class="text-gray-600 text-sm mt-1">Input order walk-in untuk pelanggan yang datang langsung ke lokasi.</p>
        </div>
        <a href="{{ route('order.admin.buat-pesanan.keranjang') }}" class="inline-flex items-center gap-2 bg-brand text-white px-5 py-2.5 rounded-xl hover:bg-brand-dark transition">
            <i class="fa-solid fa-cart-shopping"></i>
            Keranjang
            @if(count(session('admin_keranjang_items', [])) > 0)
                <span class="bg-white text-brand text-xs font-bold px-2 py-0.5 rounded-full">{{ count(session('admin_keranjang_items', [])) }}</span>
            @endif
        </a>
    </div>

    @if(session('success'))
        <div class="bg-green-100 text-green-800 p-3 rounded-lg mb-4">{{ session('success') }}</div>
    @endif

    <section class="mb-10">
        <h2 class="text-lg font-bold mb-4">Paket Produk</h2>

        @if($paketProduks->count())
            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
                @foreach($paketProduks as $paket)
                    <div class="border rounded-xl overflow-hidden hover:shadow-md transition">
                        <div class="aspect-square bg-gray-100">
                            <img
                                src="{{ $paket->gambar ? asset('storage/' . $paket->gambar) : asset('gambar/default-produk.jpg') }}"
                                alt="{{ $paket->nama_produk }}"
                                class="w-full h-full object-cover">
                        </div>
                        <div class="p-3">
                            <h3 class="font-semibold text-sm mb-1 line-clamp-2">{{ $paket->nama_produk }}</h3>
                            <p class="text-brand font-bold text-sm mb-3">Rp {{ number_format($paket->harga_dasar, 0, ',', '.') }}</p>
                            <a
                                href="{{ route('order.admin.buat-pesanan.paket', $paket->id) }}"
                                class="block text-center bg-brand text-white py-2 rounded-lg text-sm hover:bg-brand-dark transition">
                                Pesan
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <p class="text-gray-500 border rounded-xl p-6 text-center">Belum ada paket produk aktif.</p>
        @endif
    </section>

    <section>
        <h2 class="text-lg font-bold mb-4">Custom Order</h2>

        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-3">
            @foreach($customItems as $item)
                <a
                    href="{{ route('order.admin.buat-pesanan.custom', $item['jenis']) }}"
                    class="border rounded-xl p-4 text-center hover:bg-brand-light hover:border-brand transition">
                    <div class="text-brand text-xl mb-2">
                        <i class="fa-solid {{ $item['ikon'] }}"></i>
                    </div>
                    <span class="font-semibold text-sm">{{ $item['label'] }}</span>
                </a>
            @endforeach
        </div>

        <div class="mt-4">
            <a href="{{ route('order.admin.buat-pesanan.tambah-custom') }}" class="text-brand hover:underline text-sm">
                + Lihat semua jenis custom
            </a>
        </div>
    </section>

</div>

@endsection
