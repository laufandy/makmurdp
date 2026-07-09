@extends('head-produksi.layout')

@section('isi-dashboard')

<div class="bg-white rounded-xl p-6">
    <h1 class="text-2xl font-bold mb-2">Proses Produksi</h1>
    <p class="text-gray-600 mb-6">Order dengan status <b>Produksi</b> — pantau progress atau aktifkan maintenance per item.</p>

    @if(session('success'))
        <div class="bg-green-100 text-green-800 p-3 rounded-lg mb-4">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="bg-red-100 text-red-800 p-3 rounded-lg mb-4">{{ session('error') }}</div>
    @endif

    <div class="overflow-x-auto -mx-4 px-4 sm:mx-0 sm:px-0">
    <table class="w-full min-w-[600px] border text-sm">
        <thead class="bg-gray-100">
            <tr>
                <th class="border p-2 text-left">Kode Unik</th>
                <th class="border p-2 text-left">Customer</th>
                <th class="border p-2 text-left">Folder Cetak</th>
                <th class="border p-2 text-right">Total</th>
                <th class="border p-2">Estimasi</th>
                <th class="border p-2">Item Maint.</th>
                <th class="border p-2">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($pesanans as $pesanan)
                @php
                    $jumlahMaint = $pesanan->detailPesanans->filter(fn ($d) => $d->dalam_maintenance)->count();
                @endphp
                <tr>
                    <td class="border p-2 font-mono">{{ $pesanan->kode_unik }}</td>
                    <td class="border p-2">{{ $pesanan->nama_customer }}</td>
                    <td class="border p-2">{{ $pesanan->folder_cetak ?? '-' }}</td>
                    <td class="border p-2 text-right">Rp {{ number_format($pesanan->total_harga, 0, ',', '.') }}</td>
                    <td class="border p-2 text-center whitespace-nowrap">{{ $pesanan->estimasi_selesai?->format('d/m/Y H:i') ?? '-' }}</td>
                    <td class="border p-2 text-center">
                        @if($jumlahMaint > 0)
                            <span class="text-red-600 font-semibold">{{ $jumlahMaint }}</span>
                        @else
                            -
                        @endif
                    </td>
                    <td class="border p-2 text-center">
                        <a href="{{ route('order.head.produksi.detail', $pesanan->id) }}" class="text-brand font-semibold hover:underline">
                            Detail
                        </a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="border p-4 text-center text-gray-500">Tidak ada order dalam produksi.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
    </div>
</div>

@endsection
