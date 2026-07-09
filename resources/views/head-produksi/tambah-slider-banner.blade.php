@extends('head-produksi.layout')

@section('isi-dashboard')

<div class="bg-white rounded-xl p-6">

    <h1 class="text-2xl font-bold mb-6">

        Tambah Slider Beranda

    </h1>

    <form
        action="/master-slider-banner"
        method="POST"
        enctype="multipart/form-data">

        @csrf

        <div class="mb-4">

            <label>

                Judul

            </label>

            <input
                type="text"
                name="judul"
                class="w-full border p-2 rounded"
                required>

        </div>

        <div class="mb-4">

            <label>

                Gambar

            </label>

            <input
                type="file"
                name="gambar"
                class="w-full border p-2 rounded"
                required>

        </div>

        <div class="mb-4">

            <label>

                Urutan

            </label>

            <input
                type="number"
                name="urutan"
                value="1"
                class="w-full border p-2 rounded">

        </div>

        <button
            class="bg-brand text-white px-4 py-2 rounded">

            Simpan

        </button>

    </form>

</div>

@endsection
