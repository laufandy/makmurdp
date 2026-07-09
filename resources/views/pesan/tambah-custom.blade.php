@extends('tata-letak.utama')

@section('konten')

<div class="max-w-3xl mx-auto py-8 px-4">

    <a href="/keranjang" class="text-brand hover:underline mb-4 inline-block">← Kembali ke Keranjang</a>

    <h1 class="text-3xl font-bold mb-6">Tambah Custom Order</h1>

    <p class="text-gray-600 mb-8">Pilih jenis produksi untuk menambah item custom ke keranjang.</p>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">

        @foreach($jenisList as $key => $label)
            <a
                href="/pesan/custom/{{ $key }}"
                class="border-2 border-brand/30 rounded-2xl p-6 text-center font-semibold hover:bg-brand-light transition">
                {{ $label }}
            </a>
        @endforeach

    </div>

</div>

@endsection
