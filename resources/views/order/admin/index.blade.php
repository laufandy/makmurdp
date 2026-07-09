@extends('head-produksi.layout')

@section('isi-dashboard')

<div class="bg-white rounded-xl p-4 sm:p-6">
    <h1 class="text-2xl font-bold mb-6">Order Review Admin</h1>

    @if(session('success'))
        <div class="bg-green-100 text-green-800 p-3 rounded-lg mb-4">{{ session('success') }}</div>
    @endif

    @if($pesanans->count())
        <div class="overflow-x-auto -mx-4 px-4 sm:mx-0 sm:px-0">
        <table class="w-full min-w-[600px] border text-sm">
            <thead class="bg-gray-100">
                <tr>
                    <th class="border p-2">Kode Unik</th>
                    <th class="border p-2">Customer</th>
                    <th class="border p-2">Total</th>
                    <th class="border p-2">Tanggal</th>
                    <th class="border p-2">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($pesanans as $pesanan)
                    <tr>
                        <td class="border p-2 font-mono">{{ $pesanan->kode_unik }}</td>
                        <td class="border p-2">{{ $pesanan->nama_customer }}<br><span class="text-gray-500">{{ $pesanan->nomor_hp }}</span></td>
                        <td class="border p-2">Rp {{ number_format($pesanan->total_harga, 0, ',', '.') }}</td>
                        <td class="border p-2">{{ $pesanan->created_at->format('d/m/Y H:i') }}</td>
                        <td class="border p-2">
                            <a href="{{ route('order.admin.detail', $pesanan->id) }}" class="text-brand hover:underline">Review</a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        </div>
    @else
        <p class="text-gray-600">Tidak ada order menunggu review.</p>
    @endif
</div>

@endsection
