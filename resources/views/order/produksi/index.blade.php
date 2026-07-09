@extends('head-produksi.layout')

@section('isi-dashboard')

<div class="bg-white rounded-xl p-6">
    <h1 class="text-2xl font-bold mb-2">Antrian Produksi</h1>
    <p class="text-gray-600 mb-6">Divisi: <strong>{{ $divisi }}</strong></p>

    <div class="overflow-x-auto -mx-4 px-4 sm:mx-0 sm:px-0">
    <table class="w-full min-w-[600px] border text-sm">
        <thead class="bg-gray-100">
            <tr>
                <th class="border p-2">Kode Unik</th>
                <th class="border p-2">Customer</th>
                <th class="border p-2">Folder Cetak</th>
                <th class="border p-2">Estimasi</th>
                <th class="border p-2">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($pesanans as $pesanan)
                <tr>
                    <td class="border p-2 font-mono">{{ $pesanan->kode_unik }}</td>
                    <td class="border p-2">{{ $pesanan->nama_customer }}</td>
                    <td class="border p-2">{{ $pesanan->folder_cetak ?? '-' }}</td>
                    <td class="border p-2">{{ $pesanan->estimasi_selesai?->format('d/m/Y H:i') ?? '-' }}</td>
                    <td class="border p-2">
                        <a href="{{ route('order.produksi.detail', $pesanan->id) }}" class="text-brand hover:underline">Kerjakan</a>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="border p-4 text-center text-gray-500">Tidak ada antrian.</td></tr>
            @endforelse
        </tbody>
    </table>
    </div>
</div>

@endsection
