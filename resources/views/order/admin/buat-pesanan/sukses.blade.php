@extends('head-produksi.layout')

@section('isi-dashboard')

<div class="bg-white rounded-xl p-6 max-w-xl mx-auto text-center">

    <div class="text-5xl text-green-500 mb-4">
        <i class="fa-solid fa-circle-check"></i>
    </div>

    <h1 class="text-2xl font-bold mb-2">Pesanan Berhasil Dibuat</h1>

    <p class="text-gray-600 mb-6">Order walk-in telah masuk antrian Review Admin.</p>

    <div class="bg-brand-light rounded-xl p-6 mb-6">
        <p class="text-sm text-gray-600 mb-1">Kode Unik</p>
        <p class="text-3xl font-mono font-bold text-brand tracking-widest">{{ $pesanan->kode_unik }}</p>
    </div>

    <div class="text-sm text-gray-600 space-y-1 mb-6">
        <p><b>Pelanggan:</b> {{ $pesanan->nama_customer }}</p>
        <p><b>WhatsApp:</b> {{ $pesanan->nomor_hp }}</p>
        <p><b>Total:</b> Rp {{ number_format($pesanan->total_harga, 0, ',', '.') }}</p>
        <p><b>Status:</b> {{ $pesanan->status }}</p>
    </div>

    <div class="flex flex-col sm:flex-row gap-3 justify-center">
        <a href="{{ route('order.admin.detail', $pesanan->id) }}" class="bg-brand text-white px-6 py-3 rounded-xl hover:bg-brand-dark transition">
            Lihat Detail Order
        </a>
        <a href="{{ route('order.admin.buat-pesanan.index') }}" class="bg-gray-200 px-6 py-3 rounded-xl hover:bg-gray-300 transition">
            Buat Pesanan Lagi
        </a>
    </div>

</div>

@endsection
