@extends('head-produksi.layout')

@section('isi-dashboard')

<div class="bg-white rounded-xl p-6">

    <div class="flex flex-wrap justify-between items-start gap-4 mb-6">
        <div>
            <a href="{{ route('order.head.produksi') }}" class="text-sm text-brand hover:underline mb-2 inline-block">
                <i class="fa-solid fa-arrow-left mr-1"></i> Kembali ke Proses Produksi
            </a>
            <h1 class="text-2xl font-bold">Detail Proses Produksi</h1>
            <p class="font-mono text-brand">{{ $pesanan->kode_unik }}</p>
        </div>
        <a href="{{ route('nota.cetak', $pesanan->id) }}" target="_blank" class="bg-gray-800 text-white px-4 py-2 rounded-lg text-sm">
            <i class="fa-solid fa-print mr-1"></i> Cetak Nota
        </a>
    </div>

    @if(session('success'))
        <div class="bg-green-100 text-green-800 p-3 rounded-lg mb-4">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="bg-red-100 text-red-800 p-3 rounded-lg mb-4">{{ session('error') }}</div>
    @endif

    @include('order._detail-info', ['pesanan' => $pesanan, 'showProduksi' => true])

    @if($pesanan->folder_cetak)
        <p class="mb-4"><b>Folder Cetak:</b> {{ $pesanan->folder_cetak }}</p>
    @endif

    @include('order._timeline', ['histories' => $pesanan->statusHistories])

    <div class="mt-8 border-t pt-6">
        @include('order._form-maintenance-items', ['pesanan' => $pesanan])
    </div>

</div>

@endsection
