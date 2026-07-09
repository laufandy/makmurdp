@extends('head-produksi.layout')

@section('isi-dashboard')

<div class="bg-white rounded-xl p-6">

    <div class="flex flex-wrap justify-between items-start gap-4 mb-6">
        <div>
            <a href="{{ route('order.head.maintenance') }}" class="text-sm text-brand hover:underline mb-2 inline-block">
                <i class="fa-solid fa-arrow-left mr-1"></i> Kembali ke Maintenance
            </a>
            <h1 class="text-2xl font-bold">Detail Maintenance</h1>
            <p class="font-mono text-brand">{{ $pesanan->kode_unik }}</p>
        </div>
    </div>

    @if(session('success'))
        <div class="bg-green-100 text-green-800 p-3 rounded-lg mb-4">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="bg-red-100 text-red-800 p-3 rounded-lg mb-4">{{ session('error') }}</div>
    @endif

    <div class="grid md:grid-cols-2 gap-4 mb-6 text-sm">
        <p><b>Customer:</b> {{ $pesanan->nama_customer }}</p>
        <p><b>Status Order:</b> {{ $pesanan->status }}</p>
        <p><b>Estimasi:</b> {{ $pesanan->estimasi_selesai?->format('d M Y H:i') ?? '-' }}</p>
        <p><b>Folder Cetak:</b> {{ $pesanan->folder_cetak ?? '-' }}</p>
    </div>

    <h2 class="font-bold text-lg mb-4">Item dalam Maintenance</h2>
    <p class="text-sm text-gray-600 mb-4">
        Setelah perbaikan selesai, klik <strong>Lanjut Produksi</strong> per item. Item akan kembali ke antrian divisi terkait.
        Item lain yang tidak di-maintenance tetap berjalan normal.
    </p>

    <div class="space-y-4 mb-8">
        @foreach($pesanan->detailPesanans as $item)
            @if($item->dalam_maintenance)
                <div class="border border-red-200 rounded-xl p-4 bg-red-50">
                    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                        <div>
                            <p class="font-bold">{{ $item->namaTampilan() }}</p>
                            <p class="text-sm text-gray-600">Divisi: {{ $item->divisi_tugas ?? '-' }} · Status: {{ $item->status_produksi }}</p>
                            @if($item->keterangan_maintenance)
                                <p class="text-sm text-red-700 mt-1">{{ $item->keterangan_maintenance }}</p>
                            @endif
                        </div>
                        <form action="{{ route('order.head.lanjut-produksi', [$pesanan->id, $item->id]) }}" method="POST"
                            onsubmit="return confirm('Kembalikan item ini ke antrian produksi {{ $item->divisi_tugas }}?')">
                            @csrf
                            <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded-lg text-sm whitespace-nowrap hover:bg-green-700">
                                Lanjut Produksi
                            </button>
                        </form>
                    </div>
                </div>
            @endif
        @endforeach
    </div>

    @php
        $itemLain = $pesanan->detailPesanans->filter(fn ($d) => ! $d->dalam_maintenance);
    @endphp

    @if($itemLain->count())
        <h2 class="font-bold text-lg mb-3">Item Lain (tetap produksi)</h2>
        <div class="border rounded-xl overflow-x-auto mb-6">
            <table class="w-full min-w-[500px] text-sm">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="border p-2 text-left">Item</th>
                        <th class="border p-2 text-left">Divisi</th>
                        <th class="border p-2 text-left">Status Produksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($itemLain as $item)
                        <tr class="{{ $item->selesai() ? 'bg-green-50' : '' }}">
                            <td class="border p-2">{{ $item->namaTampilan() }}</td>
                            <td class="border p-2">{{ $item->divisi_tugas ?? '-' }}</td>
                            <td class="border p-2">{{ $item->status_produksi }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif

    @include('order._timeline', ['histories' => $pesanan->statusHistories])

    @if($pesanan->bisaAktifkanMaintenance())
        <div class="mt-8 border-t pt-6">
            @include('order._form-maintenance-items', ['pesanan' => $pesanan])
        </div>
    @endif

</div>

@endsection
