@extends('head-produksi.layout')

@section('isi-dashboard')

<div class="bg-white rounded-xl p-6">

    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
        <div>
            <h1 class="text-2xl font-bold">Keranjang Pesanan</h1>
            <p class="text-gray-600 text-sm mt-1">Review item sebelum checkout walk-in.</p>
        </div>
        <a href="{{ route('order.admin.buat-pesanan.index') }}" class="text-brand hover:underline text-sm">
            + Tambah produk
        </a>
    </div>

    @if(session('success'))
        <div class="bg-green-100 text-green-800 p-3 rounded-lg mb-4">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="bg-red-100 text-red-800 p-3 rounded-lg mb-4">{{ session('error') }}</div>
    @endif

    @php
        $total = collect($items)->sum('harga');
    @endphp

    @if(count($items) > 0)

        <div class="space-y-4 mb-8">

            @foreach($items as $item)
                <div class="border rounded-xl p-5 flex flex-col md:flex-row gap-5 md:items-start">

                    <div class="flex-1">
                        <div class="flex items-center gap-2 mb-1">
                            <h3 class="text-lg font-bold">{{ $item['nama'] }}</h3>
                            <span class="text-xs px-2 py-1 rounded-full {{ ($item['tipe'] ?? '') === 'custom' ? 'bg-purple-100 text-purple-700' : 'bg-blue-100 text-blue-700' }}">
                                {{ ($item['tipe'] ?? '') === 'custom' ? 'Custom' : 'Paket' }}
                            </span>
                        </div>

                        @if(!empty($item['bahan_label']))
                            <p class="text-gray-600 text-sm">Bahan: {{ $item['bahan_label'] }}</p>
                        @endif

                        @if(!empty($item['sisi']))
                            <p class="text-gray-600 text-sm">Sisi: {{ $item['sisi'] }}</p>
                        @endif

                        @if(!empty($item['ukuran']))
                            <p class="text-gray-600 text-sm">Ukuran: {{ $item['ukuran'] }}</p>
                        @endif

                        @if(!empty($item['finishing_labels']))
                            <p class="text-gray-600 text-sm">Finishing: {{ implode(', ', $item['finishing_labels']) }}</p>
                        @endif

                        <p class="text-gray-600 text-sm">Qty: {{ $item['qty'] ?? 1 }}</p>

                        @if(!empty($item['keterangan']))
                            <p class="text-gray-600 text-sm mt-1">Keterangan: {{ $item['keterangan'] }}</p>
                        @endif

                        @php
                            $lampirans = $lampiranByItem[$item['id']] ?? collect();
                        @endphp

                        @if($lampirans->count())
                            <div class="mt-3">
                                <p class="text-gray-600 text-sm font-medium mb-2">Lampiran ({{ $lampirans->count() }}):</p>
                                <div class="flex flex-wrap gap-2">
                                    @foreach($lampirans as $lampiran)
                                        @include('komponen._thumbnail-lampiran', [
                                            'lampiran' => $lampiran,
                                            'sizeClass' => 'w-16 h-16',
                                        ])
                                    @endforeach
                                </div>
                            </div>
                        @endif

                        <p class="font-bold mt-2 text-sm">
                            Subtotal: Rp {{ number_format($item['harga'] ?? 0, 0, ',', '.') }}
                        </p>
                    </div>

                    <div>
                        <form action="{{ route('order.admin.buat-pesanan.keranjang.hapus') }}" method="POST">
                            @csrf
                            <input type="hidden" name="item_id" value="{{ $item['id'] }}">
                            <button type="submit" class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-lg text-sm">
                                Hapus
                            </button>
                        </form>
                    </div>

                </div>
            @endforeach

        </div>

        <div class="border rounded-xl p-6 bg-gray-50">

            <div class="flex justify-between text-xl font-bold mb-6">
                <span>Total Belanja</span>
                <span>Rp {{ number_format($total, 0, ',', '.') }}</span>
            </div>

            <a
                href="{{ route('order.admin.buat-pesanan.tambah-custom') }}"
                class="inline-block border-2 border-brand text-brand px-5 py-2 rounded-xl hover:bg-brand-light transition text-sm mb-6">
                + Tambah Custom Order
            </a>

            <form action="{{ route('order.admin.buat-pesanan.checkout') }}" method="POST" class="border-t pt-6 space-y-4">
                @csrf

                <h3 class="font-bold text-lg">Data Pelanggan</h3>

                <div>
                    <label class="block font-semibold mb-2 text-sm">Nama Pelanggan / Pemesan <span class="text-red-500">*</span></label>
                    <input
                        type="text"
                        name="nama_customer"
                        value="{{ old('nama_customer') }}"
                        required
                        maxlength="100"
                        placeholder="Nama lengkap pelanggan"
                        class="w-full border rounded-xl px-4 py-3 @error('nama_customer') border-red-500 @enderror">
                    @error('nama_customer')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block font-semibold mb-2 text-sm">Nomor WhatsApp <span class="text-red-500">*</span></label>
                    <input
                        type="text"
                        name="nomor_hp"
                        value="{{ old('nomor_hp') }}"
                        required
                        placeholder="628123456789"
                        class="w-full border rounded-xl px-4 py-3 @error('nomor_hp') border-red-500 @enderror">
                    @error('nomor_hp')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                    <p class="text-xs text-gray-500 mt-1">Format wajib diawali 62. Jika terdaftar, order otomatis terhubung ke akun pelanggan.</p>
                </div>

                <div class="text-right pt-2">
                    <button
                        type="submit"
                        class="bg-brand text-white px-8 py-3 rounded-xl font-semibold hover:bg-brand-dark transition">
                        Buat Pesanan
                    </button>
                    <p class="text-xs text-gray-500 mt-2">
                        Pesanan akan masuk antrian Review Admin dengan Kode Unik 10 digit.
                    </p>
                </div>
            </form>

        </div>

    @else

        <div class="border rounded-xl p-8 text-center">
            <p class="mb-4 text-gray-600">Keranjang masih kosong.</p>
            <a href="{{ route('order.admin.buat-pesanan.index') }}" class="text-brand hover:underline font-semibold">
                Pilih produk untuk dipesan
            </a>
        </div>

    @endif

</div>

@endsection
