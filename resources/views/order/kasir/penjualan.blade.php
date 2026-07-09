@extends('head-produksi.layout')

@section('isi-dashboard')

<div class="bg-white rounded-xl p-6">
    <h1 class="text-2xl font-bold mb-6">Data Penjualan</h1>

    <div class="overflow-x-auto -mx-4 px-4 sm:mx-0 sm:px-0">
    <table class="w-full min-w-[600px] border text-sm">
        <thead class="bg-gray-100">
            <tr>
                <th class="border p-2">Kode Unik</th>
                <th class="border p-2">Customer</th>
                <th class="border p-2">Total</th>
                <th class="border p-2">Pembayaran</th>
                <th class="border p-2">Kasir</th>
                <th class="border p-2">Tanggal</th>
            </tr>
        </thead>
        <tbody>
            @foreach($penjualans as $penjualan)
                <tr>
                    <td class="border p-2 font-mono">{{ $penjualan->kode_unik }}</td>
                    <td class="border p-2">{{ $penjualan->customer_nama }}</td>
                    <td class="border p-2">Rp {{ number_format($penjualan->total, 0, ',', '.') }}</td>
                    <td class="border p-2">{{ $penjualan->status_pembayaran }}</td>
                    <td class="border p-2">{{ $penjualan->kasir?->name ?? '-' }}</td>
                    <td class="border p-2">{{ $penjualan->created_at->format('d/m/Y H:i') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
    </div>

    <div class="mt-4">{{ $penjualans->links() }}</div>
</div>

@endsection
