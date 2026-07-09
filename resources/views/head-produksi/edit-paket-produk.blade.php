@extends('head-produksi.layout')

@section('isi-dashboard')

<div class="bg-white rounded-xl p-6">

    <h1 class="text-2xl font-bold mb-6">
        Edit Paket Produk
    </h1>

    <form
    action="/master-paket-produk/{{ $paketProduk->id }}"
    method="POST"
    enctype="multipart/form-data">

        @csrf
        @method('PUT')

        <div class="mb-4">

            <label>Kategori</label>

            <input
                type="text"
                name="kategori"
                value="{{ $paketProduk->kategori }}"
                class="w-full border rounded p-2">

        </div>

        <div class="mb-4">

            <label>Nama Paket</label>

            <input
                type="text"
                name="nama_produk"
                value="{{ $paketProduk->nama_produk }}"
                class="w-full border rounded p-2">

        </div>

        <div class="mb-4">

            <label>Jenis Perhitungan</label>

            <input
                type="text"
                name="jenis_perhitungan"
                value="{{ $paketProduk->jenis_perhitungan }}"
                class="w-full border rounded p-2">

        </div>

        <div class="mb-4">

            <label>Divisi Produksi</label>
            <p class="text-sm text-gray-500 mb-2">
                Penanggung jawab pengerjaan paket ini di lantai produksi.
            </p>

            <select
                name="departemen_produksi"
                class="w-full border rounded p-2">

                <option value="" {{ ! $paketProduk->departemen_produksi ? 'selected' : '' }}>
                    — Belum ditentukan —
                </option>

                @foreach(config('produksi.jenis_ke_divisi') as $kode => $namaDivisi)
                    <option value="{{ $kode }}" {{ $paketProduk->departemen_produksi === $kode ? 'selected' : '' }}>
                        {{ $namaDivisi }}
                    </option>
                @endforeach

            </select>

        </div>

        <div class="mb-4">

            <label>Harga</label>

            <input
                type="text"
                id="hargaDasarDisplay"
                inputmode="numeric"
                value="{{ number_format($paketProduk->harga_dasar, 0, ',', '.') }}"
                class="w-full border rounded p-2"
                autocomplete="off">

            <input
                type="hidden"
                name="harga_dasar"
                id="hargaDasarValue"
                value="{{ $paketProduk->harga_dasar }}">

        </div>

        <div class="mb-4">

            <label class="block mb-2">
                Gambar Saat Ini
            </label>

            @if($paketProduk->gambar)

                <img
                    src="{{ asset('storage/' . $paketProduk->gambar) }}"
                    class="w-40 rounded border">

            @else

                <p class="text-gray-500">
                    Belum ada gambar
                </p>

            @endif

        </div>

        <div class="mb-4">

            <label class="block mb-2">
                Ganti Gambar
            </label>

            <input
                type="file"
                name="gambar"
                accept="image/*"
                class="w-full border rounded p-2">

        </div>

        <div class="mb-4">

            <label>Keterangan</label>

            <textarea
                name="keterangan"
                class="w-full border rounded p-2">{{ $paketProduk->keterangan }}</textarea>

        </div>

        <div class="mb-4">

            <label class="flex items-center gap-2">

                <input
                    type="checkbox"
                    name="unggulan"
                    value="1"
                    {{ $paketProduk->unggulan ? 'checked' : '' }}>

                Paket Unggulan

            </label>

        </div>

        <button
            class="bg-brand text-white px-5 py-2 rounded">

            Update

        </button>

    </form>

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const display = document.getElementById('hargaDasarDisplay');
    const hidden = document.getElementById('hargaDasarValue');
    const form = display?.closest('form');
    if (!display || !hidden || !form) return;

    function formatRibuan(angka) {
        return angka.replace(/\B(?=(\d{3})+(?!\d))/g, '.');
    }

    function syncHarga() {
        const digits = display.value.replace(/\D/g, '');
        hidden.value = digits;
        display.value = digits ? formatRibuan(digits) : '';
    }

    display.addEventListener('input', syncHarga);

    form.addEventListener('submit', function () {
        syncHarga();
    });
});
</script>

@endsection
