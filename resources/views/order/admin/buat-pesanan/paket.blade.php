@extends('head-produksi.layout')

@section('isi-dashboard')

<div class="bg-white rounded-xl p-6 max-w-2xl mx-auto">

    <a href="{{ route('order.admin.buat-pesanan.index') }}" class="text-brand hover:underline mb-4 inline-block text-sm">← Kembali ke katalog</a>

    <h1 class="text-2xl font-bold mb-2">{{ $paket->nama_produk }}</h1>
    <p class="text-gray-600 mb-6">{{ $paket->kategori }}</p>

    <div class="border rounded-2xl p-6">

        <p class="mb-4">
            Harga dasar:
            <span class="font-bold">Rp {{ number_format($paket->harga_dasar, 0, ',', '.') }}</span>
        </p>

        @if($paket->keterangan)
            <p class="text-gray-600 mb-6">{{ $paket->keterangan }}</p>
        @endif

        <form action="{{ route('order.admin.buat-pesanan.paket.simpan', $paket->id) }}" method="POST">
            @csrf

            <div class="mb-4">
                <label class="block font-semibold mb-2">Jumlah (Qty)</label>
                <input
                    type="number"
                    name="qty"
                    value="{{ old('qty', 1) }}"
                    min="1"
                    required
                    class="w-full border rounded-xl px-4 py-3">
            </div>

            <div class="mb-6">
                <label class="block font-semibold mb-2">Keterangan</label>
                <textarea
                    name="keterangan"
                    rows="3"
                    class="w-full border rounded-xl px-4 py-3"
                    placeholder="Catatan tambahan (opsional)">{{ old('keterangan') }}</textarea>
            </div>

            <button
                type="submit"
                class="w-full bg-brand text-white py-3 rounded-xl font-semibold hover:bg-brand-dark transition">
                Simpan ke Keranjang
            </button>
        </form>

    </div>

</div>

@endsection
