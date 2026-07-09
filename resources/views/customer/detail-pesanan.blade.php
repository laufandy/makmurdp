@extends('tata-letak.utama')

@section('konten')

<div class="max-w-4xl mx-auto py-10 px-4">

    <div class="mb-6">
        <a href="{{ route('pesanan.saya') }}" class="text-brand hover:underline">&larr; Kembali</a>
    </div>

    <h1 class="text-2xl sm:text-3xl font-bold mb-2">Detail Pesanan</h1>
    <div class="flex flex-col sm:flex-row sm:flex-wrap sm:items-center sm:justify-between gap-4 mb-6">
        <p class="font-mono text-lg sm:text-xl text-brand break-all">{{ $pesanan->kode_unik }}</p>
        @include('customer._cetak-nota', ['pesanan' => $pesanan])
    </div>

    @php
        $tampilkanStatusProduksi = in_array($pesanan->status, [
            \App\Models\Pesanan::STATUS_PRODUKSI,
            \App\Models\Pesanan::STATUS_REVIEW_HEAD_PRODUKSI,
            \App\Models\Pesanan::STATUS_PELUNASAN_ORDER,
            \App\Models\Pesanan::STATUS_ORDER_SELESAI,
            \App\Models\Pesanan::STATUS_MAINTENANCE,
            \App\Models\Pesanan::STATUS_ORDER_DIAMBIL,
        ], true) || $pesanan->punyaItemMaintenance();
    @endphp

    @include('order._detail-info', [
        'pesanan' => $pesanan,
        'showProduksi' => false,
        'showStatusProduksi' => $tampilkanStatusProduksi,
    ])

    @if($pesanan->status === \App\Models\Pesanan::STATUS_REVIEW_ADMIN)
        <div class="mt-6 bg-amber-50 border border-amber-200 rounded-xl p-4">
            <p class="text-amber-800">Pesanan sedang direview admin. Anda dapat mengedit keterangan item jika diperlukan.</p>
            <a href="{{ route('pesanan.edit', $pesanan->kode_unik) }}" class="inline-block w-full sm:w-auto text-center mt-3 bg-brand text-white px-4 py-2 rounded-lg min-h-[44px]">Edit Pesanan</a>
        </div>
    @endif

    @if($pesanan->status === \App\Models\Pesanan::STATUS_MENUNGGU_PEMBAYARAN)
        <div class="mt-6">
            <a href="{{ route('pesanan.bayar', $pesanan->kode_unik) }}" class="inline-block w-full sm:w-auto text-center bg-brand text-white px-6 py-3 rounded-xl hover:bg-brand-dark transition min-h-[44px]">
                Lanjut Pembayaran
            </a>
        </div>
    @endif

    @include('order._timeline', ['histories' => $pesanan->statusHistories])

    @include('order._riwayat-pembayaran-pelanggan', ['pesanan' => $pesanan])

</div>

@endsection
