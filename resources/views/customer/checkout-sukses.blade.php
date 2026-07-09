@extends('tata-letak.utama')

@section('konten')

<div class="max-w-2xl mx-auto py-12 px-4 text-center">

    <div class="bg-white rounded-2xl shadow-lg border border-brand/20 p-8">

        <div class="text-5xl text-accent mb-4">
            <i class="fa-solid fa-circle-check"></i>
        </div>

        <h1 class="text-2xl font-bold mb-2">Pesanan Berhasil Dibuat!</h1>

        <p class="text-gray-600 mb-6">Simpan Kode Unik berikut untuk melacak pesanan Anda.</p>

        <div class="bg-brand-light rounded-xl p-6 mb-6">
            <p class="text-sm text-gray-600 mb-1">Kode Unik</p>
            <p class="text-3xl font-mono font-bold text-brand tracking-widest">{{ $pesanan->kode_unik }}</p>
        </div>

        <p class="text-gray-600 mb-2">Total: <strong>Rp {{ number_format($pesanan->total_harga, 0, ',', '.') }}</strong></p>
        <p class="text-gray-600 mb-6">Status: <span class="font-semibold text-amber-600">{{ $pesanan->status }}</span></p>

        <div class="flex flex-col sm:flex-row gap-3 justify-center">
            <a href="{{ route('pesanan.detail', $pesanan->kode_unik) }}" class="bg-brand text-white px-6 py-3 rounded-xl hover:bg-brand-dark transition">
                Lihat Detail Pesanan
            </a>
            <a href="/" class="bg-gray-200 px-6 py-3 rounded-xl hover:bg-gray-300 transition">
                Kembali ke Beranda
            </a>
        </div>

    </div>

</div>

@endsection
