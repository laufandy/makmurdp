@extends('head-produksi.layout')

@section('isi-dashboard')

<div class="bg-white rounded-xl p-6">
    <h1 class="text-2xl font-bold mb-2">Order Maintenance</h1>
    <p class="text-gray-600 mb-6">Order dengan item yang sedang di-maintenance. Item lain dalam pesanan yang sama tetap dapat diproduksi.</p>

    @if(session('success'))
        <div class="bg-green-100 text-green-800 p-3 rounded-lg mb-4">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="bg-red-100 text-red-800 p-3 rounded-lg mb-4">{{ session('error') }}</div>
    @endif

    @forelse($pesanans as $pesanan)
        <div class="border rounded-xl p-4 mb-4">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                <div>
                    <p class="font-mono font-bold text-brand">{{ $pesanan->kode_unik }}</p>
                    <p class="text-sm text-gray-600">{{ $pesanan->nama_customer }}</p>
                    <p class="text-sm mt-1">
                        {{ $pesanan->detailPesanans->count() }} item maintenance
                        · Estimasi: {{ $pesanan->estimasi_selesai?->format('d M Y H:i') ?? '-' }}
                    </p>
                    <p class="text-xs text-gray-500 mt-1">Status order: {{ $pesanan->status }}</p>
                </div>
                <a href="{{ route('order.head.maintenance.detail', $pesanan->id) }}"
                    class="inline-block text-center bg-brand text-white px-4 py-2 rounded-lg text-sm hover:bg-brand-dark">
                    Kelola Maintenance
                </a>
            </div>
        </div>
    @empty
        <p class="text-gray-600">Tidak ada item dalam maintenance.</p>
    @endforelse
</div>

@endsection
