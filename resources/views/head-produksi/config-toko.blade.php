@extends('head-produksi.layout')

@section('isi-dashboard')

<div class="bg-white rounded-xl p-6 max-w-2xl">

    <h1 class="text-2xl font-bold mb-2">Config Toko</h1>
    <p class="text-gray-600 mb-6">Pengaturan khusus lingkungan debug / development.</p>

    @if(session('success'))
        <div class="bg-green-100 text-green-800 p-3 rounded-lg mb-4">{{ session('success') }}</div>
    @endif

    @if($errors->any())
        <div class="bg-red-100 text-red-800 p-3 rounded-lg mb-4">
            <ul class="list-disc list-inside">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="border border-red-200 bg-red-50 rounded-xl p-5">

        <h2 class="font-bold text-red-800 mb-2">Reset Penjualan</h2>

        <p class="text-sm text-red-700 mb-4">
            Menghapus <strong>semua pesanan</strong> dan <strong>semua penjualan</strong> beserta data terkait
            (detail item, riwayat status, pembayaran, lampiran).
            Master produk, bahan, harga, dan data customer <strong>tidak</strong> dihapus.
        </p>

        <p class="text-sm text-gray-700 mb-4">
            Saat ini: <strong>{{ $ringkasan['pesanan'] }}</strong> pesanan,
            <strong>{{ $ringkasan['penjualan'] }}</strong> penjualan.
        </p>

        <form
            action="{{ route('config-toko.reset-penjualan') }}"
            method="POST"
            onsubmit="return confirm('Yakin reset semua penjualan dan pesanan? Tindakan ini tidak bisa dibatalkan.');">
            @csrf

            <label class="block text-sm font-semibold text-red-800 mb-2">
                Ketik <span class="font-mono">RESET</span> untuk konfirmasi
            </label>
            <input
                type="text"
                name="konfirmasi"
                value="{{ old('konfirmasi') }}"
                class="w-full border border-red-300 rounded-lg px-3 py-2 mb-4"
                placeholder="RESET"
                autocomplete="off">

            <button
                type="submit"
                class="bg-red-600 hover:bg-red-700 text-white px-5 py-2 rounded-lg font-semibold">
                Reset Penjualan
            </button>
        </form>

    </div>

</div>

@endsection
