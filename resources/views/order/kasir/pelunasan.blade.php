@extends('head-produksi.layout')

@section('isi-dashboard')

<div class="bg-white rounded-xl p-6">
    <h1 class="text-2xl font-bold mb-2">Pelunasan Order</h1>
    <p class="text-gray-600 text-sm mb-6">Order selesai produksi yang masih memiliki tanggungan pembayaran.</p>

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
                <th class="border p-2">Kode Unik</th>
                <th class="border p-2">Customer</th>
                <th class="border p-2">Status Order</th>
                <th class="border p-2">Status Bayar</th>
                <th class="border p-2 text-right">Total</th>
                <th class="border p-2 text-right">Sisa</th>
                <th class="border p-2">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($pesanans as $pesanan)
                <tr>
                    <td class="border p-2 font-mono">{{ $pesanan->kode_unik }}</td>
                    <td class="border p-2">{{ $pesanan->nama_customer }}</td>
                    <td class="border p-2 text-sm">{{ $pesanan->labelStatusProduksi() }}</td>
                    <td class="border p-2">
                        @include('order._status-pembayaran-badge', ['pesanan' => $pesanan, 'size' => 'md'])
                    </td>
                    <td class="border p-2 text-right">Rp {{ number_format($pesanan->total_harga, 0, ',', '.') }}</td>
                    <td class="border p-2 text-right">Rp {{ number_format($pesanan->sisaPembayaran(), 0, ',', '.') }}</td>
                    <td class="border p-2">
                        <a href="{{ route('order.kasir.detail', $pesanan->id) }}" class="text-brand hover:underline font-semibold">Proses Pelunasan</a>
                    </td>
                </tr>
            @empty
                <tr><td colspan="7" class="border p-4 text-center text-gray-500">Tidak ada order menunggu pelunasan.</td></tr>
            @endforelse
        </tbody>
    </table>
    </div>
</div>

@endsection
