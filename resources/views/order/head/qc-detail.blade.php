@extends('head-produksi.layout')

@section('isi-dashboard')

<div class="bg-white rounded-xl p-6">

    <div class="flex flex-wrap justify-between items-start gap-4 mb-6">
        <div>
            <a href="{{ route('order.head.qc') }}" class="text-sm text-brand hover:underline mb-2 inline-block">
                <i class="fa-solid fa-arrow-left mr-1"></i> Kembali ke Antrian QC
            </a>
            <h1 class="text-2xl font-bold">Review QC</h1>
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

    @if($pesanan->keterangan_admin)
        <p class="mb-6 text-sm"><b>Keterangan Admin:</b> {{ $pesanan->keterangan_admin }}</p>
    @endif

    @include('order._timeline', ['histories' => $pesanan->statusHistories])

    <div class="mt-8 border-t pt-6 space-y-4">
        <h2 class="font-bold text-lg">Keputusan QC</h2>
        <p class="text-sm text-gray-600">Pastikan semua item dan riwayat produksi sudah sesuai sebelum menyetujui.</p>

        <form action="{{ route('order.head.selesai', $pesanan->id) }}" method="POST"
            onsubmit="return confirm('Tandai order ini selesai dan siap diambil pelanggan?')">
            @csrf
            <button type="submit" class="bg-green-600 text-white px-6 py-2 rounded-lg hover:bg-green-700">
                <i class="fa-solid fa-check mr-1"></i> Order Selesai
            </button>
        </form>

        <form action="{{ route('order.head.lempar', $pesanan->id) }}" method="POST" class="border rounded-xl p-4 space-y-3">
            @csrf
            <h3 class="font-semibold text-amber-700">Lempar Ulang ke Produksi</h3>
            <div class="flex flex-wrap gap-2 items-center">
                <select name="divisi_tujuan" required class="border rounded-lg p-2 text-sm">
                    @foreach(config('produksi.divisi_produksi') as $d)
                        <option value="{{ $d }}" {{ $pesanan->divisi_aktif === $d ? 'selected' : '' }}>{{ $d }}</option>
                    @endforeach
                </select>
                <input type="text" name="keterangan" placeholder="Alasan lempar ulang" class="border rounded-lg p-2 text-sm flex-1 min-w-[200px]">
                <button type="submit" class="bg-amber-500 text-white px-4 py-2 rounded-lg text-sm">Lempar Ulang</button>
            </div>
        </form>

        @include('order._form-maintenance-items', ['pesanan' => $pesanan])
    </div>

</div>

@endsection
