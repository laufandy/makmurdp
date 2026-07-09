@extends('head-produksi.layout')

@section('isi-dashboard')

<div class="bg-white rounded-xl p-6">

    <h1 class="text-2xl font-bold mb-6">
        Tambah Paket Produk
    </h1>

    <form action="/master-paket-produk"
      method="POST"
      enctype="multipart/form-data">

        @csrf

        <div class="mb-4">

            <label class="block mb-2 font-semibold">
                Kategori
            </label>

            <select
                name="kategori"
                class="w-full border rounded-lg p-3">

                <option value="Outdoor">Outdoor</option>
                <option value="Indoor UV">Indoor UV</option>
                <option value="Cetak Kain">Cetak Kain</option>
                <option value="Paket A3">Paket A3</option>
                <option value="DTF">DTF</option>
                <option value="Foto & Frame">Foto & Frame</option>
                <option value="Plotter">Plotter</option>
                <option value="Stempel">Stempel</option>

            </select>

        </div>

        <div class="mb-4">

            <label class="block mb-2 font-semibold">
                Nama Paket
            </label>

            <input
                type="text"
                name="nama_produk"
                class="w-full border rounded-lg p-3">

        </div>

        <div class="mb-4">

            <label class="block mb-2 font-semibold">
                Jenis Perhitungan
            </label>

            <select
                name="jenis_perhitungan"
                class="w-full border rounded-lg p-3">

                <option value="PCS">PCS</option>
                <option value="Meter">Meter</option>
                <option value="m2">Meter Persegi (m²)</option>
                <option value="Paket">Paket</option>

            </select>

        </div>

        <div class="mb-4">

            @include('head-produksi._field-divisi-produksi')

        </div>

        <div class="mb-4">

            <label class="block mb-2 font-semibold">
                Harga
            </label>

            <input
                type="number"
                name="harga_dasar"
                class="w-full border rounded-lg p-3">

        </div>

        <div class="mb-4">

            <label class="block mb-2 font-semibold">
                Gambar Paket
            </label>

            <input
                type="file"
                name="gambar"
                accept="image/*"
                class="w-full border rounded-lg p-3">

        </div>

        <div class="mb-4">

            <label class="block mb-2 font-semibold">
                Keterangan
            </label>

            <textarea
                name="keterangan"
                rows="4"
                class="w-full border rounded-lg p-3"></textarea>

        </div>

        <div class="mb-4">

            <label class="flex items-center gap-2">

                <input
                    type="checkbox"
                    name="unggulan"
                    value="1">

                Jadikan Paket Unggulan

            </label>

        </div>

        <button
            type="submit"
            class="bg-brand text-white px-6 py-3 rounded-lg">

            Simpan Paket Produk

        </button>

    </form>

</div>

@endsection
