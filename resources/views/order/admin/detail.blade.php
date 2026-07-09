@extends('head-produksi.layout')

@section('isi-dashboard')

<div class="bg-white rounded-xl p-6">

    <div class="flex justify-between items-start mb-6">
        <div>
            <h1 class="text-2xl font-bold">Detail Order</h1>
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

    @if($pesanan->siapDiambil())
        <div class="mb-6 border border-green-300 bg-green-50 rounded-xl p-4">
            <h3 class="font-bold text-green-800 mb-2">Pengambilan Order</h3>
            <p class="text-sm text-green-900">Order siap diambil — menunggu konfirmasi Kasir.</p>
        </div>
    @endif

    @include('order._detail-info', ['pesanan' => $pesanan, 'showProduksi' => true])

    @include('order._lampiran-pesanan', ['pesanan' => $pesanan])

    @if($pesanan->folder_cetak)
        <p class="mb-4"><b>Folder Cetak:</b> {{ $pesanan->folder_cetak }}</p>
    @endif

    @if($pesanan->status === \App\Models\Pesanan::STATUS_REVIEW_ADMIN)
        <form action="{{ route('order.admin.update', $pesanan->id) }}" method="POST" class="border rounded-xl p-4 mb-6 space-y-4">
            @csrf
            @method('PUT')
            <h2 class="font-bold">Edit Order (Review Admin)</h2>
            <div class="grid md:grid-cols-2 gap-4">
                <div>
                    <label class="block font-semibold mb-1">Perkiraan Selesai</label>
                    <input type="datetime-local" name="estimasi_selesai" value="{{ $pesanan->estimasi_selesai?->format('Y-m-d\TH:i') }}" class="w-full border rounded-lg p-2">
                </div>
                <div>
                    <label class="block font-semibold mb-1">Folder Cetak *</label>
                    <input type="text" name="folder_cetak" value="{{ $pesanan->folder_cetak }}" class="w-full border rounded-lg p-2" placeholder="Nama folder produksi">
                </div>
            </div>
            <div>
                <label class="block font-semibold mb-1">Keterangan Admin</label>
                <textarea name="keterangan_admin" rows="2" class="w-full border rounded-lg p-2">{{ $pesanan->keterangan_admin }}</textarea>
            </div>
            @foreach($pesanan->detailPesanans as $i => $item)
                <input type="hidden" name="items[{{ $i }}][id]" value="{{ $item->id }}">
                <div class="grid md:grid-cols-3 gap-2 items-end border-t pt-3">
                    <p class="md:col-span-1 font-medium">{{ $item->namaTampilan() }}</p>
                    <div>
                        <label class="text-sm">Qty</label>
                        <input type="number" name="items[{{ $i }}][qty]" value="{{ $item->qty }}" min="1" class="w-full border rounded p-2">
                    </div>
                    <div>
                        <label class="text-sm">Keterangan</label>
                        <input type="text" name="items[{{ $i }}][keterangan]" value="{{ $item->keterangan }}" class="w-full border rounded p-2">
                    </div>
                </div>
            @endforeach
            <div class="flex flex-wrap gap-3">
                <button type="submit" name="action" value="save" class="bg-brand text-white px-4 py-2 rounded-lg">
                    Simpan Perubahan
                </button>
                <button
                    type="submit"
                    name="action"
                    value="save_approve"
                    class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700"
                    onclick="return confirm('Simpan perubahan dan approve order ini?')">
                    Simpan dan Approve
                </button>
            </div>
        </form>

        <form action="{{ route('order.admin.approve', $pesanan->id) }}" method="POST" class="border border-green-300 bg-green-50 rounded-xl p-4">
            @csrf
            <h2 class="font-bold text-green-800 mb-3">Approve Order</h2>
            {{-- Hidden fields: nilai sudah diisi di form "Edit Order (Review Admin)". --}}
            <input type="hidden" name="folder_cetak" value="{{ $pesanan->folder_cetak }}">
            <input type="hidden" name="estimasi_selesai" value="{{ $pesanan->estimasi_selesai?->format('Y-m-d\TH:i') }}">
            <button type="submit" class="bg-green-600 text-white px-6 py-2 rounded-lg hover:bg-green-700">Approve → Menunggu Pembayaran</button>
        </form>
    @endif

    @if($pesanan->status === \App\Models\Pesanan::STATUS_ORDER_SELESAI && ! $pesanan->siapDiambil())
        <div class="mt-4 border border-amber-300 bg-amber-50 rounded-xl p-4 text-sm text-amber-900">
            <p class="font-semibold mb-1">Belum bisa ditandai diambil</p>
            <p>Status pembayaran: <strong>{{ $pesanan->status_pembayaran ?? '-' }}</strong>.
                Total dibayar: <strong>Rp {{ number_format($pesanan->totalDibayar(), 0, ',', '.') }}</strong>
                dari <strong>Rp {{ number_format($pesanan->total_harga, 0, ',', '.') }}</strong>.</p>
            <p class="mt-2">Selesaikan pelunasan di <strong>Kasir → Pelunasan Order</strong> terlebih dahulu.</p>
        </div>
    @endif

    @if($pesanan->status === \App\Models\Pesanan::STATUS_ORDER_DIAMBIL && $pesanan->diambil_at)
        <div class="mt-4 border rounded-xl p-4 bg-gray-50 text-sm">
            <p><b>Diambil pada:</b> {{ $pesanan->diambil_at->format('d M Y H:i') }}</p>
            @if($pesanan->diambilOleh)
                <p><b>Ditandai oleh:</b> {{ $pesanan->diambilOleh->name }}</p>
            @endif
        </div>
    @endif

    @include('order._timeline', ['histories' => $pesanan->statusHistories])

    @include('order._riwayat-pembayaran-pelanggan', ['pesanan' => $pesanan, 'untukStaff' => true])

</div>

@endsection
