@extends('head-produksi.layout')

@section('isi-dashboard')

<div class="bg-white rounded-xl p-6">
    <h1 class="text-2xl font-bold mb-2">Antrian Pengambilan</h1>
    <p class="text-gray-600 text-sm mb-2">Order siap diambil pelanggan (produksi selesai & pembayaran lunas).</p>
    <p class="text-amber-700 text-sm mb-6 bg-amber-50 border border-amber-200 rounded-lg px-3 py-2">
        Antrian ini hanya untuk monitoring. Pengambilan ditandai oleh Kasir.
    </p>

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
                <th class="border p-2">Pembayaran</th>
                <th class="border p-2 text-right">Total</th>
                <th class="border p-2">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($pesanans as $pesanan)
                <tr>
                    <td class="border p-2 font-mono">{{ $pesanan->kode_unik }}</td>
                    <td class="border p-2">
                        {{ $pesanan->nama_customer }}
                        <div class="text-xs text-gray-500">{{ $pesanan->nomor_hp }}</div>
                    </td>
                    <td class="border p-2">{{ $pesanan->folder_cetak ?? '-' }}</td>
                    <td class="border p-2">
                        @include('order._status-pembayaran-badge', ['pesanan' => $pesanan, 'size' => 'md'])
                    </td>
                    <td class="border p-2 text-right">Rp {{ number_format($pesanan->total_harga, 0, ',', '.') }}</td>
                    <td class="border p-2 text-center">
                        <a href="{{ route('order.admin.detail', $pesanan->id) }}" class="text-brand font-semibold hover:underline">Detail</a>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="border p-4 text-center text-gray-500">Tidak ada order siap diambil.</td></tr>
            @endforelse
        </tbody>
    </table>
    </div>
</div>

@endsection
