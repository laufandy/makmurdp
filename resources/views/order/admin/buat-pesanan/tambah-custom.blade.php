@extends('head-produksi.layout')

@section('isi-dashboard')

<div class="bg-white rounded-xl p-6 max-w-2xl mx-auto">

    <a href="{{ route('order.admin.buat-pesanan.keranjang') }}" class="text-brand hover:underline mb-4 inline-block text-sm">← Kembali ke Keranjang</a>

    <h1 class="text-2xl font-bold mb-6">Tambah Custom Order</h1>

    <p class="text-gray-600 mb-8">Pilih jenis produksi untuk menambah item custom ke keranjang.</p>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">

        @foreach($jenisList as $key => $label)
            <a
                href="{{ route('order.admin.buat-pesanan.custom', $key) }}"
                class="border-2 border-brand/30 rounded-2xl p-6 text-center font-semibold hover:bg-brand-light transition">
                {{ $label }}
            </a>
        @endforeach

    </div>

</div>

@endsection
