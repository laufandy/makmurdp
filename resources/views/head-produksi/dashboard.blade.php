@extends('head-produksi.layout')

@section('isi-dashboard')

<h1 class="text-4xl font-bold mb-4">
    Dashboard Head Produksi
</h1>

<p>
    Selamat datang,
    {{ auth()->user()->name }}
</p>

@if($antrianReviewHead > 0)
    <a
        href="{{ route('order.head.qc') }}"
        class="mt-6 block border-2 border-violet-300 bg-violet-50 rounded-2xl p-6 hover:border-violet-500 transition relative">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <p class="text-sm font-semibold text-violet-700 uppercase tracking-wide">Perlu Tindakan</p>
                <h2 class="text-2xl font-bold text-violet-900 mt-1">Review Head Produksi</h2>
                <p class="text-violet-700 mt-2">
                    {{ $antrianReviewHead }} order menunggu QC — semua item sudah selesai finishing.
                </p>
            </div>
            <span class="bg-red-500 text-white text-2xl font-bold min-w-12 h-12 px-3 rounded-full flex items-center justify-center">
                {{ $antrianReviewHead }}
            </span>
        </div>
    </a>

    <div class="mt-4 bg-white border rounded-2xl p-5">
        <h3 class="font-bold text-lg mb-4">Antrian QC Terbaru</h3>
        <div class="space-y-2">
            @foreach($antrianReviewHeadList as $pesanan)
                <a
                    href="{{ route('order.head.qc.detail', $pesanan->id) }}"
                    class="flex flex-wrap items-center justify-between gap-3 border rounded-xl p-4 hover:bg-brand-light transition">
                    <div>
                        <p class="font-mono font-bold text-brand">{{ $pesanan->kode_unik }}</p>
                        <p class="text-sm text-gray-600">{{ $pesanan->nama_customer }} · {{ $pesanan->folder_cetak ?? 'Tanpa folder' }}</p>
                    </div>
                    <span class="text-sm font-semibold text-violet-700">Review QC →</span>
                </a>
            @endforeach
        </div>
        @if($antrianReviewHead > $antrianReviewHeadList->count())
            <a href="{{ route('order.head.qc') }}" class="inline-block mt-4 text-brand font-semibold hover:underline">
                Lihat semua ({{ $antrianReviewHead }})
            </a>
        @endif
    </div>
@else
    <div class="mt-6 border rounded-2xl p-6 bg-gray-50 text-gray-600">
        <i class="fa-solid fa-check-double text-green-500 mr-2"></i>
        Tidak ada order menunggu review Head Produksi.
    </div>
@endif

<div class="grid md:grid-cols-3 gap-4 mt-8">

    <div class="border rounded-2xl p-6">

        <h3 class="font-bold text-lg">
            Total Bahan
        </h3>

        <p class="text-3xl font-bold mt-2">
            {{ \App\Models\Bahan::count() }}
        </p>

    </div>

    <div class="border rounded-2xl p-6">

        <h3 class="font-bold text-lg">
            Total Paket Produk
        </h3>

        <p class="text-3xl font-bold mt-2">
            {{ $totalPaketProduk }}
        </p>

    </div>

    <a href="{{ route('order.head.qc') }}" class="border rounded-2xl p-6 block hover:border-brand transition relative">
        <h3 class="font-bold text-lg">
            Antrian QC
        </h3>
        <p class="text-3xl font-bold mt-2 {{ $antrianReviewHead > 0 ? 'text-violet-700' : '' }}">
            {{ $antrianReviewHead }}
        </p>
        @if($antrianReviewHead > 0)
            <span class="absolute top-4 right-4 bg-red-500 text-white text-xs font-bold min-w-5 h-5 px-1.5 rounded-full flex items-center justify-center">
                {{ $antrianReviewHead }}
            </span>
        @endif
    </a>

</div>

@endsection
