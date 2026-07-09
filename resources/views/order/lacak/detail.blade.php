@extends('head-produksi.layout')

@section('isi-dashboard')

<div class="bg-white rounded-xl p-6">

    <div class="flex flex-wrap justify-between items-start gap-4 mb-6">
        <div>
            <a href="{{ route('order.lacak.form') }}" class="text-brand hover:underline text-sm">&larr; Cari order lain</a>
            <h1 class="text-2xl font-bold mt-2">Detail Order</h1>
            <p class="font-mono text-brand text-lg">{{ $pesanan->kode_unik }}</p>
        </div>
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('nota.cetak', $pesanan->id) }}" target="_blank" class="bg-gray-800 text-white px-4 py-2 rounded-lg text-sm">
                <i class="fa-solid fa-print mr-1"></i> Cetak Nota
            </a>
            @if($urlKelola)
                <a href="{{ $urlKelola }}" class="bg-brand text-white px-4 py-2 rounded-lg text-sm">
                    <i class="fa-solid fa-arrow-right mr-1"></i> Kelola Order
                </a>
            @endif
        </div>
    </div>

    @include('order._detail-info', ['pesanan' => $pesanan, 'showProduksi' => true])

    @include('order._lampiran-pesanan', ['pesanan' => $pesanan])

    @if($pesanan->folder_cetak)
        <p class="mb-4 text-sm"><b>Folder Cetak:</b> {{ $pesanan->folder_cetak }}</p>
    @endif

    @if($pesanan->keterangan_admin)
        <div class="bg-amber-50 border border-amber-200 rounded-xl p-4 mb-6 text-sm">
            <b>Keterangan Admin:</b> {{ $pesanan->keterangan_admin }}
        </div>
    @endif

    @include('order._timeline', ['histories' => $pesanan->statusHistories])

</div>

@endsection
